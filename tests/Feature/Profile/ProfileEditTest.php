<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileEditTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the profile edit page renders successfully.
     */
    public function testProfileEditPageRendersSuccessfully()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a GET request to the profile edit page
        $response = $this->get(route('profile.edit'));

        // Assert the response status is 200
        $response->assertStatus(200);
    }

    /**
     * Test that a user can update their profile information.
     */
    public function testUserCanUpdateProfileInformation()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a PATCH request to update the profile information
        $response = $this->patch(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updatedemail@example.com',
        ]);

        // Assert the profile information was updated
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updatedemail@example.com',
        ]);
    }

    /**
     * Test that a user can update their password.
     */
    public function testUserCanUpdatePassword()
    {
        // Create a user and authenticate
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword'),
        ]);
        $this->actingAs($user);

        // Send a PUT request to update the password
        $response = $this->put(route('password.update'), [
            'current_password' => 'oldpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        // Assert the password was updated
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }

    /**
     * Test that a user can delete their account.
     */
    public function testUserCanDeleteAccount()
    {
        // Create a user and authenticate
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);
        $this->actingAs($user);

        // Send a DELETE request to delete the account
        $response = $this->delete(route('profile.destroy'), [
            'password' => 'password123',
        ]);

        // Assert the user is redirected to the home page
        $response->assertRedirect('/');

        // Assert the user is deleted from the database
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /**
     * Test that unauthenticated users cannot access the profile edit page.
     */
    public function testUnauthenticatedUsersCannotAccessProfileEditPage()
    {
        // Send a GET request to the profile edit page without authentication
        $response = $this->get(route('profile.edit'));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }
}
