<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LupaSandiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sandi_bisa_diganti_lewat_tautan_sekali_pakai(): void
    {
        Notification::fake();
        $user = User::create(['name' => 'Ani', 'email' => 'ani@uji.test', 'password' => 'sandi-lama', 'role' => 'customer']);

        $this->post(route('auth.lupa-sandi.kirim'), ['email' => 'ani@uji.test'])->assertSessionHas('success');
        $tautan = null;
        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use ($user, &$tautan, &$token) {
            $tautan = $n->toMail($user)->actionUrl;
            $token = $n->token;

            return true;
        });
        $this->get($tautan)->assertOk()->assertSee('ani@uji.test');

        $isi = ['token' => $token, 'email' => 'ani@uji.test', 'password' => 'sandi-baru-1', 'password_confirmation' => 'sandi-baru-1'];
        $this->post(route('auth.sandi-baru.simpan'), ['token' => 'salah'] + $isi)->assertSessionHasErrors('email');
        $this->post(route('auth.sandi-baru.simpan'), $isi)->assertRedirect(route('auth.select-role'));
        $this->post(route('auth.sandi-baru.simpan'), $isi)->assertSessionHasErrors('email');
        $this->post(route('auth.customer.login.submit'), ['email' => 'ani@uji.test', 'password' => 'sandi-baru-1']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_email_tak_terdaftar_mendapat_jawaban_yang_sama(): void
    {
        Notification::fake();
        $this->post(route('auth.lupa-sandi.kirim'), ['email' => 'tidak@ada.test'])->assertSessionHas('success')->assertSessionHasNoErrors();
        Notification::assertNothingSent();
    }
}
