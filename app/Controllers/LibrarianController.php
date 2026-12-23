<?php
namespace App\Controllers;

use App\Models\LibraryModel;
class LibrarianController extends BaseController
{
    public function librarian()
    {
        return view('LibrarianView');
    } 
}