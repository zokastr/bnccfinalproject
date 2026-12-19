<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => 'rahasia12',
            'phone' => '081234567890',
        ], $overrides);
    }

    public function test_user_can_register_with_valid_data()
    {
        $response = $this->post(route('register.store'), $this->payload());

        $response->assertRedirect(route('catalog'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@gmail.com',
            'role' => 'user',
            'phone' => '081234567890',
        ]);
    }

    /**
     * @dataProvider invalidRegistrations
     */
    public function test_register_rejects_invalid_data(array $overrides, string $field)
    {
        $response = $this->from(route('register'))->post(route('register.store'), $this->payload($overrides));

        $response->assertSessionHasErrors($field);
        $this->assertDatabaseCount('users', 0);
    }

    public function invalidRegistrations(): array
    {
        return [
            'nama terlalu pendek' => [['name' => 'Bu'], 'name'],
            'nama terlalu panjang' => [['name' => str_repeat('a', 41)], 'name'],
            'email bukan gmail' => [['email' => 'budi@yahoo.com'], 'email'],
            'email tidak valid' => [['email' => 'budi'], 'email'],
            'password terlalu pendek' => [['password' => 'abc12'], 'password'],
            'password terlalu panjang' => [['password' => 'abcdefghijklm'], 'password'],
            'hp tidak diawali 08' => [['phone' => '0712345678'], 'phone'],
            'hp berisi huruf' => [['phone' => '08abcdefghij'], 'phone'],
            'nama kosong' => [['name' => ''], 'name'],
        ];
    }

    public function test_register_rejects_duplicate_email()
    {
        User::factory()->create(['email' => 'budi@gmail.com']);

        $response = $this->from(route('register'))->post(route('register.store'), $this->payload());

        $response->assertSessionHasErrors('email');
    }

    public function test_register_cannot_create_admin_role()
    {
        $this->post(route('register.store'), $this->payload(['role' => 'admin', 'admin_id' => 'HACK-1']));

        $this->assertDatabaseHas('users', ['email' => 'budi@gmail.com', 'role' => 'user', 'admin_id' => null]);
    }

    public function test_user_login_redirects_to_catalog()
    {
        User::factory()->create(['email' => 'user@gmail.com']);

        $response = $this->post(route('login.store'), ['email' => 'user@gmail.com', 'password' => 'password123']);

        $response->assertRedirect(route('catalog'));
        $this->assertAuthenticated();
    }

    public function test_admin_login_redirects_to_item_management()
    {
        User::factory()->admin()->create(['email' => 'admin@gmail.com']);

        $response = $this->post(route('login.store'), ['email' => 'admin@gmail.com', 'password' => 'password123']);

        $response->assertRedirect(route('admin.items.index'));
    }

    public function test_login_fails_with_wrong_password()
    {
        User::factory()->create(['email' => 'user@gmail.com']);

        $response = $this->from(route('login'))->post(route('login.store'), ['email' => 'user@gmail.com', 'password' => 'salahsalah']);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_signs_user_out()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
