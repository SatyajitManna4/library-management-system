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

        // $rules= [
        //     'user_name' => 'required'|min_length[2]|max_length[100],
        //     'user_email' => 'required'|min_length[8],
        // ];


        return view('SignupView');
    }

    public function store()
    {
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
}
