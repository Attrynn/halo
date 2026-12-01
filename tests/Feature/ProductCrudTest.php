<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_index_shows_empty_state(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Belum ada data produk');
    }

    public function test_product_can_be_created(): void
    {
        $response = $this->post(route('products.store'), [
            'kode_produk' => 'PRD-001',
            'nama_produk' => 'Kopi Arabika',
            'kategori' => 'Minuman',
            'harga' => 25000,
            'stok' => 12,
            'deskripsi' => 'Kopi arabika 250 gram.',
        ]);

        $response->assertRedirect(route('products.index'))
            ->assertSessionHas('success', 'Produk berhasil ditambahkan.');

        $this->assertDatabaseHas('products', [
            'kode_produk' => 'PRD-001',
            'nama_produk' => 'Kopi Arabika',
            'kategori' => 'Minuman',
            'harga' => 25000,
            'stok' => 12,
        ]);
    }

    public function test_product_index_shows_rupiah_price_and_latest_first(): void
    {
        Product::create([
            'kode_produk' => 'PRD-001',
            'nama_produk' => 'Produk Lama',
            'kategori' => 'Makanan',
            'harga' => 15000,
            'stok' => 3,
            'deskripsi' => null,
        ]);

        Product::create([
            'kode_produk' => 'PRD-002',
            'nama_produk' => 'Produk Baru',
            'kategori' => 'Elektronik',
            'harga' => 275000,
            'stok' => 1,
            'deskripsi' => null,
        ]);

        $response = $this->get(route('products.index'));

        $response->assertOk()
            ->assertSee('Rp 15.000')
            ->assertSee('Rp 275.000');

        $content = $response->getContent();

        $this->assertLessThan(
            strpos($content, 'Produk Lama'),
            strpos($content, 'Produk Baru')
        );
    }

    public function test_product_edit_form_is_prefilled(): void
    {
        $product = Product::create([
            'kode_produk' => 'PRD-003',
            'nama_produk' => 'Pulpen',
            'kategori' => 'Alat Tulis',
            'harga' => 3500,
            'stok' => 40,
            'deskripsi' => 'Pulpen tinta hitam.',
        ]);

        $this->get(route('products.edit', $product))
            ->assertOk()
            ->assertSee('PRD-003')
            ->assertSee('Pulpen')
            ->assertSee('Alat Tulis')
            ->assertSee('Pulpen tinta hitam.');
    }

    public function test_product_can_be_updated(): void
    {
        $product = Product::create([
            'kode_produk' => 'PRD-004',
            'nama_produk' => 'Mouse',
            'kategori' => 'Elektronik',
            'harga' => 85000,
            'stok' => 5,
            'deskripsi' => 'Mouse kabel.',
        ]);

        $response = $this->put(route('products.update', $product), [
            'kode_produk' => 'PRD-004',
            'nama_produk' => 'Mouse Wireless',
            'kategori' => 'Elektronik',
            'harga' => 120000,
            'stok' => 8,
            'deskripsi' => 'Mouse wireless.',
        ]);

        $response->assertRedirect(route('products.index'))
            ->assertSessionHas('success', 'Produk berhasil diperbarui.');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'nama_produk' => 'Mouse Wireless',
            'harga' => 120000,
            'stok' => 8,
        ]);
    }

    public function test_product_can_be_deleted(): void
    {
        $product = Product::create([
            'kode_produk' => 'PRD-005',
            'nama_produk' => 'Produk Hapus',
            'kategori' => 'Lainnya',
            'harga' => 1000,
            'stok' => 0,
            'deskripsi' => null,
        ]);

        $response = $this->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'))
            ->assertSessionHas('success', 'Produk berhasil dihapus.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
