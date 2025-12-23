<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Documents\Index as DocumentsIndex;
use App\Livewire\Documents\Upload;
use App\Livewire\Documents\Sign;
use App\Livewire\Documents\Verify;
use App\Livewire\Admin\Users;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', Login::class)->name('login')->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/documents', DocumentsIndex::class)->name('documents.index');
    Route::get('/documents/upload', Upload::class)->name('documents.upload');
    Route::get('/documents/sign/{document?}', Sign::class)->name('documents.sign');
    Route::get('/verify', Verify::class)->name('documents.verify');

    Route::get('/admin/users', Users::class)->name('admin.users')->middleware('can:view-admin');
    Route::get('/admin/activities', \App\Livewire\Admin\ActivityLogs::class)->name('admin.activities')->middleware('can:superuser');
    Route::get('/admin/impersonate/{user}', [\App\Http\Controllers\ImpersonateController::class, 'impersonate'])->name('admin.impersonate')->middleware('can:superuser');

    Route::get('/documents/{document}/view', [\App\Http\Controllers\DocumentController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/signed', [\App\Http\Controllers\DocumentController::class, 'showSigned'])->name('documents.show-signed');

    Route::post('/logout', function () {
        auth()->logout();
        return redirect()->route('login');
    })->name('logout');
});
