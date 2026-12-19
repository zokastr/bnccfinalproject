<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category_id' => Category::factory()->create()->id,
            'name' => 'Bakmi Goreng',
            'price' => 25000,
            'stock' => 10,
        ], $overrides);
    }

    public function test_admin_can_create_item_with_photo()
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())->post(route('admin.items.store'), $this->payload([
            'photo' => UploadedFile::fake()->image('bakmi.jpg', 400, 300),
        ]));

        $response->assertRedirect(route('admin.items.index'));

        $item = Item::first();
        $this->assertNotNull($item);
        $this->assertSame('Bakmi Goreng', $item->name);
        $this->assertSame(25000, $item->price);
        $this->assertSame(10, $item->stock);
        Storage::disk('public')->assertExists($item->photo);
    }

    public function test_admin_can_create_item_without_photo()
    {
        $this->actingAs($this->admin())
            ->post(route('admin.items.store'), $this->payload())
            ->assertRedirect(route('admin.items.index'));

        $this->assertDatabaseHas('items', ['name' => 'Bakmi Goreng', 'photo' => null]);
    }

    /**
     * @dataProvider invalidItems
     */
    public function test_item_validation(array $overrides, string $field)
    {
        $response = $this->actingAs($this->admin())
            ->from(route('admin.items.create'))
            ->post(route('admin.items.store'), $this->payload($overrides));

        $response->assertSessionHasErrors($field);
        $this->assertDatabaseCount('items', 0);
    }

    public function invalidItems(): array
    {
        return [
            'nama kurang dari 5 huruf' => [['name' => 'Mie'], 'name'],
            'nama lebih dari 80 huruf' => [['name' => str_repeat('a', 81)], 'name'],
            'nama kosong' => [['name' => ''], 'name'],
            'harga bukan angka' => [['price' => 'dua puluh ribu'], 'price'],
            'harga kosong' => [['price' => ''], 'price'],
            'jumlah bukan angka' => [['stock' => 'sepuluh'], 'stock'],
            'jumlah kosong' => [['stock' => ''], 'stock'],
            'kategori tidak ada' => [['category_id' => 9999], 'category_id'],
        ];
    }

    public function test_photo_must_be_an_image()
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())
            ->from(route('admin.items.create'))
            ->post(route('admin.items.store'), $this->payload([
                'photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ]));

        $response->assertSessionHasErrors('photo');
    }

    public function test_admin_can_update_item_and_replace_photo()
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload([
            'photo' => UploadedFile::fake()->image('lama.jpg'),
        ]));
        $item = Item::first();
        $oldPhoto = $item->photo;

        $response = $this->actingAs($admin)->put(route('admin.items.update', $item), [
            'category_id' => $item->category_id,
            'name' => 'Bakmi Rebus Spesial',
            'price' => 30000,
            'stock' => 3,
            'photo' => UploadedFile::fake()->image('baru.jpg'),
        ]);

        $response->assertRedirect(route('admin.items.index'));

        $item->refresh();
        $this->assertSame('Bakmi Rebus Spesial', $item->name);
        $this->assertSame(30000, $item->price);
        $this->assertSame(3, $item->stock);
        $this->assertNotSame($oldPhoto, $item->photo);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($item->photo);
    }

    public function test_admin_can_delete_item_and_its_photo()
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload([
            'photo' => UploadedFile::fake()->image('hapus.jpg'),
        ]));
        $item = Item::first();
        $photo = $item->photo;

        $this->actingAs($admin)->delete(route('admin.items.destroy', $item))
            ->assertRedirect(route('admin.items.index'));

        $this->assertDatabaseCount('items', 0);
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_category_has_many_items_relationship()
    {
        $category = Category::factory()->create();
        Item::factory()->count(3)->create(['category_id' => $category->id]);

        $this->assertCount(3, $category->items);
        $this->assertTrue($category->items->first()->category->is($category));
    }

    public function test_price_is_displayed_with_rp_prefix()
    {
        $item = Item::factory()->create(['price' => 25000]);

        $this->assertSame('Rp. 25.000', $item->formatted_price);
    }
}
