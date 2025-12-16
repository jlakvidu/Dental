<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecondaryButtonComponentTest extends TestCase
{
    /**
     * Test that the secondary button component renders successfully with default attributes.
     */
    public function testSecondaryButtonRendersSuccessfully()
    {
        // Render the component with default attributes
        $view = $this->blade('<x-secondary-button>Cancel</x-secondary-button>');

        // Assert the button text is rendered
        $view->assertSee('Cancel');

        // Assert the default classes are applied
        $view->assertSee('bg-white', false);
        $view->assertSee('border-gray-300', false);
        $view->assertSee('hover:bg-gray-50', false);
    }

    /**
     * Test that the secondary button component accepts custom attributes.
     */
    public function testSecondaryButtonAcceptsCustomAttributes()
    {
        // Render the component with custom attributes
        $view = $this->blade('<x-secondary-button class="custom-class" id="cancel-button">Cancel</x-secondary-button>');

        // Assert the custom attributes are applied
        $view->assertSee('custom-class', false);
        $view->assertSee('id="cancel-button"', false);

        // Assert the button text is rendered
        $view->assertSee('Cancel');
    }
}
