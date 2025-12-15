<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_index_page_redirects_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/home');
    }

    public function test_products_are_listed_on_admin_page(): void
    {
        $user = \App\Models\User::factory()->create();
        Product::factory()->count(2)->create();

        $response = $this->actingAs($user)->get('/admin/products');

        $response->assertStatus(200);
    }
}
