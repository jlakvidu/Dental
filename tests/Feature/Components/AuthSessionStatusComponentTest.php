<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthSessionStatusComponentTest extends TestCase
{
    /**
     * Test that the auth session status component renders successfully with a status message.
     */
    public function testAuthSessionStatusRendersWithStatusMessage()
    {
        // Render the component with a status message
        $view = $this->blade('<x-auth-session-status status="Session updated successfully." />');

        // Assert the status message is rendered
        $view->assertSee('Session updated successfully.');
        $view->assertSee('text-green-600', false); // Ensure the green text class is applied
    }

    /**
     * Test that the auth session status component does not render when no status is provided.
     */
    public function testAuthSessionStatusDoesNotRenderWithoutStatusMessage()
    {
        // Render the component without a status message
        $view = $this->blade('<x-auth-session-status />');

        // Assert the component does not render any content
        $view->assertDontSee('text-green-600', false);
    }
}
