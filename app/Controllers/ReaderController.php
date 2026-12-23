<?php
namespace App\Controllers;

use App\Models\LibraryModel;
class ReaderController extends BaseController
{
    public function reader()
    {
        return view('ReaderView');
    } 
    public function suggestion()
    {
        return view('SuggestionForm');
    }
}