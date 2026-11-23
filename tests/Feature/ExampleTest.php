<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Test root route redirects to login for guests.
     */
    public function test_root_redirects_unauthenticated_user_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('housekeepers.index'));

        $followed = $this->followingRedirects()->get('/');
        $followed->assertSee('Masuk ke Sistem');
    }

    /**
     * Test login page returns a successful response.
     */
    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke Sistem');
    }
}
