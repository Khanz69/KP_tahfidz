<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index():string
    {
        return view('Home');
    }
        public function About_me():string
    {
        return view('About');
    }
}