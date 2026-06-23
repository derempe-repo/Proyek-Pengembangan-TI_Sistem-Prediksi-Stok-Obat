<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_guest_is_redirected_to_login_when_opening_dashboard()
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_login_page_is_available_to_guest()
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Masuk sebagai admin');
    }
}
