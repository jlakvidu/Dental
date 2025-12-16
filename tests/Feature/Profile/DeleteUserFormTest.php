<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DeleteUserFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a user can delete their account with the correct password.
     */
    public function testUserCanDeleteAccountWithCorrectPassword()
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
     * Test that a user cannot delete their account with an incorrect password.
     */
    public function testUserCannotDeleteAccountWithIncorrectPassword()
    {
        // Create a user and authenticate
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);
        $this->actingAs($user);

        // Send a DELETE request with an incorrect password
        $response = $this->from(route('profile.edit'))->delete(route('profile.destroy'), [
            'password' => 'wrongpassword',
        ]);

        // Assert the user is redirected back to the profile page
        $response->assertRedirect(route('profile.edit'));

        // Assert the user still exists in the database
        $this->assertDatabaseHas('users', ['id' => $user->id]);

    }

    /**
     * Test that unauthenticated users cannot access the delete account form.
     */
    public function testUnauthenticatedUsersCannotAccessDeleteAccountForm()
    {
        // Send a GET request to the profile page without authentication
        $response = $this->get(route('profile.edit'));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }
}
