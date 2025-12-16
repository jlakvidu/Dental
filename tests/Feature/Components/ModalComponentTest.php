<?php

namespace Tests\Feature;

use Tests\TestCase;

class ModalComponentTest extends TestCase
{
    /**
     * Test that the modal component renders successfully with default attributes.
     */
    public function testModalRendersSuccessfullyWithDefaultAttributes()
    {
        // Render the component with default attributes
        $view = $this->blade('<x-modal name="test-modal" show="true">
                                <p>Modal Content</p>
                              </x-modal>');

        // Assert the modal content is rendered
        $view->assertSee('Modal Content');
        $view->assertSee('fixed inset-0 overflow-y-auto', false);
        $view->assertSee('bg-gray-500 opacity-75', false);
    }

    /**
     * Test that the modal component accepts custom attributes.
     */
    public function testModalAcceptsCustomAttributes()
    {
        // Render the component with custom attributes
        $view = $this->blade('<x-modal name="custom-modal" show="false" maxWidth="lg">
                                <p>Custom Modal Content</p>
                              </x-modal>');

        // Assert the custom attributes are applied
        $view->assertSee('sm:max-w-lg', false);
        $view->assertSee('Custom Modal Content');
    }

    /**
     * Test that the modal component handles the `show` attribute correctly.
     */
    public function testModalHandlesShowAttributeCorrectly()
    {
        // Render the component with `show` set to true
        $view = $this->blade('<x-modal name="visible-modal" show="true">
                            <p>Visible Modal Content</p>
                          </x-modal>');

        // Assert the modal content is visible
        $view->assertSee('Visible Modal Content');
        $view->assertSee('x-show="show"', false);

        // Render the component with `show` set to false
        $view = $this->blade('<x-modal name="hidden-modal" show="false">
                            <p>Hidden Modal Content</p>
                          </x-modal>');

        // Assert the modal content is present (rendered), but controlled by Alpine to hide it
        $view->assertSee('Hidden Modal Content');
        $view->assertSee('x-show="show"', false);
    }
}
