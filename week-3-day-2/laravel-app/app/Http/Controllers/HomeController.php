<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $title = 'Student Portal';
        $message = 'Welcome to our Student Portal!';
        $students = [
            'Arun',
            'Priya',
            'Kavin'
        ];

        return view('home', compact('title', 'message', 'students'));
    }

    public function about()
    {
        $title = 'About Us';

        return view('about', compact('title'));
    }
}