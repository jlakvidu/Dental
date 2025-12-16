<?php

namespace Tests\Feature;

use Tests\TestCase;

class InputErrorComponentTest extends TestCase
{
    /**
     * Test that the input error component renders successfully with error messages.
     */
    public function testInputErrorRendersWithMessages()
    {
        // Render the component with error messages
        $view = $this->blade('<x-input-error :messages="[\'The name field is required.\', \'The email must be a valid email address.\']" />');

        // Assert the error messages are rendered
        $view->assertSee('The name field is required.');
        $view->assertSee('The email must be a valid email address.');

        // Assert the default classes are applied
        $view->assertSee('text-sm text-red-600 space-y-1', false);
    }

    /**
     * Test that the input error component does not render when no messages are provided.
     */
    public function testInputErrorDoesNotRenderWithoutMessages()
    {
        // Render the component without error messages
        $view = $this->blade('<x-input-error :messages="[]" />');

        // Assert no content is rendered
        $view->assertDontSee('text-sm text-red-600 space-y-1', false);
    }

    /**
     * Test that the input error component accepts custom attributes.
     */
    public function testInputErrorAcceptsCustomAttributes()
    {
        // Render the component with custom attributes
        $view = $this->blade('<x-input-error :messages="[\'Custom error message.\']" class="custom-class" id="error-list" />');

        // Assert the custom attributes are applied
        $view->assertSee('custom-class', false);

        $view->assertSee('id="error-list"', false);

        // Assert the error message is rendered
        $view->assertSee('Custom error message.');
    }
}
