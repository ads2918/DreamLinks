<?php
namespace App\Controllers;

class Contact extends BaseController {
    public function index($error = 0) {
		$data['title'] = 'Contact Us';
		$data['error'] = $error;
		helper(['form']);
        return view('templates/header', $data).
			   view('pages/contactForm').
			   view('templates/footer', $data);
    }

    public function send() {
        // Validate user input
		helper(['form']);
        if (!$this->validate([
            'name'    => ['label' => 'Name', 'rules' => 'required|max_length[100]'],
            'email'   => ['label' => 'Email', 'rules' => 'required|valid_email',
                'errors' => ['valid_email' => 'That email doesn\'t look right, and we need it to write back to you.']],
            'message' => ['label' => 'Message', 'rules' => 'required|max_length[5000]']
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
}
