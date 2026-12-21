<?php
namespace App\Controllers;

use App\Models\LibraryModel;
class AuthController extends BaseController
{
    public function signin()
    {
        return view('signinView');
    }

    public function auth()
    {
        $user = (new LibraryModel())->where('email',$this->request->getPost('email')->first());
        if($user && password_verify($this->request->getPost('user_password'),$user['user_password']))
            {
                session()->set([
                    'user_id' => $user['user_id'],
                    'user_role' =>$user['role'],
                
                ]);
                return redirect()->to($user['role']=== 'librarian' ? site_url('librarian'):site_url('reader'));
            }

    }
    public function signup()
    {

        // $rules= [
        //     'user_name' => 'required'|min_length[2]|max_length[100],
        //     'user_email' => 'required'|min_length[8],
        // ];


        return view('SignupView');
    }

    public function store()
    {
         $requestedRole = $this->request->getPost('user_role') ?: 'reader';
        $isLibrarianRequest = ($requestedRole === 'librarian');
        $role_id = ($requestedRole === 'librarian') ? 2 : 1;
        $userModel = new LibraryModel();
        $userModel =insert(
            [
                'user_name' => $this->request->getPost('user_name'),
                'user_email' => $this->request->getPost('user_email'),
                'user_password' => password_hash($this->request->getPost('user_password'),PASSWORD_DEFAULT), 
                'role_id' => $role_id,

            ]
        );
        return redirect()->to(base_url('signin'));
    }
}
?>