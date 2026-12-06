<?php

use App\Http\Controllers\ImpersonationController;
use App\Livewire\Actions\AcceptTeamInvitation;
use App\Livewire\Admin\Permissions;
use App\Livewire\Admin\Permissions\CreatePermission;
use App\Livewire\Admin\Permissions\EditPermission;
use App\Livewire\Admin\Roles;
use App\Livewire\Admin\Roles\CreateRole;
use App\Livewire\Admin\Roles\EditRole;
use App\Livewire\Admin\Users;
use App\Livewire\Admin\Users\CreateUser;
use App\Livewire\Admin\Users\EditUser;
use App\Livewire\Admin\Users\ViewUser;
use App\Livewire\Dashboard;
use App\Livewire\Home;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Locale;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use App\Livewire\Teams\CreateTeam;
use App\Livewire\Teams\Index;
use App\Livewire\Teams\ManageTeam;
use App\Models\TeamInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');

Route::get('/dashboard', Dashboard::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function (): void {

    // Impersonations
    Route::post('/impersonate/{user}', [ImpersonationController::class, 'store'])->name('impersonate.store')->middleware('can:impersonate');
    Route::delete('/impersonate/stop', [ImpersonationController::class, 'destroy'])->name('impersonate.destroy');

    // Settings
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/two-factor', TwoFactor::class)->name('settings.two-factor');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
    Route::get('settings/locale', Locale::class)->name('settings.locale');

    // Teams
    if (config('teams.enabled')) {
        Route::prefix('teams')->as('teams.')->group(function (): void {
            Route::get('/', Index::class)->name('index');
            Route::get('/create', CreateTeam::class)->name('create');
            Route::get('/{team}', ManageTeam::class)->name('manage');
            Route::get('/invitations/{invitation}/accept', function (Request $request, TeamInvitation $invitation) {
                try {
                    app(AcceptTeamInvitation::class)($invitation, (string) $request->query('token'));
                    session()->flash('success', __('teams.invitation_accepted'));

                    return redirect()->route('teams.index');
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());

                    return redirect()->route('teams.index');
                }
            })->name('invitations.accept');
        });
    }

    // Admin
    Route::prefix('admin')->as('admin.')->group(function (): void {
        Route::get('/', App\Livewire\Admin\Index::class)->middleware(['auth', 'verified'])->name('index')->middleware('can:access dashboard');
        Route::get('/users', Users::class)->name('users.index')->middleware('can:view users');
        Route::get('/users/create', CreateUser::class)->name('users.create')->middleware('can:create users');
        Route::get('/users/{user}', ViewUser::class)->name('users.show')->middleware('can:view users');
        Route::get('/users/{user}/edit', EditUser::class)->name('users.edit')->middleware('can:update users');
        Route::get('/roles', Roles::class)->name('roles.index')->middleware('can:view roles');
        Route::get('/roles/create', CreateRole::class)->name('roles.create')->middleware('can:create roles');
        Route::get('/roles/{role}/edit', EditRole::class)->name('roles.edit')->middleware('can:update roles');
        Route::get('/permissions', Permissions::class)->name('permissions.index')->middleware('can:view permissions');
        Route::get('/permissions/create', CreatePermission::class)->name('permissions.create')->middleware('can:create permissions');
        Route::get('/permissions/{permission}/edit', EditPermission::class)->name('permissions.edit')->middleware('can:update permissions');
    });
});

require __DIR__.'/auth.php';
