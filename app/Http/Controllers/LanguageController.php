<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function Khmer()
    {
        session()->get('language'); //get one language
        session()->forget('language'); //change language that checked
        Session::put('language', 'khmer'); //put language what see
        return redirect()->back();
    }
    public function English()
    {
        session()->get('language');
        session()->forget('language');
        Session::put('language', 'english');

        return redirect()->back();
    }

}
