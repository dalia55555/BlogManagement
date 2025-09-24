<?php

namespace App\Http\Controllers;

class LangController extends Controller
{
    public function changeLang($lang)
    {
        session()->put('lang', $lang);

        return redirect()->back();

    }
}
