<?php

namespace App\Http\Controllers\StaticPages;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function index()
    {
        //get the topics
        $topics = Topic::all();
        //return the contact-us view with the topics
        return view('static_pages.contact-us')
            ->with('topics', $topics);
    }

    public function thankyou()
    {
        return view('static_pages.thank-you');
    }
    public function store(Request $request)
    {
        dd($request->all());
    }
}
