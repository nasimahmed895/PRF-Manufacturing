<?php

use App\Http\Controllers\PageController;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/facilities', [PageController::class, 'facilities'])->name('facilities');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/sustainability', [PageController::class, 'sustainability'])->name('sustainability');
Route::get('/achievements', [PageController::class, 'achievements'])->name('achievements');
Route::get('/insights', [PageController::class, 'insights'])->name('insights');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/contact', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:120',
        'company' => 'nullable|string|max:160',
        'email' => 'nullable|email|max:255',
        'phone' => 'required|max:255',
        'topic' => 'nullable|string|max:120',
        'message' => 'required|string|max:5000',
    ]);
    ContactMessage::create($validated);

    return redirect()->route('contact.success');
})->name('contact.submit');

Route::get('/contact/success', function () {
    return view('contact-success');
})->name('contact.success');


Route::post('/subscribe', function (Request $request) {

    $request->validate([
        'email' => 'required|email|max:255|unique:newsletter_subscribers,email',
    ]);

    NewsletterSubscriber::create([
        'email' => $request->email,
    ]);

    return back()->with('status', 'Thank you for subscribing!');
})->name('newsletter.subscribe');
