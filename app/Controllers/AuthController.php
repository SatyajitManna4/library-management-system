<?php
namespace App\Controllers;

use App\Models\LibraryModel;
class AuthController extends BaseController
{
    public function signin()
    {
        return view('SigninView');
    }

    public function auth()
    {
        $rules=[
                'user-email' => 'required|valid_email',
                'user_password' => 'required|min_length[6]'
        ];
        if(!$this->validate($rules))
            {
                return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
            }

        $userModel = new LibraryModel();
        $user = $userModel->where('user-email',$this->request->getPost('user-email'))->first();

        if(!$user || !password_verify($this->request->getPost('user_password'),$user['user_password']))
            {
                return redirect()->back()->withInput()->with('error','invalid email or password');
            }

                session()->set([
                    'user_id' => $user['user_id'],
                    'role_id' =>$user['role_id'],
                     'islogged_in' => true,
                
                ]);
                if((int) $user['role_id']==2)
                    {
                        return redirect()->to('librarian');
                    }
                
                    return redirect()->to('reader');

    }
    public function signup()
    {

        return view('SignupView');
    }

    public function store()
    {
         $rules=[
                'user_role' => 'required|in_list[reader , librarian]',
                'user-email' => 'required|valid_email',
                'user_password' => 'required|min_length[6]',
                'user_name' => 'required|alpha_space|min_length[1]|max_length[100]',
                'confirm_password' => 'required|matches[user_password]',
        ];
        if(!$this->validate($rules))
            {
                return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
            }

        $userModel = new LibraryModel();
         $requestedRole = $this->request->getPost('user_role') ?: 'reader';
        $isLibrarianRequest = ($requestedRole === 'librarian');
        $role_id = ($requestedRole === 'librarian') ? 2 : 1;
        
        $userModel ->insert(
            [
                'user_name' => $this->request->getPost('user_name'),
                'user-email' => $this->request->getPost('user-email'),
                'user_password' => password_hash($this->request->getPost('user_password'),PASSWORD_DEFAULT), 
                'role_id' => $role_id,

            ]
        );
        return redirect()->to(base_url('/'));
    }

     public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('signin'));
    }

    public function forgotPassword()
{
    return view('ForgotPasswordView');
}

public function sendResetLink()
{
    if (! $this->validate(['user-email' => 'required|valid_email'])) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $email = $this->request->getPost('user-email');
    $userModel = new LibraryModel();
    $user = $userModel->where('user-email', $email)->first();

    // Always show a generic message to avoid revealing registered emails
    if (! $user) {
        return redirect()->back()->with('message', 'If that email exists, a reset link has been sent.');
    }

    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

    $userModel->update($user['user_id'], [
        'reset_token'   => hash('sha256', $token),
        'reset_expires' => $expires,
    ]);

    $resetLink = base_url("reset-password/{$token}");

    // Send email via CI4 Email library
    $emailService = \Config\Services::email();
    $emailService->setTo($email);
    $emailService->setSubject('Library Portal - Password Reset');
    $emailService->setMessage("Click the link below to reset your password (expires in 1 hour):<br><a href='{$resetLink}'>Reset Password</a>");

    if ($emailService->send()) {
        return redirect()->back()->with('message', 'Password reset link sent to your email.');
    }

    // Fallback for local testing when SMTP is not configured yet
    return redirect()->back()->with('message', "Local Dev Reset Link: <a href='{$resetLink}'>Click here to reset</a>");
}

public function resetPassword($token = null)
{
    $userModel = new LibraryModel();
    $hashedToken = hash('sha256', (string) $token);

    $user = $userModel->where('reset_token', $hashedToken)
                      ->where('reset_expires >=', date('Y-m-d H:i:s'))
                      ->first();

    if (! $user) {
        return redirect()->to('forgot-password')->with('error', 'Invalid or expired reset link.');
    }

    return view('ResetPasswordView', ['token' => $token]);
}

public function updatePassword()
{
    $rules = [
        'token'            => 'required',
        'user_password'    => 'required|min_length[6]',
        'confirm_password' => 'required|matches[user_password]',
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()->with('errors', $this->validator->getErrors());
    }

    $token = $this->request->getPost('token');
    $userModel = new LibraryModel();

    $user = $userModel->where('reset_token', hash('sha256', $token))
                      ->where('reset_expires >=', date('Y-m-d H:i:s'))
                      ->first();

    if (! $user) {
        return redirect()->to('forgot-password')->with('error', 'Invalid or expired reset link.');
    }

    $userModel->update($user['user_id'], [
        'user_password' => password_hash($this->request->getPost('user_password'), PASSWORD_DEFAULT),
        'reset_token'   => null,
        'reset_expires' => null,
    ]);

    return redirect()->to('signin')->with('message', 'Password updated! Please log in.');
}

}
