<?php
namespace App\Controllers;

use App\Models\LibraryModel;
class ReaderController extends BaseController
{
    public function reader()
    {
        return view('ReaderView');
    } 

    public function storeReader()
    {
        $session = session();

        // Check that the current user is authenticated and has Reader status (role_id = 1)
        // if (! $session->get('isLoggedIn') || (int) $session->get('role_id') !== 1) {
        //     return redirect()->to('/signin')->with('errors', [
        //         'auth' => 'Reader status is required to perform this action.',
        //     ]);
        // }

        // $rules = [
        //     'user_name'     => 'required|min_length[2]|max_length[100]',
        //     'user_email'    => 'required|valid_email|is_unique[users.user_email]',
        //     'user_password' => 'required|min_length[6]',
        // ];

        // if (! $this->validate($rules)) {
        //     return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        // }

        // $data = [
        //     'user_name'     => trim((string) $this->request->getPost('user_name')),
        //     'user_email'    => strtolower(trim((string) $this->request->getPost('user_email'))),
        //     'user_password' => password_hash((string) $this->request->getPost('user_password'), PASSWORD_DEFAULT),
        //     'role_id'       => 1, 
        // ];

         $model = new LibraryModel();
         $data =[
            'book_name'=>$this->request->getPost('book_name'),
            'book_publisher'=>$this->request->getPost('book_publisher'),
            'book_language'=>$this->request->getPost('book_language'),
            'book_author'=>$this->request->getPost('book_author'),
            'book_suggestion'=>$this->request->getPost('book_suggestion'),
            'book_status'=>$this->request->getPost('book_status'),
            'user_id'=>$this->request->getPost('user_id'),
            'created_at'=>$this->request->getPost('created_at'),
           
            // 'access_level',
        ];
        $model->save($data);
        return redirect()->to(base_url('reader'))->with('status','Suggestions added successfully');

    }
    public function suggestion()
    {
        return view('SuggestionForm');
    }

    public function checkstatus()
    {
        return view('StatusCheckView');
    }
}