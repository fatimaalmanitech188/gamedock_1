<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    //Show the feedback form
    public function show(){
        return view('customerfb');
    }
    //Handles feedback form submission
    public function submit(Request $request){

        //Validate the form data
        $validated = $request->validate([
            'name'=> 'required|string|max:255',
            'email'=> 'required|email|max:255',
            'order_number'=>'nullable|string|max:255',
            'product_name'=>'nullable|string|max:255',
            'overall_rating'=>'required|integer|min:1|max:5',
            'category'=>'required|string',
            'feedback'=> 'required|string',
            'recommend'=> 'required|string|in:yes,maybe,no',
        ]);

        //Save feedback to database
        Feedback::create($validated);

        //Redirect to thank you page with success message
        return redirect('/thank-you')->with('success','Thank you for your valuable feedback!');
    }
    //View all feedback(Admin panel)
    public function index(){
        $feedbacks = Feedback::orderBy('created_at', 'desc')->get();
        return view('admin.feedback', compact('feedbacks'));
    }
}
