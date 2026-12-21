<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Routing\Route as LaravelRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/**
 * Penyapu: setiap akun demo membuka seluruh halaman GET tanpa parameter.
 * Tidak boleh ada respons 5xx; 403 hanya sah untuk halaman role lain.
 */
beforeEach(function () {
    $this->withoutVite();
    Storage::fake('local');
    $this->seed(DatabaseSeeder::class);
});

it('opens every parameterless GET page for every demo account without server errors', function () {
    $routes = collect(Route::getRoutes()->getRoutes())->filter(fn (LaravelRoute $r) => in_array('GET', $r->methods(), true)
        && ! str_contains($r->uri(), '{') && ! str_starts_with($r->uri(), 'up') && ! str_starts_with($r->uri(), 'storage') && ! str_starts_with($r->uri(), 'broadcasting'));

    $emails = ['admin@unud.ac.id', 'dosen1@unud.ac.id', 'dosen2@unud.ac.id', 'mahasiswa1@student.unud.ac.id'];
    $checked = 0;
    foreach ($emails as $email) {
        $user = User::where('email', $email)->firstOrFail();
        foreach ($routes as $route) {
            $status = $this->actingAs($user)->get('/'.$route->uri())->getStatusCode();
            expect($status)->toBeLessThan(500, "{$email} GET /{$route->uri()} -> {$status}");
            $checked++;
        }
    }
    expect($checked)->toBeGreaterThan(100);
});

it('serves guest pages', function () {
    foreach (['/', '/login', '/prestasi-publik', '/pkm-publik'] as $uri) {
        $this->get($uri)->assertOk();
    }
});

it('sends each demo account to its own dashboard', function () {
    foreach (['admin@unud.ac.id' => 'dashboard.admin', 'dosen1@unud.ac.id' => 'dashboard.dosen', 'mahasiswa1@student.unud.ac.id' => 'dashboard.mahasiswa'] as $email => $route) {
        $user = User::where('email', $email)->firstOrFail();
        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route($route));
        $this->actingAs($user)->get(route($route))->assertOk();
    }
});

it('has no leftover letter (surat) routes', function () {
    $names = collect(Route::getRoutes()->getRoutes())->map->getName()->filter();
    expect($names->filter(fn ($n) => str_starts_with($n, 'surat.')))->toBeEmpty();
});
