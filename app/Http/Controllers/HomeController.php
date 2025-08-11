<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    public function cases()
    {
        return view('cases');
    }

    public function contact()
    {
        return view('contact');
    }

    public function storeContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'case_type' => 'nullable|string|max:255',
        ]);

        // For now, we'll just redirect with a success message
        // In a real application, you would save this to a database
        return redirect()->back()->with('success', 'Your message has been sent successfully! We will get back to you soon.');
    }
}
