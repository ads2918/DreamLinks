<?php

namespace App\Models;

use CodeIgniter\Model;

class DreamModel extends Model
{
    protected $table            = 'dreams';
   
    protected $allowedFields    = ['created_by','date','full_description','title','visibility','ai_prompt_id'];

	/** Validation shared by the dream form and the app API. */
	public const RULES = [
		'title' => ['label' => 'Title', 'rules' => 'required|max_length[100]',
			'errors' => ['required' => 'Give your dream a title, even just a word or two.']],
		'full_description' => ['label' => 'What happened', 'rules' => 'required|trim|max_length[700]',
			'errors' => ['required' => 'Write down what happened in the dream.']],
		'date' => ['label' => 'The night of', 'rules' => 'trim|required|valid_date',
			'errors' => ['required' => 'Pick the night you had the dream.', 'valid_date' => 'Pick the night you had the dream from the calendar.']],
		'visibility' => ['label' => 'Who can see it', 'rules' => 'required|in_list[public,private,friends]',
			'errors' => ['required' => 'Choose who can see this dream.', 'in_list' => 'Choose who can see this dream.']],
	];
	public const MAX_TAGS = 15;

	/** Deletes a dream with its tags and "dreamt this too" marks. @return bool */
	public function remove(int $id){
		if(! $this->delete_record_by_id($id)){
			return false;
		}
		model(TagModel::class)->delete_records_by_dream_id($id);
		model(ResonanceModel::class)->where('dream_id', $id)->delete();
		return true;
	}

	public function get_records_by_user($user_id,$search = '',$start=0,$length=10,$column ='date' ,$order ='ASC') {
		if($search == ''){
			if($start == 'all'){
				return $this->where('created_by', $user_id)
							->orderBy($column,$order)->findAll();
			}else{
				return $this->limit($length,$start) 
							->where('created_by', $user_id)
							->orderBy($column,$order)->findAll();
			}
		}elseif($search != ''){
			$search = strip_tags(htmlentities($search));
			return $this->groupStart()
						->like('title',$search)
						->orLike('full_description',$search)
						->groupEnd()
						->limit($length,$start)
						->where('created_by', $user_id)
						->orderBy($column,$order)
						->findAll();
		}
    }
	
	/* the feed: public dreams plus linked dreamers' "friends" dreams, newest first */
	public function get_front_page_dreams($limit = 0,$random = 0,$linked_friend_ids = array(),$current_user_id = false){
		return $this->visible_to((int) $current_user_id, $linked_friend_ids, null, false)
					->limit($limit)
					->findAll();
	}

	/**
	 * Starts a query for the dreams $viewer_id is allowed to see: public dreams, "friends" dreams
	 * by linked dreamers, and with $include_own every one of the viewer's own dreams.
	 * Leaves out deleted accounts and anyone either side has blocked.
	 * $owner_ids narrows it to those dreamers. $filters is what filtered() takes. Chain ->findAll() on the result.
	 */
	public function visible_to(int $viewer_id, array $linked_ids, ?array $owner_ids = null, bool $include_own = true, array $filters = []){
		$linked_ids = array_map('intval', $linked_ids);
		$this->select('dreams.id, dreams.title, dreams.full_description, dreams.date, dreams.visibility, dreams.created_by, users.username, users.image')
			 ->join('users', 'users.id = dreams.created_by')
			 ->where('users.deleted', 0)
			 ->groupStart()
				->where('dreams.visibility', 'public');
		if(!empty($linked_ids)){
			$this->orGroupStart()
					->whereIn('dreams.created_by', $linked_ids)
					->where('dreams.visibility', 'friends')
				 ->groupEnd();
		}
		if($include_own){
			$this->orWhere('dreams.created_by', $viewer_id);
		}
		$this->groupEnd();
		// $viewer_id is typed int, so it is safe inside the raw subquery
		$this->where('NOT EXISTS (SELECT 1 FROM blocks b WHERE b.disabled_flag = 0 AND (
			(b.blocked_by_user_id = dreams.created_by AND b.blocked_user_id = ' . $viewer_id . ') OR
			(b.blocked_user_id = dreams.created_by AND b.blocked_by_user_id = ' . $viewer_id . ')))', null, false);
		if($owner_ids !== null){
			$this->whereIn('dreams.created_by', $owner_ids ? array_map('intval', $owner_ids) : [0]);
		}
		return $this->filtered($filters);
	}

	/**
	 * Narrows and sorts a visible_to() query. Unknown or empty values are ignored.
	 * q: words in the title, the text or a tag. since: days back (7, 30 or 365).
	 * visibility: public, friends or private. sort: newest (default), oldest or resonance.
	 */
	private function filtered(array $f){
		$q = trim((string) ($f['q'] ?? ''));
		if($q !== ''){
			// built by hand: like() leaves % and _ in the search text as wildcards
			$like = $this->db->escape('%' . $this->db->escapeLikeString($q) . '%') . " ESCAPE '!'";
			$this->where("(dreams.title LIKE {$like} OR dreams.full_description LIKE {$like}
				OR EXISTS (SELECT 1 FROM tags t WHERE t.dream_id = dreams.id AND t.tag LIKE {$like}))", null, false);
		}
		if(in_array((int) ($f['since'] ?? 0), [7, 30, 365], true)){
			$this->where('dreams.date >=', date('Y-m-d', strtotime('-' . (int) $f['since'] . ' days')));
		}
		if(in_array($f['visibility'] ?? '', ['public', 'friends', 'private'], true)){
			$this->where('dreams.visibility', $f['visibility']);
		}
		switch($f['sort'] ?? 'newest'){
			case 'oldest':
				return $this->orderBy('dreams.date', 'ASC')->orderBy('dreams.id', 'ASC');
			case 'resonance':
				$this->orderBy('(SELECT COUNT(*) FROM dream_resonance r WHERE r.dream_id = dreams.id)', 'DESC', false);
				break;
		}
		return $this->orderBy('dreams.date', 'DESC')->orderBy('dreams.id', 'DESC');
	}
	
	public function get_dreams_by_status($user_id = 0,$status= 'public',$limit = 0,$random = 0){
		if(is_array($status)){
			$this->whereIn('visibility',$status);
		}else{
			$this->where('visibility',$status);
		}
		$this->where('created_by', $user_id);
		if($random){
		   $this->orderBy('id', 'RANDOM');
		}
		$this->join('users', 'users.id = created_by', 'left');
		$this->limit($limit);
		return $this->findAll();				
	}
	
	public function get_unprompted_dreams_by_user_id($user_id) {
		return $this->where('created_by', $user_id)
			   ->where('ai_prompt_id',0)
			   ->findAll();				
	}
	 
	public function delete_record_by_id($id){ 
		$this->where('id', $id); // Assuming 'id' is your primary key column
		$this->delete(); // Replace 'your_table_name' with your actual table name
		return $this->affectedrows(); 
	}
	

}
