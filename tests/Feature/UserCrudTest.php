<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_users_index_and_api_hides_password(): void
    {
        User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $this->get('/users')->assertStatus(200)->assertSee('User');

        $response = $this->getJson(route('users.api'))->assertStatus(200);
        $this->assertStringNotContainsString('"password"', $response->getContent());
    }

    public function test_can_create_user_and_password_is_hashed_once(): void
    {
        $this->post(route('users.store'), [
            'name' => 'Kasir Baru',
            'email' => 'kasirbaru@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('users.index'));

        $user = User::where('email', 'kasirbaru@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_store_validation_fails_for_short_or_unconfirmed_password(): void
    {
        $this->post(route('users.store'), [
            'name' => 'Invalid',
            'email' => 'invalid@example.com',
            'password' => '123',
            'password_confirmation' => '456',
        ])->assertSessionHasErrors('password');
    }

    public function test_update_keeps_old_password_when_blank(): void
    {
        $user = User::create([
            'name' => 'User Satu',
            'email' => 'satu@example.com',
            'password' => 'passwordlama',
        ]);
        $oldHash = $user->password;

        $this->get(route('users.edit', $user->id))
            ->assertStatus(200)
            ->assertSee('User Satu');

        $this->put(route('users.update', $user->id), [
            'name' => 'User Satu Diubah',
            'email' => 'satu@example.com', // email sendiri harus tetap lolos unique
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('users.index'));

        $user->refresh();
        $this->assertEquals('User Satu Diubah', $user->name);
        $this->assertEquals($oldHash, $user->password);
    }

    public function test_can_delete_user_when_more_than_one_exists(): void
    {
        $u1 = User::create(['name' => 'U1', 'email' => 'u1@example.com', 'password' => 'password123']);
        $u2 = User::create(['name' => 'U2', 'email' => 'u2@example.com', 'password' => 'password123']);

        $this->deleteJson(route('users.destroy', $u2->id))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('users', ['id' => $u2->id]);
        $this->assertDatabaseHas('users', ['id' => $u1->id]);
    }

    public function test_cannot_delete_last_remaining_user(): void
    {
        $u1 = User::create(['name' => 'Satu-satunya', 'email' => 'only@example.com', 'password' => 'password123']);

        $this->deleteJson(route('users.destroy', $u1->id))
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertDatabaseHas('users', ['id' => $u1->id]);
    }
}
