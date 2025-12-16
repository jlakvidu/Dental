<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class UpdateProfileInformationFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the update profile information form renders successfully.
     */
    public function testUpdateProfileInformationFormRendersSuccessfully()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a GET request to the profile page
        $response = $this->get(route('profile.edit'));

        // Assert the response status is 200
        $response->assertStatus(200);
    }

    /**
     * Test that a user can update their profile information with valid data.
     */
    public function testUserCanUpdateProfileInformationWithValidData()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a PATCH request to update the profile information
        $response = $this->patch(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updatedemail@example.com',
        ]);

        // Assert the user is redirected back to the profile page
        $response->assertRedirect(route('profile.edit'));

        // Assert the profile information was updated
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updatedemail@example.com',
        ]);
    }

    /**
     * Test that a user cannot update their profile information with invalid data.
     */
    public function testUserCannotUpdateProfileInformationWithInvalidData()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a PATCH request with invalid data
        $response = $this->from(route('profile.edit'))->patch(route('profile.update'), [
            'name' => '', // Invalid name
            'email' => 'not-an-email', // Invalid email
        ]);

        // Assert the user is redirected back to the profile page
        $response->assertRedirect(route('profile.edit'));

        // Assert the profile information was not updated
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);

        // Assert the error messages are present in the session
        $response->assertSessionHasErrors(['name', 'email']);
    }

    /**
     * Test that unauthenticated users cannot access the update profile information form.
     */
    public function testUnauthenticatedUsersCannotAccessUpdateProfileInformationForm()
    {
        // Send a GET request to the profile page without authentication
        $response = $this->get(route('profile.edit'));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }
}
