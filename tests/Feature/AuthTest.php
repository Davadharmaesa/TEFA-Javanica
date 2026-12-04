<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Console\View\Components\Secret;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PragmaRX\Google2FALaravel\Facade as Google2FA;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // tc-001
    // public function test_tc_auth_001_login_sukses_role_pic() : void {
    //     $secret = Google2FA::generateSecretKey();
    //     $user = User::factory()->create([
    //         'email' => 'buastri@tefa.com',
    //         'password' => bcrypt('kopi123'),
    //         'role' => 'pic',
    //         'two_factor_secret' => $secret,
    //     ]);

    //     $response = $this->post('/login', [
    //         'email' => 'buastri@tefa.com',
    //         'password' => 'kopi123',
    //     ]);

    //     $response->assertStatus(200)
    //              ->assertJson([
    //                 'requires_2fa' => true,
    //                 'user_id' => $user->id,
    //              ]);
    // }

    public function test_tc_auth_002_login_gagal_role_pic(): void
    {
        $user = User::factory()->create([
            'email' => 'buastri@tefa.com',
            'password' => bcrypt('kopi123'),
            'role' => 'PIC',
        ]);

        $response = $this->postJson('/login', [
            'email' => 'buastri@tefa.com',
            'password' => 'salah',
        ]);

        $response->assertStatus(422)
                 ->assertJson([
                     'message' => 'Email atau Password Salah!'
                 ]);
    }

    public function test_tc_auth_002_login_sukses_role_operator(): void
    {
        $user = User::factory()->create([
            'email' => 'pakdeka@tefa.com',
            'password' => bcrypt('kopi123'),
        ]);

        $response = $this->postJson('/login', [
            'email' => 'pakdeka@tefa.com',
            'password' => 'kopi123',
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                    'redirect_url' => '/dashboard']);
    }

    public function test_tc_auth_004_login_gagal_role_operator(): void
    {
        $user = User::factory()->create([
            'email' => 'pakdeka@tefa.com',
            'password' => bcrypt('kopi123'),
        ]);

        $response = $this->postJson('/login', [
            'email' => 'pakdeka@tefa.com',
            'password' => 'passwordsalah',
        ]);

        $response->assertStatus(422)
                 ->assertJson(['message' => 'Email atau Password Salah!']);
    }

    public function test_tc_auth_005_login_gagal_mfa_salah(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => Google2FA::generateSecretKey(),
        ]);

        $response = $this->postJson('/verify-2fa', [
            'user_id' => $user->id,
            'otp' => '000000',
        ]);

        $response->assertStatus(422)
                 ->assertJson(['message' => 'Kode OTP Salah atau Kadaluarsa!']);
    }

    // TC-AUTH-005    
    public function test_tc_auth_006_otorisasi_operator_akses_url_pic(): void
    {
        $user = User::factory()->create([
            'role' => 'Operator',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_unconfirmed_2fa_user_is_not_authenticated_and_gets_qr_again_on_retry(): void
    {
        $this->get('/');
        $token = csrf_token();
        $this->app->detectEnvironment(fn () => 'production');

        $user = User::factory()->create([
            'email' => 'guest@tefa.com',
            'password' => bcrypt('password'),
            'role' => 'Guest',
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
        ]);

        // Login pertama -> dapat QR setup, BELUM terautentikasi
        $first = $this->withHeaders(['X-CSRF-TOKEN' => $token])->postJson('/login', [
            'email' => 'guest@tefa.com',
            'password' => 'password',
        ]);

        $first->assertStatus(200)
            ->assertJson(['requires_2fa_setup' => true]);
        $this->assertGuest();

        $secret = $first->json('secret_key');
        $this->assertNotEmpty($secret);

        // User kembali/back tanpa scan dan login ulang -> masih dapat QR setup (tidak terkunci minta OTP)
        $second = $this->withHeaders(['X-CSRF-TOKEN' => $token])->postJson('/login', [
            'email' => 'guest@tefa.com',
            'password' => 'password',
        ]);

        $second->assertStatus(200)
            ->assertJson([
                'requires_2fa_setup' => true,
                'secret_key' => $secret,
            ]);
        $this->assertGuest();

        // Verifikasi OTP dengan secret pending -> berhasil login dan two_factor_confirmed_at terisi
        $otp = Google2FA::getCurrentOtp($secret);
        $verify = $this->withHeaders(['X-CSRF-TOKEN' => $token])->postJson('/verify-2fa', [
            'user_id' => $user->id,
            'otp' => $otp,
        ]);

        $verify->assertStatus(200);
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->two_factor_confirmed_at);

        // Logout lalu login lagi -> sekarang minta OTP (bukan QR setup)
        $this->withHeaders(['X-CSRF-TOKEN' => csrf_token()])->post('/logout');
        $this->assertGuest();

        $third = $this->withHeaders(['X-CSRF-TOKEN' => csrf_token()])->postJson('/login', [
            'email' => 'guest@tefa.com',
            'password' => 'password',
        ]);

        $third->assertStatus(200)
            ->assertJson(['requires_2fa' => true])
            ->assertJsonMissing(['requires_2fa_setup' => true]);
    }

    public function test_authenticated_pages_send_no_cache_headers_and_block_after_logout(): void
    {
        $user = User::factory()->create(['role' => 'Operator']);

        $dashResponse = $this->actingAs($user)->get('/dashboard');
        $dashResponse->assertStatus(200);
        $cacheControl = $dashResponse->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
        $this->assertStringContainsString('must-revalidate', $cacheControl);
        $this->assertEquals('no-cache', $dashResponse->headers->get('Pragma'));

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}