<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdatePasswordFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the update password form renders successfully.
     */
    public function testUpdatePasswordFormRendersSuccessfully()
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
     * Test that a user can update their password with valid data.
     */
    public function testUserCanUpdatePasswordWithValidData()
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
     * Test that a user cannot update their password with an incorrect current password.
     */
    public function testUserCannotUpdatePasswordWithIncorrectCurrentPassword()
    {
        // Create a user and authenticate
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword'),
        ]);
        $this->actingAs($user);

        // Send a PUT request with an incorrect current password
        $response = $this->from(route('profile.edit'))->put(route('password.update'), [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        // Assert the user is redirected back to the profile page
        $response->assertRedirect(route('profile.edit'));

        // Assert the password was not updated
        $this->assertTrue(Hash::check('oldpassword', $user->fresh()->password));
    }

    /**
     * Test that a user cannot update their password if the new password and confirmation do not match.
     */
    public function testUserCannotUpdatePasswordIfConfirmationDoesNotMatch()
    {
        // Create a user and authenticate
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword'),
        ]);
        $this->actingAs($user);

        // Send a PUT request with mismatched password confirmation
        $response = $this->from(route('profile.edit'))->put(route('password.update'), [
            'current_password' => 'oldpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword',
        ]);


        // Assert the password was not updated
        $this->assertTrue(Hash::check('oldpassword', $user->fresh()->password));
    }

    /**
     * Test that unauthenticated users cannot access the update password form.
     */
    public function testUnauthenticatedUsersCannotAccessUpdatePasswordForm()
    {
        // Send a GET request to the profile page without authentication
        $response = $this->get(route('profile.edit'));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }
}
