<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_registration_page_and_login_has_register_link(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('register'), false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Daftar Akun Penyewa');
    }

    public function test_tenant_can_register_and_is_redirected_to_login_with_success_message(): void
    {
        $response = $this->post(route('register.process'), [
            'name' => 'Budi Santoso',
            'email' => 'Budi.Santoso@Example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');

        // Tidak auto-login sesuai preferensi: diarahkan ke halaman login dulu.
        $this->assertGuest();

        $user = User::where('email', 'budi.santoso@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('Budi Santoso', $user->name);
        $this->assertSame('user', $user->role);

        // Setelah registrasi, penyewa bisa login dan mengakses portal penghuni.
        $this->post(route('login.process'), [
            'email' => 'budi.santoso@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard.user'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('penghuni.kamar'))
            ->assertOk()
            ->assertSee('Akun Anda belum terhubung dengan data penyewa')
            ->assertSee('budi.santoso@example.com');
    }

    public function test_registration_always_locks_role_to_user_even_if_admin_or_pemilik_is_sent(): void
    {
        $this->post(route('register.process'), [
            'name' => 'Coba Admin',
            'email' => 'cobaadmin@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ])->assertRedirect(route('login'));

        $this->post(route('register.process'), [
            'name' => 'Coba Pemilik',
            'email' => 'cobapemilik@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'pemilik',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'cobaadmin@example.com',
            'role' => 'user',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'cobapemilik@example.com',
            'role' => 'user',
        ]);
    }

    public function test_one_email_can_only_register_one_account_case_insensitively(): void
    {
        User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => 'rahasia123',
            'role' => 'user',
        ]);

        $response = $this->from(route('register'))->post(route('register.process'), [
            'name' => 'Siti Duplikat',
            'email' => 'SITI@Example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');

        $this->assertSame(1, User::whereRaw('LOWER(email) = ?', ['siti@example.com'])->count());
    }

    public function test_seeded_admin_and_pemilik_can_login_without_self_registration(): void
    {
        $this->seed(DatabaseSeeder::class);
        // Pastikan seeder aman dijalankan ulang tanpa error duplikat.
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login.process'), [
            'email' => 'admin@alivar.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard.admin'));

        $this->post(route('logout'));

        $this->post(route('login.process'), [
            'email' => 'pemilik@alivar.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard.kamar'));
    }

    public function test_api_register_creates_tenant_account_only_and_rejects_duplicate_email(): void
    {
        $this->postJson('/api/register', [
            'name' => 'API Penyewa',
            'email' => 'api.penyewa@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ])
            ->assertCreated()
            ->assertJsonPath('user.role', 'user')
            ->assertJsonPath('user.email', 'api.penyewa@example.com');

        $this->postJson('/api/register', [
            'name' => 'API Duplikat',
            'email' => 'API.PENYEWA@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }
}
