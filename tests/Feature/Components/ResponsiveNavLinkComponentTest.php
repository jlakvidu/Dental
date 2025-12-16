<?php

namespace Tests\Feature;

use Tests\TestCase;

class ResponsiveNavLinkComponentTest extends TestCase
{
    /**
     * Test that the responsive nav link component renders successfully with the active state.
     */
    public function testResponsiveNavLinkRendersWithActiveState()
    {
        // Render the component with the active state
        $view = $this->blade('<x-responsive-nav-link :active="true">Dashboard</x-responsive-nav-link>');

        // Assert the link text is rendered
        $view->assertSee('Dashboard');

        // Assert the active classes are applied
        $view->assertSee('border-indigo-400', false);
        $view->assertSee('text-indigo-700', false);
        $view->assertSee('bg-indigo-50', false);
    }

    /**
     * Test that the responsive nav link component renders successfully without the active state.
     */
    public function testResponsiveNavLinkRendersWithoutActiveState()
    {
        // Render the component without the active state
        $view = $this->blade('<x-responsive-nav-link :active="false">Profile</x-responsive-nav-link>');

        // Assert the link text is rendered
        $view->assertSee('Profile');

        // Assert the inactive classes are applied
        $view->assertSee('border-transparent', false);
        $view->assertSee('text-gray-600', false);
        $view->assertSee('hover:text-gray-800', false);
        $view->assertSee('hover:bg-gray-50', false);
    }

    /**
     * Test that the responsive nav link component accepts custom attributes.
     */
    public function testResponsiveNavLinkAcceptsCustomAttributes()
    {
        // Render the component with custom attributes
        $view = $this->blade('<x-responsive-nav-link href="/settings" class="custom-class">Settings</x-responsive-nav-link>');

        // Assert the custom attributes are applied
        $view->assertSee('custom-class', false);
        $view->assertSee('href="/settings"', false);

        // Assert the link text is rendered
        $view->assertSee('Settings');
    }
}
