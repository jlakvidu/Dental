<?php

namespace Tests\Feature;

use Tests\TestCase;

class InputLabelComponentTest extends TestCase
{
    /**
     * Test that the input label component renders successfully with a value.
     */
    public function testInputLabelRendersWithValue()
    {
        // Render the component with a value
        $view = $this->blade('<x-input-label value="Full Name" />');

        // Assert the label text is rendered
        $view->assertSee('Full Name');

        // Assert the default classes are applied
        $view->assertSee('block font-medium text-sm text-gray-700', false);
    }

    /**
     * Test that the input label component renders successfully with a slot.
     */
    public function testInputLabelRendersWithSlot()
    {
        // Render the component with a slot
        $view = $this->blade('<x-input-label>Full Name</x-input-label>');

        // Assert the label text is rendered
        $view->assertSee('Full Name');

        // Assert the default classes are applied
        $view->assertSee('block font-medium text-sm text-gray-700', false);
    }

    /**
     * Test that the input label component accepts custom attributes.
     */
    public function testInputLabelAcceptsCustomAttributes()
    {
        // Render the component with custom attributes
        $view = $this->blade('<x-input-label value="Email Address" class="custom-class" id="email-label" />');

        // Assert the custom attributes are applied
        $view->assertSee('custom-class', false);

        $view->assertSee('id="email-label"', false);

        // Assert the label text is rendered
        $view->assertSee('Email Address');
    }
}
