<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/clear-all', function () {
    \Artisan::call('config:clear');
    \Artisan::call('cache:clear');
    \Artisan::call('view:clear');
    \Artisan::call('route:clear');
    return "All cache cleared and path updated!";
});

Route::get('/create-real-link', function () {
    $target = base_path('storage/app/public');
    $link = dirname(base_path()) . '/public_html/public/storage';

    if (file_exists($link) || is_link($link)) {
        @unlink($link);
    }

    if (symlink($target, $link)) {
        return "অভিনন্দন! এবার আসল স্টোরেজ লিংক সঠিকভাবে তৈরি হয়েছে।";
    }

    return "দুঃখিত! লিংক তৈরি করা যায়নি।";
});

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/facilities', [PageController::class, 'facilities'])->name('facilities');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/sustainability', [PageController::class, 'sustainability'])->name('sustainability');
Route::get('/achievements', [PageController::class, 'achievements'])->name('achievements');
Route::get('/insights', [PageController::class, 'insights'])->name('insights');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/contact', function (Request $request) {

    $validated = $request->validate([
        'name'    => 'required|string|max:120',
        'company' => 'nullable|string|max:160',
        'email'   => 'nullable|email|max:255',
        'phone'   => ['required', 'string', 'regex:/^\+\d{1,4}\d{10,11}$/'],
        'topic'   => 'nullable|string|max:120',
        'message' => 'required|string|max:5000',
    ], [
        'phone.regex' => 'Phone number must be 10 or 11 digits (country code is added automatically).',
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


// ---------------- admin route ----------
Route::prefix('admin')->name('admin.')->group(function () {

    // admin create 
    // -----/admin/create?name=John&email=john@mail.com&password=123456-------
    Route::get('/create', [AdminAuthController::class, 'create']);
    // Auth (guest only)
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected
    Route::middleware('admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
        Route::delete('contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
    });
});
