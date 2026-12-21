<?php
namespace App\Controllers;

use App\Models\LibraryModel;
class ReaderController extends BaseController
{
    public function libarrian()
    {
        return view('LibrarianView');
    } 
}