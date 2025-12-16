<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Patient;

class UserProfilePageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the profile page renders successfully.
     */
    public function testProfilePageRendersSuccessfully()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create a patient associated with the user
        $patient = Patient::factory()->create(['user_id' => $user->id]);

        // Send a GET request to the profile page
        $response = $this->get(route('user.profile'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the page contains the profile form
        $response->assertSee('My Profile');
        $response->assertSee('Full Name');
        $response->assertSee('NIC Number');
        $response->assertSee('Mobile Number');
        $response->assertSee('Update Profile');
    }

    /**
     * Test that validation errors are displayed for invalid form submissions.
     */
    public function testValidationErrorsAreDisplayedForInvalidFormSubmissions()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a POST request with invalid data
        $response = $this->post(route('user.update.profile'), [
            'name' => '', // Missing name
            'mobile_number' => '', // Missing mobile number
            'terms_agreed' => false, // Terms not agreed
        ]);

        // Assert the response redirects back with errors
        $response->assertSessionHasErrors(['name', 'mobile_number', 'terms_agreed']);
    }

    /**
     * Test that unauthenticated users cannot access the profile page.
     */
    public function testUnauthenticatedUsersCannotAccessProfilePage()
    {
        // Send a GET request to the profile page without authentication
        $response = $this->get(route('user.profile'));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that unauthenticated users cannot submit the profile update form.
     */
    public function testUnauthenticatedUsersCannotSubmitProfileUpdateForm()
    {
        // Send a POST request to update the profile without authentication
        $response = $this->post(route('user.update.profile'), [
            'name' => 'Updated Name',
            'mobile_number' => '0712345678',
        ]);

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));

        // Assert the user's profile is not updated in the database
        $this->assertDatabaseMissing('users', [
            'name' => 'Updated Name',
            'mobile_number' => '0712345678',
        ]);
    }
}
