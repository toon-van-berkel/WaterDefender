<?php

use App\Events\MessageSent;
use App\Http\Controllers\DonationResultController;
use App\Http\Controllers\GuestActivationController;
use App\Http\Controllers\StripeWebhookController;
use App\Livewire\Pages\About\ShowAbout;
use App\Livewire\Pages\Admin\ActivityIndex;
use App\Livewire\Pages\Admin\ShowAdmin;
use App\Livewire\Pages\Admin\ShowDonationHistory;
use App\Livewire\Pages\Dashboard\ShowDashboard;
use App\Livewire\Pages\Donate\CreateDonation;
use App\Livewire\Pages\Donate\DonationsOverview;
use App\Livewire\Pages\Landing\ShowLanding;
use App\Livewire\Pages\Profile\ShowLogin;
use App\Livewire\Pages\Profile\ShowProfile;
use App\Livewire\Pages\Profile\ShowRegister;
use App\Livewire\Pages\Support\SearchSupporter;
use App\Livewire\Pages\Support\ShowFaq;
use App\Livewire\Pages\Support\ShowSupporterProfile;
use App\Livewire\Pages\Support\SupportInbox;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

Route::get('/', ShowLanding::class)->name('home');
Route::get('/about', ShowAbout::class)->name('about');
Route::get('/donate', CreateDonation::class)
    ->name('donations.create');
Route::get('/donate/result', DonationResultController::class)
    ->middleware('throttle:30,1')
    ->name('donations.result');
Route::get('/search/supporter', SearchSupporter::class)->name('supporter.search');
Route::get('/search/supporter/{supporter}', ShowSupporterProfile::class)->name('supporter.profile');

Route::get('/faq', ShowFaq::class)->name('pages.support.faq');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ShowDashboard::class)
        ->name('dashboard');

    Route::get('/dashboard/profile', ShowProfile::class)
        ->name('dashboard.profile');

    Route::get('/dashboard/donations', DonationsOverview::class)
        ->name('dashboard.donations');
});

Route::get('/admin/activity', ActivityIndex::class)
    ->middleware(['auth', 'admin'])
    ->name('admin.activity');

Route::view('/privacy-policy', 'pages.information', ['title' => 'Privacy Policy'])
    ->name('privacy-policy');

Route::view('/donation-terms', 'pages.information', ['title' => 'Donation Terms'])
    ->name('donation-terms');

Route::view('/monthly-donations', 'pages.information', ['title' => 'Managing and Cancelling Monthly Donations'])
    ->name('monthly-donations');

Route::middleware(['auth', 'role:1'])->group(function () {
    Route::livewire('/dashboard/support/inbox', SupportInbox::class)->name('support.inbox');
});

// Guest routes
Route::livewire('/register', ShowRegister::class)
    ->middleware('guest')
    ->name('register.show');
Route::livewire('/login', ShowLogin::class)
    ->middleware('guest')
    ->name('login.show');

// Guest accounts can only be activated through a valid, unexpired
// activation link sent to the donor's email address.
Route::middleware(['guest', 'signed', 'throttle:10,1'])->group(function () {
    Route::get('/register/activate/{user}/{emailHash}', [GuestActivationController::class, 'show'])
        ->name('guest.activate.show');

    Route::post('/register/activate/{user}/{emailHash}', [GuestActivationController::class, 'store'])
        ->name('guest.activate.store');
});

Route::post('/stripe/webhook', StripeWebhookController::class)
    ->name('stripe.webhook');

// Auth routes
Route::view('/logout', 'pages.user.logout')
    ->middleware('auth')
    ->name('logout.show');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Live Chat routes
Route::middleware('auth')->group(function () {
    Route::get('/chat', function () {
        $messages = Message::with('user')->latest()->take(50)->get()->reverse();

        return view('chat', compact('messages'));
    })->name('chat');

    Route::post('/chat', function (Request $request) {
        $request->validate(['body' => 'required|string|max:1000']);

        $message = $request->user()->messages()->create([
            'body' => $request->body,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message->load('user'));
    });
});

// Admin routes
Route::livewire('/admin', ShowAdmin::class)
    ->middleware(['auth', 'can:manage-support-roles'])
    ->name('admin.show');

Route::livewire('/admin/supporters/{supporter}/donations', ShowDonationHistory::class)
    ->middleware(['auth', 'can:view-donation-history'])
    ->withTrashed()
    ->name('admin.supporters.donations');
    