<?php
namespace App\Controllers;

use App\Models\BookSuggestionModel;
class ReaderController extends BaseController
{
    public function reader()
    {
        $session = session();

        if (! $session->get('islogged_in') || ! $session->get('user_id')) {
            return redirect()->to(site_url('signin'))->with('error', 'Please sign in to view your suggestions.');
        }

        $model = new BookSuggestionModel();
        $suggestions = $model
            ->where('user_id', (int) $session->get('user_id'))
            ->orderBy('book_id', 'DESC')
            ->findAll();

        return view('ReaderView', ['suggestions' => $suggestions]);
    } 

    public function storeReader()
    {
        $session = session();

        if (! $session->get('islogged_in') || ! $session->get('user_id')) {
            return redirect()->to(site_url('signin'))->with('error', 'Please sign in to submit a book suggestion.');
        }

        $rules = [
            'book_name'       => 'required|max_length[100]',
            'book_publisher'  => 'required|max_length[100]',
            'book_language'   => 'required|max_length[100]',
            'book_author'     => 'required|max_length[100]',
            'book_suggestion' => 'permit_empty|string',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new BookSuggestionModel();
        $data = [
            'book_name'       => trim((string) $this->request->getPost('book_name')),
            'book_publisher'  => trim((string) $this->request->getPost('book_publisher')),
            'book_language'   => trim((string) $this->request->getPost('book_language')),
            'book_author'     => trim((string) $this->request->getPost('book_author')),
            'book_suggestion' => trim((string) $this->request->getPost('book_suggestion')),
            'book_status'     => 'pending',
            'user_id'         => (int) $session->get('user_id'),
        ];

        if (! $model->insert($data)) {
            return redirect()->back()->withInput()->with('error', 'Could not save your suggestion. Please try again.');
        }

        return redirect()->to(site_url('reader'))->with('status', 'Suggestions added successfully');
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