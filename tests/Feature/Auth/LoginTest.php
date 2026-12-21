<?php

use App\Models\User;

it('logs in each role and redirects to its dashboard', function (string $state, string $route) {
    $user = User::factory()->{$state}()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route($route));
    $this->assertAuthenticatedAs($user);
})->with([['admin', 'dashboard.admin'], ['dosen', 'dashboard.dosen'], ['mahasiswa', 'dashboard.mahasiswa']]);

it('rejects wrong password and inactive accounts', function () {
    $user = User::factory()->create();
    $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');

    $inactive = User::factory()->inactive()->create();
    $this->post('/login', ['email' => $inactive->email, 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
});
