<?php
namespace App\Controllers;
class LibraryController extends BaseController
{
    public function signin()
    {
        return view('signinView');
    }

    public function signup()
    {
        return view('SignupView');
    }
}
?>