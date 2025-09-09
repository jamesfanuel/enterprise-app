<?php

use Illuminate\Support\Facades\Route;

// Login Page
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    // setelah login langsung ke halaman pilih module
    return redirect()->route('sso.module');
})->name('login.post');

// Halaman Pilih Module (SSO)
Route::get('/sso/module', function () {
    return view('auth.sso');
})->name('sso.module');

// Setelah pilih module → redirect ke dashboard
Route::post('/sso/module', function (\Illuminate\Http\Request $request) {
    $module = $request->input('module');
    return redirect()->route('dashboard', ['module' => $module]);
})->name('sso.module.submit');

// Dashboard (dynamic by module)
// routes/web.php
Route::get('/dashboard/{module}', function ($module) {
    return view('dashboard', ['module' => strtoupper($module)]);
});


