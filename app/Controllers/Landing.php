<?php

namespace App\Controllers;

class Landing extends BaseController
{
    public function about()
    {
        return view('landing/about');
    }

    public function solution()
    {
        return view('landing/solution');
    }

    public function features()
    {
        return view('landing/features');
    }

    public function pricing()
    {
        return view('landing/pricing');
    }
}