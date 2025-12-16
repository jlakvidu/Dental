<?php

namespace Tests\Feature;

use Tests\TestCase;

class GuestLayoutTest extends TestCase
{
    /**
     * Test that the guest layout renders successfully.
     */
    public function testGuestLayoutRendersSuccessfully()
    {
        // Send a GET request to the login page (uses the guest layout)
        $response = $this->get(route('login'));

        // Assert the response status is 200
        $response->assertStatus(200);

    }

    /**
     * Test that the guest layout renders the slot content.
     */
    public function testGuestLayoutRendersSlotContent()
    {
        // Send a GET request to the login page
        $response = $this->get(route('login'));

        // Assert the slot content (login form) is rendered
        $response->assertSee('Email');
        $response->assertSee('Password');
    }
}
