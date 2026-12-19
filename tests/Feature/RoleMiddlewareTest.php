<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_admin_page()
    {
        $this->get(route('admin.items.index'))->assertRedirect(route('login'));
    }

    public function test_guest_is_redirected_to_login_for_catalog()
    {
        $this->get(route('catalog'))->assertRedirect(route('login'));
    }

    public function test_regular_user_is_redirected_to_catalog_from_admin_pages()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($user)->get(route('admin.items.index'))->assertRedirect(route('catalog'));
        $this->actingAs($user)->get(route('admin.items.create'))->assertRedirect(route('catalog'));

        $this->actingAs($user)
            ->post(route('admin.items.store'), [
                'category_id' => $category->id,
                'name' => 'Bakmi Goreng',
                'price' => 25000,
                'stock' => 5,
            ])
            ->assertRedirect(route('catalog'));

        $this->assertDatabaseCount('items', 0);
    }

    public function test_admin_can_open_crud_pages()
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.items.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.items.create'))->assertOk();
    }

    public function test_authenticated_user_visiting_login_is_redirected_home()
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('login'))->assertRedirect('/');
    }
}
