<?php

namespace Tests\Feature;

use Tests\TestCase;

class TextInputComponentTest extends TestCase
{
    /**
     * Test that the text input component renders successfully with default attributes.
     */
    public function testTextInputRendersSuccessfully()
    {
        // Render the component with default attributes
        $view = $this->blade('<x-text-input />');

        // Assert the default classes are applied
        $view->assertSee('border-gray-300', false);
        $view->assertSee('focus:border-indigo-500', false);
        $view->assertSee('focus:ring-indigo-500', false);
        $view->assertSee('rounded-md', false);
        $view->assertSee('shadow-sm', false);
    }

    /**
     * Test that the text input component accepts custom attributes.
     */
    public function testTextInputAcceptsCustomAttributes()
    {
        // Render the component with custom attributes
        $view = $this->blade('<x-text-input id="email" name="email" class="custom-class" placeholder="Enter your email" />');

        // Assert the custom attributes are applied
        $view->assertSee('id="email"', false);
        $view->assertSee('name="email"', false);
        $view->assertSee('custom-class', false);
        $view->assertSee('placeholder="Enter your email"', false);
    }

    /**
     * Test that the text input component handles the disabled state.
     */
    public function testTextInputHandlesDisabledState()
    {
        // Render the component with the disabled attribute
        $view = $this->blade('<x-text-input disabled />');

        // Assert the disabled attribute is applied
        $view->assertSee('disabled', false);
    }
}
