<?php

use App\Livewire\Admin\Roles;
use App\Livewire\Admin\Roles\CreateRole;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('an alert on the current page is dispatched as a browser event', function (): void {
    $user = User::factory()->create();
    $user->givePermissionTo(['view roles', 'delete roles']);

    $role = Role::create(['name' => 'test role']);

    Livewire::actingAs($user)
        ->test(Roles::class)
        ->call('deleteRole', (string) $role->id)
        ->assertDispatched('alert', type: 'success', message: __('roles.role_deleted'));
});

test('a flashed alert is kept in the session for the page after the redirect', function (): void {
    $user = User::factory()->create();
    $user->givePermissionTo('create roles');

    Livewire::actingAs($user)
        ->test(CreateRole::class)
        ->set('name', 'Editors')
        ->set('selectedPermissions', [(string) Permission::findByName('view roles')->id])
        ->call('createRole')
        ->assertRedirect(route('admin.roles.index'));

    expect(session('alert'))->toBe([
        'type' => 'success',
        'message' => __('roles.role_created'),
    ]);
});

test('the admin layout shows a flashed alert', function (): void {
    $user = User::factory()->create();
    $user->givePermissionTo('view roles');

    $this->actingAs($user)
        ->withSession(['alert' => ['type' => 'success', 'message' => 'Flashed alert text']])
        ->get(route('admin.roles.index'))
        ->assertOk()
        ->assertSee('Flashed alert text');
});

test('the flash alert partial renders nothing without a flashed alert', function (): void {
    expect(trim(view('partials.flash-alert')->render()))->toBe('');
});
