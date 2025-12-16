<?php

namespace Tests\Feature;

use Tests\TestCase;

class DangerButtonComponentTest extends TestCase
{
    /**
     * Test that the danger button component renders successfully.
     */
    public function testDangerButtonRendersSuccessfully()
    {
        // Render the component with default attributes
        $view = $this->blade('<x-danger-button>Delete</x-danger-button>');

        // Assert the button text is rendered
        $view->assertSee('Delete');

        // Assert the default classes are applied
        $view->assertSee('bg-red-600', false);
        $view->assertSee('hover:bg-red-500', false);
        $view->assertSee('active:bg-red-700', false);
    }

    /**
     * Test that the danger button component accepts custom attributes.
     */
    public function testDangerButtonAcceptsCustomAttributes()
{
    // Render the component with custom attributes
    $view = $this->blade('<x-danger-button class="custom-class" id="delete-button">Delete</x-danger-button>');

    // Assert the custom class is present somewhere in the class attribute
    $view->assertSee('custom-class', false);

    // Assert the ID is correctly added
    $view->assertSee('id="delete-button"', false);

    // Assert the button text is rendered
    $view->assertSee('Delete');
}

}
