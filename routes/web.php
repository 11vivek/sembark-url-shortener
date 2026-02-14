<?php

use Illuminate\Support\Facades\Route;
use App\Models\ShortUrl;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\InvitationController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH + APP ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // SuperAdmin invite admin
    Route::middleware('role:super_admin')->group(function(){
        Route::post('/invite-admin',[InvitationController::class,'inviteAdmin']);
    });

    // Admin + Member URL routes
    Route::middleware('role:admin,member')->group(function(){
        Route::get('/short-urls', [ShortUrlController::class,'index'])->name('short-urls.index');
        Route::post('/short-urls', [ShortUrlController::class,'store'])->name('short-urls.store');
    });

});

/*
|--------------------------------------------------------------------------
| PUBLIC SHORT URL REDIRECT (MUST BE LAST ROUTE)
|--------------------------------------------------------------------------
*/

Route::get('/{code}', function ($code) {
    $url = ShortUrl::where('short_code',$code)->firstOrFail();
    return redirect($url->original_url);
});
