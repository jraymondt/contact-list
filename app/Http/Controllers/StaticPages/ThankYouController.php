<?php

namespace App\Http\Controllers\StaticPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ThankYouController extends Controller
{
    public function index()
    {
        return view('static_pages.contact-us');
    }

    public function thankyou()
    {
        return view('static_pages.thankyou');
    }
}
