<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApplicationLogoComponentTest extends TestCase
{
    /**
     * Test that the application logo component renders successfully.
     */
    public function testApplicationLogoRendersSuccessfully()
    {
        // Render the component
        $view = $this->blade('<x-application-logo class="h-10 w-10 text-gray-500" />');

        // Assert the SVG is rendered
        $view->assertSee('<svg', false);
        $view->assertSee('xmlns="http://www.w3.org/2000/svg"', false);
        $view->assertSee('class="h-10 w-10 text-gray-500"', false);

        // Assert the SVG path is present
        $view->assertSee('<path d="M305.8 81.125', false);
    }

    /**
     * Test that the application logo component accepts custom attributes.
     */
    public function testApplicationLogoAcceptsCustomAttributes()
    {
        // Render the component with custom attributes
        $view = $this->blade('<x-application-logo class="custom-class" id="logo" />');

        // Assert the custom attributes are applied
        $view->assertSee('class="custom-class"', false);
        $view->assertSee('id="logo"', false);
    }
}
