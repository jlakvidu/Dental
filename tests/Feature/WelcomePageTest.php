<?php

namespace Tests\Feature;

use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    /**
     * Test that the welcome page renders correctly.
     */
    public function testWelcomePageRendersSuccessfully()
    {
        $response = $this->get('/');

        $response->dump(); // Debug the response content to inspect the HTML

        $response->assertStatus(200);
        $response->assertSeeText('Professional Dental Care for Your Perfect Smile'); // Match plain text
    }

    /**
     * Test that the navigation links are present.
     */
    public function testNavigationLinksArePresent()
    {
        $response = $this->get('/');

        $response->assertSee('Home');
        $response->assertSee('Services');
        $response->assertSee('About');
        $response->assertSee('Testimonials');
        $response->assertSee('Contact');
    }

    /**
     * Test that the footer contains expected links.
     */
    public function testFooterContainsLinks()
    {
        $response = $this->get('/');

        $response->assertSee('Privacy Policy');
        $response->assertSee('Terms of Service');
        $response->assertSee('Sitemap');
    }
}
