<?php

use App\Livewire\Products\ProductCreate;
use App\Livewire\Products\ProductEdit;
use App\Livewire\Products\ProductIndex;
use App\Livewire\Products\ProductShow;
use App\Livewire\Roles\RoleCreate;
use App\Livewire\Roles\RoleCreate as RolesRoleCreate;
use App\Livewire\Roles\RoleIndex;
use App\Livewire\Roles\RolesEdit;
use App\Livewire\Roles\RolesShow;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use App\Livewire\Users\UsersCreate;
use App\Livewire\Users\UsersDelete;
use App\Livewire\Users\UsersEdit;
use App\Livewire\Users\UserShow;
use App\Livewire\Users\UsersIndex;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::get('users',UsersIndex::class)->name('users.index');
    Route::get('products',ProductIndex::class)->name('products.index');
     Route::get('products/create',ProductCreate::class)->name('products.create');
    Route::get('products/{id}/edit',ProductEdit::class)->name('products.edit');
    Route::get('users/create',UsersCreate::class)->name('users.create');
    Route::get('product/{id}/show',ProductShow::class)->name('products.show');
    Route::get('user/{id}/edit',UsersEdit::class)->name('users.edit');
    Route::get('user/{id}',UserShow::class)->name('users.show');

    Route::get('roles',RoleIndex::class)->name('roles.index');
    Route::get('roles/{id}/edit',RolesEdit::class)->name('roles.edit');
    Route::get('roles/create',RoleCreate::class)->name('roles.create');
    Route::get('roles/{id}/show',RolesShow::class)->name('roles.show');


    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
