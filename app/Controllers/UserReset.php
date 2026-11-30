<?php
namespace App\Controllers;
use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class UserReset extends BaseController {

    // STEP 1: Show the "Forgot Password" Email Form
    public function forgotPassword(){
		if(!$this->session->user_id){
			return view('templates/header', ['title' => 'Forgot Password'])
				 . view('users/forget-password')
				 . view('templates/footer');
		}
    }

    // STEP 2: Process the Email and Send the Link
    public function sendResetLink() {
		if(!$this->session->user_id){
			$email = (string) $this->request->getPost('email');
			$model = model(UserModel::class);
			$user  = $email !== '' ? $model->where('email', $email)->first() : null;

			// a few a minute per address, so the form can't be used to flood someone's inbox
			if ($user && service('throttler')->check('reset-' . md5($this->request->getIPAddress()), 3, MINUTE)) {
				// Generate a secure token
				$token = bin2hex(random_bytes(16));
				$expiry = Time::now()->addHours(1);

				// Save token to users table (you'll need reset_token and reset_expires columns)
				$model->update($user['id'], [
					'reset_token'   => $token,
					'reset_expires' => $expiry->toDateTimeString()
				]);

				// Send Email
				$message = view('emails/layout', [
					'eyebrow'   => 'Password reset',
					'heading'   => 'Lost the key?',
					'preheader' => 'Choose a new password for your DreamLinks account.',
					'body'      => '<p style="margin:0;">Someone, hopefully you, asked to reset the password for the DreamLinks account <b>' . esc($user['username']) . '</b>.</p>',
					'button'    => ['label' => 'Choose a new password', 'url' => base_url("user/reset-password/$token")],
					'note'      => 'The button works for one hour. If you didn\'t ask for this, ignore this email and your password stays the same.',
				]);
				$this->send_email($email, 'Reset your DreamLinks password', $message, 1);
			}

			// Always show success to prevent email harvesting
			session()->setFlashdata('success', 'If that email has an account, we\'ve sent it a reset link. It works for one hour.');
			return redirect()->to(base_url('user/login'));
		}
    }

    // STEP 3: Show the "New Password" Form
    public function resetPassword($token = null) {
		if(!$this->session->user_id){
			$user = $this->tokenUser((string) $token);

			if (!$user) {
				session()->setFlashdata('error', 'That reset link has expired or was already used. Ask for a new one below.');
				return redirect()->to(base_url('user/forgot-password'));
			}

			return view('templates/header', ['title' => 'New Password'])
				 . view('users/reset-form', ['token' => $token])
				 . view('templates/footer');
		}
    }

    // STEP 4: Save the New Password
    public function updatePassword() {
		if(!$this->session->user_id){
			$token = $this->request->getPost('token');
			$model = model(UserModel::class);

			$rules = [
				'password'  => ['label' => 'New password', 'rules' => 'required|min_length[8]|max_length[72]|matches[password2]',
					'errors' => ['matches' => 'The two passwords don\'t match. Type the same password in both boxes.']],
				'password2' => ['label' => 'Confirm password', 'rules' => 'required',
					'errors' => ['required' => 'Type your new password a second time to confirm it.']],
			];

			if (!$this->validate($rules)) {
				// We MUST pass 'validation' manually here
				return view('templates/header', ['title' => 'New Password'])
					 . view('users/reset-form', [
						 'token'      => $this->request->getPost('token'),
						 'validation' => $this->validator // Crucial!
					   ])
					 . view('templates/footer');
			}

			$user = $this->tokenUser((string) $token);

		   if ($user) {
				$model->update($user['id'], [
					'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
					'reset_token'   => null, 
					'reset_expires' => null,
					// the reset link came by email, so the address is confirmed too
					'status'        => in_array($user['status'], \App\Libraries\Signup::UNCONFIRMED, true) ? 'approved' : $user['status'],
				]);
				// a new password signs the app out everywhere, in case the old one was stolen
				db_connect()->table('api_tokens')->where('user_id', $user['id'])->delete();

				// --- THIS PART WAS MISSING ---
				session()->setFlashdata('success', 'Your password has been updated. Please login.');
				return redirect()->to(base_url('user/login')); 
				// -----------------------------
			} else {
				session()->setFlashdata('error', 'That reset link has expired or was already used. Ask for a new one below.');
				return redirect()->to(base_url('user/forgot-password'));
			}
		}
	}

	/**
	 * The account a reset link belongs to, while the link is still good. The format check matters:
	 * where('reset_token', null) would become "IS NULL" and match every account that never asked for a reset.
	 */
	private function tokenUser(string $token): ?array
	{
		if (! preg_match('/^[a-f0-9]{32}$/', $token)) {
			return null;
		}
		return model(UserModel::class)->where('reset_token', $token)
			->where('reset_expires >=', Time::now()->toDateTimeString())
			->first();
	}
}