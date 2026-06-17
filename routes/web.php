<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

// Newsletter / "10% off your first photoshoot" signup.
Route::post('/subscribe', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    // In a real app you'd persist this / push to a mailing list.
    // Here we simply flash a confirmation back to the landing page.
    return redirect()->route('home')
        ->with('subscribed', "Thanks! Your 10% discount code is on its way to {$request->email}.")
        ->withFragment('newsletter');
})->name('subscribe');

// "Let's Work Together" contact form.
Route::post('/contact', function (Request $request) {
    $request->validate([
        'name'    => ['required', 'string', 'max:120'],
        'email'   => ['required', 'email'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    return redirect()->route('home')
        ->with('contacted', "Thanks {$request->name}, we received your message and will be in touch shortly.")
        ->withFragment('contact');
})->name('contact');
