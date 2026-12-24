<?php
namespace App\Controllers;

use App\Models\LibraryModel;
use App\Models\BookSuggestionModel;
class LibrarianController extends BaseController
{
    public function librarian()
    {
        $session = session();
        $model = new BookSuggestionModel();
        $usermodel = new LibraryModel();

        $users = $usermodel->findAll();        
        

        // $suggestions = $model->where('user_id',(int)$session->get('user_id'))->orderBy('book_id','DESC')->findAll();

         $data = [
            'suggestions' => $model->findAll(),
            'userName' => array_column($users , 'user_name' , 'user_id'),

        ];

        // return view('LibrarianView',['suggestions' => $suggestions]);
        return view('LibrarianView',$data);
    } 

    public function updateLibrarian($book_id)
    {
        $session = session();

        if (! $session->get('islogged_in') || ! $session->get('role_id')==2) {
            return redirect()->to(site_url('signin'))->with('error', 'Unauthorised access');
        }

        $rules = [
            
            'book_status' => 'required|in_list[pending, approved, denied]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new BookSuggestionModel();
        $data = [
            // 'book_suggestion' => trim((string) $this->request->getPost('book_suggestion')),
            'book_status'     => trim((String) $this->request->getPost('book_status')),
            // 'user_id'         => (int) $session->get('user_id'),
            'reason' => trim((String) $this->request->getpost('reason')),
        ];


        if (! $model->update((int)$book_id , $data)) {
            return redirect()->back()->withInput()->with('error', 'error occured');
        }

        return redirect()->to(site_url('librarian'))->with('status', 'Action taken Successfully');
    }

    //post
    // public function denyReason()
    // {
    //     $model = new BookSuggestionModel();
    //     $model->
    // }
    }
