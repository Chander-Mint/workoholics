<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\FeedBack;
use Illuminate\Http\Request;

class FeedBackController extends Controller
{
    public function index()
    {
        $feedbacks = FeedBack::all();
        return view('feedback.index', compact('feedbacks'));

    }
    public function create()
    {
        $companies = Company::all();
        return view('feedback.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $inputs = $request->validate([
            'name' => ['required'],
            'company' => ['required'],
            'message' => ['required'],

        ]);
        $feedback = FeedBack::create([
            'name' => $request->input('name'),
            'company' => $request->input('company'),
            'message' => $request->input('message'),


        ]);

        return redirect()->route('feedback.create')->with('success', 'Feedback submitted successfully');
    }


}
