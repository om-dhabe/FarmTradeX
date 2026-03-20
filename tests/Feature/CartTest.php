<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected $product;
    protected $inventory;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a test product with inventory
        // Note: You'll need to adjust this based on your product factory/seeder
        // This is a placeholder - adapt to your actual product creation logic
    }

    /** @test */
    public function guest_can_view_cart_page()
    {
        $response = $this->get(route('cart.index'));

        $response->assertStatus(200);
        $response->assertSee('Shopping Cart');
    }

    /** @test */
    public function guest_can_get_cart_count()
    {
        $response = $this->get(route('cart.count'));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'count' => 0
        ]);
    }

    /** @test */
    public function cart_add_validation_requires_product_id()
    {
        $response = $this->postJson(route('cart.add'), [
            'inventory_id' => 1,
            'quantity' => 1
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['product_id']);
    }

    /** @test */
    public function cart_add_validation_requires_inventory_id()
    {
        $response = $this->postJson(route('cart.add'), [
            'product_id' => 1,
            'quantity' => 1
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['inventory_id']);
    }

    /** @test */
    public function cart_add_validation_requires_positive_quantity()
    {
        $response = $this->postJson(route('cart.add'), [
            'product_id' => 1,
            'inventory_id' => 1,
            'quantity' => 0
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['quantity']);
    }

    /** @test */
    public function cleanup_command_runs_successfully()
    {
        $this->artisan('cart:cleanup-expired')
            ->expectsOutput('Starting expired carts cleanup...')
            ->assertExitCode(0);
    }

    /** @test */
    public function cart_model_can_check_if_expired()
    {
        $cart = new Cart();
        $cart->expires_at = now()->addDay();

        $this->assertFalse($cart->isExpired());

        $cart->expires_at = now()->subDay();
        $this->assertTrue($cart->isExpired());
    }

    /** @test */
    public function cart_model_can_check_if_empty()
    {
        $cart = new Cart();
        $cart->save();

        $this->assertTrue($cart->isEmpty());
    }

    /**
     * More comprehensive tests can be added once product factories are set up:
     * - test_guest_can_add_item_to_cart()
     * - test_authenticated_user_can_add_item_to_cart()
     * - test_guest_cart_merges_on_login()
     * - test_cart_validates_stock_availability()
     * - test_cart_enforces_min_order_quantity()
     * - test_cart_calculates_totals_correctly()
     * - test_cart_groups_items_by_trader()
     * - test_can_update_cart_item_quantity()
     * - test_can_remove_cart_item()
     * - test_can_clear_cart()
     */
}
