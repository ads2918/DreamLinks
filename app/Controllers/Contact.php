<?php
namespace App\Controllers;

class Contact extends BaseController {
    public function index($error = 0) {
		$data['title'] = 'Contact Us';
		$data['error'] = $error;
		$data['question'] = $this->newQuestion();
		helper(['form']);
        return view('templates/header', $data).
			   view('pages/contactForm', $data).
			   view('templates/footer', $data);
    }

    public function send() {
        // Bots fill every field and post instantly; people leave the hidden one blank and take a few seconds.
        // Pretend it worked so the bot has nothing to learn from.
        $check = session('contact_check');
        session()->remove('contact_check');
        if ((string) $this->request->getPost('website') !== '' || ($check && time() - $check['at'] < 3)) {
            log_message('notice', 'Contact form dropped as spam from {ip}', ['ip' => $this->request->getIPAddress()]);
            return redirect()->to('/contact')->with('success', 'Thanks, your message is on its way.');
        }
        if (! $check) {
            return redirect()->back()->withInput()->with('error', 'The page sat open a while, so here\'s a fresh question. Answer it and send again.');
        }

        // Validate user input
		helper(['form']);
        if (!$this->validate([
            'name'    => ['label' => 'Name', 'rules' => 'required|max_length[100]'],
            'email'   => ['label' => 'Email', 'rules' => 'required|valid_email',
                'errors' => ['valid_email' => 'That email doesn\'t look right, and we need it to write back to you.']],
            'message' => ['label' => 'Message', 'rules' => 'required|max_length[5000]'],
            'human'   => ['label' => 'Answer', 'rules' => 'required|in_list[' . $check['answer'] . ']',
                'errors' => ['required' => 'Answer the quick question so we know you\'re not a bot.',
                             'in_list'  => 'That answer isn\'t right. Here\'s a new question to try.']],
        ])) {
            return $this->index(1);
        }
        // a handful an hour per address keeps bots from filling the inbox
        if (! service('throttler')->check('contact-' . md5($this->request->getIPAddress()), 5, HOUR)) {
            return redirect()->back()->withInput()->with('error', 'Too many messages from here. Try again in an hour.');
        }

        // Send from our own address (Gmail rejects spoofed senders); replies go to the visitor.
        $name = (string) $this->request->getPost('name');
        $from = (string) $this->request->getPost('email');
        $email = \Config\Services::email();
        $email->setTo($this->admin_email);
        $email->setFrom($this->admin_email, 'DreamLinks contact form');
        $email->setReplyTo($from, $name);
        $email->setSubject('Contact form: ' . mb_strimwidth($name, 0, 60, '…'));
        $email->setMessage(view('emails/layout', [
            'eyebrow' => 'Contact form',
            'heading' => 'New message',
            'body'    => '<p style="margin:0 0 6px;"><b>From:</b> ' . esc($name) . ' &lt;' . esc($from) . '&gt;</p>'
                . '<p style="margin:0 0 6px;"><b>Message:</b></p>'
                . '<p style="margin:0;white-space:pre-wrap;">' . esc((string) $this->request->getPost('message')) . '</p>',
            'note'    => 'Reply to this email to write back to them.',
        ]));

        if ($email->send(false)) {
            return redirect()->to('/contact')->with('success', 'Thanks, your message is on its way. We\'ll reply to ' . $from . '.');
        }
        log_message('error', 'Contact form email failed: {debug}', ['debug' => $email->printDebugger(['headers'])]);
        return redirect()->back()->withInput()->with('error', 'Your message couldn\'t be sent right now. Please try again in a little while.');
    }

    /** A small sum a person can do at a glance, remembered in the session for the next submit. */
    private function newQuestion(): string {
        $a = random_int(2, 9);
        $b = random_int(1, 9);
        session()->set('contact_check', ['answer' => $a + $b, 'at' => time()]);
        $words = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine'];
        return 'Quick check: what is ' . $words[$a - 1] . ' plus ' . $b . '?';
    }
}
