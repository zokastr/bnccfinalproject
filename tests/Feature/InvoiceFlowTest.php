<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceFlowTest extends TestCase
{
    use RefreshDatabase;

    private function checkoutPayload(array $overrides = []): array
    {
        return array_merge([
            'shipping_address' => 'Jl. Kebon Jeruk No. 12, Jakarta Barat',
            'postal_code' => '11530',
        ], $overrides);
    }

    public function test_catalog_shows_items_with_rp_price_and_out_of_stock_message()
    {
        $user = User::factory()->create();
        Item::factory()->create(['name' => 'Bakmi Goreng', 'price' => 25000, 'stock' => 5]);
        Item::factory()->outOfStock()->create(['name' => 'Roti Bakar']);

        $this->actingAs($user)->get(route('catalog'))
            ->assertOk()
            ->assertSee('Bakmi Goreng')
            ->assertSee('Rp. 25.000')
            ->assertSee(Item::OUT_OF_STOCK_MESSAGE);
    }

    public function test_user_can_add_item_to_invoice()
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 5]);

        $this->actingAs($user)->from(route('catalog'))->post(route('cart.add', $item))
            ->assertRedirect(route('catalog'))
            ->assertSessionHas('success')
            ->assertSessionHas('cart', [$item->id => 1]);
    }

    public function test_cannot_add_out_of_stock_item()
    {
        $user = User::factory()->create();
        $item = Item::factory()->outOfStock()->create();

        $this->actingAs($user)->from(route('catalog'))->post(route('cart.add', $item))
            ->assertRedirect(route('catalog'))
            ->assertSessionHas('error', $item->name . ': ' . Item::OUT_OF_STOCK_MESSAGE)
            ->assertSessionMissing('cart');
    }

    public function test_cannot_add_more_than_available_stock()
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 1]);

        $this->actingAs($user)->withSession(['cart' => [$item->id => 1]])
            ->from(route('catalog'))->post(route('cart.add', $item))
            ->assertSessionHas('error')
            ->assertSessionHas('cart', [$item->id => 1]);
    }

    public function test_empty_invoice_redirects_to_catalog()
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('invoices.create'))->assertRedirect(route('catalog'));
    }

    public function test_invoice_page_shows_subtotals_and_total()
    {
        $user = User::factory()->create();
        $item1 = Item::factory()->create(['name' => 'Bakmi Goreng', 'price' => 25000, 'stock' => 20]);
        $item2 = Item::factory()->create(['name' => 'Es Teh Manis', 'price' => 8000, 'stock' => 10]);

        $this->actingAs($user)
            ->withSession(['cart' => [$item1->id => 12, $item2->id => 3]])
            ->get(route('invoices.create'))
            ->assertOk()
            ->assertSee('Rp. 300.000')   // 12 x 25.000
            ->assertSee('Rp. 24.000')    // 3 x 8.000
            ->assertSee('Rp. 324.000');  // total
    }

    public function test_user_can_save_invoice()
    {
        $user = User::factory()->create();
        $item1 = Item::factory()->create(['name' => 'Bakmi Goreng', 'price' => 25000, 'stock' => 20]);
        $item2 = Item::factory()->create(['name' => 'Es Teh Manis', 'price' => 8000, 'stock' => 10]);

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$item1->id => 1, $item2->id => 1]])
            ->post(route('invoices.store'), $this->checkoutPayload([
                'quantities' => [$item1->id => 12, $item2->id => 3],
            ]));

        $invoice = Invoice::first();
        $this->assertNotNull($invoice);
        $response->assertRedirect(route('invoices.show', $invoice));
        $response->assertSessionMissing('cart');

        $this->assertSame($user->id, $invoice->user_id);
        $this->assertSame(324000, $invoice->total_price);
        $this->assertSame('11530', $invoice->postal_code);
        $this->assertMatchesRegularExpression('/^INV-\d{8}-\d{5}$/', $invoice->invoice_number);

        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_name' => 'Bakmi Goreng',
            'quantity' => 12,
            'subtotal' => 300000,
        ]);

        // stok berkurang
        $this->assertSame(8, $item1->fresh()->stock);
        $this->assertSame(7, $item2->fresh()->stock);
    }

    public function test_invoice_numbers_are_unique()
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 50]);

        foreach ([1, 2] as $i) {
            $this->actingAs($user)
                ->withSession(['cart' => [$item->id => 1]])
                ->post(route('invoices.store'), $this->checkoutPayload());
        }

        $this->assertDatabaseCount('invoices', 2);
        $this->assertSame(2, Invoice::pluck('invoice_number')->unique()->count());
    }

    /**
     * @dataProvider invalidCheckouts
     */
    public function test_invoice_validation(array $overrides, string $field)
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 5]);

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$item->id => 1]])
            ->from(route('invoices.create'))
            ->post(route('invoices.store'), $this->checkoutPayload($overrides));

        $response->assertSessionHasErrors($field);
        $this->assertDatabaseCount('invoices', 0);
    }

    public function invalidCheckouts(): array
    {
        return [
            'alamat kurang dari 10 huruf' => [['shipping_address' => 'Jl. Mawar'], 'shipping_address'],
            'alamat lebih dari 100 huruf' => [['shipping_address' => str_repeat('a', 101)], 'shipping_address'],
            'alamat kosong' => [['shipping_address' => ''], 'shipping_address'],
            'kode pos 4 digit' => [['postal_code' => '1234'], 'postal_code'],
            'kode pos 6 digit' => [['postal_code' => '123456'], 'postal_code'],
            'kode pos berisi huruf' => [['postal_code' => '12a45'], 'postal_code'],
            'kode pos kosong' => [['postal_code' => ''], 'postal_code'],
        ];
    }

    public function test_cannot_save_invoice_when_quantity_exceeds_stock()
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 2]);

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$item->id => 1]])
            ->from(route('invoices.create'))
            ->post(route('invoices.store'), $this->checkoutPayload(['quantities' => [$item->id => 5]]));

        $response->assertSessionHasErrors('stock');
        $this->assertDatabaseCount('invoices', 0);
        $this->assertSame(2, $item->fresh()->stock);
    }

    public function test_cannot_save_invoice_when_item_became_out_of_stock()
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 3]);

        // barang sudah masuk faktur, lalu stoknya habis (mis. dibeli orang lain)
        $session = ['cart' => [$item->id => 1]];
        $item->update(['stock' => 0]);

        $response = $this->actingAs($user)
            ->withSession($session)
            ->from(route('invoices.create'))
            ->post(route('invoices.store'), $this->checkoutPayload());

        $response->assertSessionHasErrors('stock');
        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_user_can_only_view_own_invoice()
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $item = Item::factory()->create(['stock' => 5]);

        $this->actingAs($owner)
            ->withSession(['cart' => [$item->id => 1]])
            ->post(route('invoices.store'), $this->checkoutPayload());
        $invoice = Invoice::first();

        $this->actingAs($owner)->get(route('invoices.show', $invoice))
            ->assertOk()
            ->assertSee($invoice->invoice_number);

        $this->actingAs($other)->get(route('invoices.show', $invoice))->assertForbidden();
        $this->actingAs($admin)->get(route('invoices.show', $invoice))->assertOk();
    }
}
