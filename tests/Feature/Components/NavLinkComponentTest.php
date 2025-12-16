<?php

namespace Tests\Feature;

use Tests\TestCase;

class NavLinkComponentTest extends TestCase
{
    /**
     * Test that the nav-link component renders successfully with the active state.
     */
    public function testNavLinkRendersWithActiveState()
    {
        // Render the component with the active state
        $view = $this->blade('<x-nav-link :active="true">Dashboard</x-nav-link>');

        // Assert the link text is rendered
        $view->assertSee('Dashboard');

        // Check that all expected classes are present somewhere in the HTML
        $view->assertSee('border-b-2', false);
        $view->assertSee('border-indigo-400', false);
        $view->assertSee('text-gray-900', false);
    }

    /**
     * Test that the nav-link component renders successfully without the active state.
     */
    public function testNavLinkRendersWithoutActiveState()
    {
        // Render the component without the active state
        $view = $this->blade('<x-nav-link :active="false">Profile</x-nav-link>');

        // Assert the link text is rendered
        $view->assertSee('Profile');

        $view->assertSee('border-b-2', false);
        $view->assertSee('border-transparent', false);
        $view->assertSee('text-gray-500', false);
        $view->assertSee('hover:text-gray-700', false);
        $view->assertSee('hover:border-gray-300', false);
    }

    /**
     * Test that the nav-link component accepts custom attributes.
     */
    public function testNavLinkAcceptsCustomAttributes()
    {
        // Render the component with custom attributes
        $view = $this->blade('<x-nav-link href="/settings" class="custom-class">Settings</x-nav-link>');

        // Assert the custom attributes are applied
        $view->assertSee('href="/settings"', false);
        $view->assertSee('custom-class', false);

        // Assert the link text is rendered
        $view->assertSee('Settings');
    }
}
