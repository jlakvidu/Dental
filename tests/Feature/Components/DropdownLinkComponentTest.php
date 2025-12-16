<?php

namespace Tests\Feature;

use Tests\TestCase;

class DropdownLinkComponentTest extends TestCase
{
    /**
     * Test that the dropdown link component renders successfully.
     */
    public function testDropdownLinkRendersSuccessfully()
    {
        // Render the component with default attributes
        $view = $this->blade('<x-dropdown-link href="/profile">Profile</x-dropdown-link>');

        // Assert the link text is rendered
        $view->assertSee('Profile');

        // Assert the default classes are applied
        $view->assertSee('text-gray-700', false);
        $view->assertSee('hover:bg-gray-100', false);
        $view->assertSee('focus:bg-gray-100', false);
    }

    /**
     * Test that the dropdown link component accepts custom attributes.
     */
    public function testDropdownLinkAcceptsCustomAttributes()
{
    // Render the component with custom attributes
    $view = $this->blade('<x-dropdown-link href="/settings" class="custom-class" id="settings-link">Settings</x-dropdown-link>');

    // Assert the custom class is present
    $view->assertSee('custom-class', false);

    // Assert the ID is present
    $view->assertSee('id="settings-link"', false);

    // Assert the link text is rendered
    $view->assertSee('Settings');
}

}
