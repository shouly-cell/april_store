<?php

namespace Tests\Feature;

use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    public function test_language_choice_is_saved_and_used_on_later_requests(): void
    {
        $this->get('/login')->assertSee('<html lang="en">', false);

        $this->post('/language', [
            'locale' => 'km',
            'return_to' => '/login',
        ])->assertRedirect(url('/login'));

        $this->get('/login')
            ->assertOk()
            ->assertSee('<html lang="km">', false)
            ->assertSee('ចូលគណនី');

        $this->post('/language', [
            'locale' => 'en',
            'return_to' => '/login',
        ])->assertRedirect(url('/login'));

        $this->get('/login')
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('No account?');
    }

    public function test_language_switch_rejects_unsupported_locales(): void
    {
        $this->from('/login')->post('/language', [
            'locale' => 'fr',
            'return_to' => '/login',
        ])->assertSessionHasErrors('locale');
    }
}
