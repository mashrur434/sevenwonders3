<?php

namespace App\Http\Controllers;

use App\Mail\NewsMail;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|min:10'
        ]);

        $subscribers = Subscriber::all();

        foreach($subscribers as $subscriber){

            Mail::to($subscriber->email)
                ->send(new NewsMail($request->message));

        }

        return back()->with('success', 'Newsletter sent!');
    }
}
