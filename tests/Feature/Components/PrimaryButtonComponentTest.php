<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrimaryButtonComponentTest extends TestCase
{
    /**
     * Test that the primary button component renders successfully with default attributes.
     */
    public function testPrimaryButtonRendersSuccessfully()
    {
        // Render the component with default attributes
        $view = $this->blade('<x-primary-button>Submit</x-primary-button>');

        // Assert the button text is rendered
        $view->assertSee('Submit');

        // Assert the default classes are applied
        $view->assertSee('bg-gray-800', false);
        $view->assertSee('hover:bg-gray-700', false);
        $view->assertSee('focus:ring-indigo-500', false);
    }

    /**
     * Test that the primary button component accepts custom attributes.
     */
    public function testPrimaryButtonAcceptsCustomAttributes()
    {
        // Render the component with custom attributes
        $view = $this->blade('<x-primary-button class="custom-class" id="submit-button">Submit</x-primary-button>');

        // Assert the custom attributes are applied
        $view->assertSee('custom-class', false);
        $view->assertSee('id="submit-button"', false);

        // Assert the button text is rendered
        $view->assertSee('Submit');
    }
}
