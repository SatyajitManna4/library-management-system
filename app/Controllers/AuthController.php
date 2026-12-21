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
        $userModel = new LibraryModel();
        $user = $userModel->where('user-email',$this->request->getPost('user-email'))->first();
        if($user && password_verify($this->request->getPost('user_password'),$user['user_password']))
            {
                session()->set([
                    'user_id' => $user['user_id'],
                    'role_id' =>$user['role_id'],
                     'logged_in' => true,
                
                ]);
                return redirect()->to($user['role_id']=== 2 ? site_url('librarian'):site_url('reader'));
                // if(session()->get('logged_in')=== true && session()->get('role_id')=== 2){
                //     return redirect()->to(site_url('librarian'));
                // }
                // else{
                //     return redirect()->to(site_url('reader'));
                // }
            }
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');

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
            $data=[
                'user_name' => $this->request->getPost('user_name'),
                'user-email' => $this->request->getPost('user-email'),
                'user_password' => password_hash($this->request->getPost('user_password'),PASSWORD_DEFAULT), 
                'role_id' => $role_id,

            ]
        );
        return redirect()->to(base_url('/'));
    }
}
?>