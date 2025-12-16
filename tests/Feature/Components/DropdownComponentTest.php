<?php

namespace Tests\Feature;

use Tests\TestCase;

class DropdownComponentTest extends TestCase
{
    /**
     * Test that the dropdown component renders successfully with default attributes.
     */
    public function testDropdownRendersSuccessfullyWithDefaultAttributes()
    {
        // Render the component with default attributes
        $view = $this->blade('<x-dropdown>
                                <x-slot name="trigger">
                                    <button>Menu</button>
                                </x-slot>
                                <x-slot name="content">
                                    <a href="/profile">Profile</a>
                                    <a href="/settings">Settings</a>
                                </x-slot>
                              </x-dropdown>');

        // Assert the trigger is rendered
        $view->assertSee('<button>Menu</button>', false);

        // Assert the content is rendered
        $view->assertSee('<a href="/profile">Profile</a>', false);
        $view->assertSee('<a href="/settings">Settings</a>', false);

        // Assert the default alignment and width classes are applied
        $view->assertSee('ltr:origin-top-right rtl:origin-top-left end-0', false);
        $view->assertSee('w-48', false);
    }

    /**
     * Test that the dropdown component accepts custom alignment and width.
     */
    public function testDropdownAcceptsCustomAlignmentAndWidth()
    {
        // Render the component with custom alignment and width
        $view = $this->blade('<x-dropdown align="left" width="64">
                                <x-slot name="trigger">
                                    <button>Menu</button>
                                </x-slot>
                                <x-slot name="content">
                                    <a href="/profile">Profile</a>
                                </x-slot>
                              </x-dropdown>');

        // Assert the custom alignment and width classes are applied
        $view->assertSee('ltr:origin-top-left rtl:origin-top-right start-0', false);
        $view->assertSee('w-64', false);
    }

    /**
     * Test that the dropdown component accepts custom content classes.
     */
    public function testDropdownAcceptsCustomContentClasses()
    {
        // Render the component with custom content classes
        $view = $this->blade('<x-dropdown contentClasses="bg-gray-200">
                                <x-slot name="trigger">
                                    <button>Menu</button>
                                </x-slot>
                                <x-slot name="content">
                                    <a href="/profile">Profile</a>
                                </x-slot>
                              </x-dropdown>');

        // Assert the custom content classes are applied
        $view->assertSee('bg-gray-200', false);
    }
}
