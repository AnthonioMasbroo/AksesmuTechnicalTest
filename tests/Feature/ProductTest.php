<?php

use App\Models\Product;
use Database\Seeders\ProductSeeder;

test('product model uses singular product table', function () {
    expect((new Product)->getTable())->toBe('product');
});

test('products index page displays products in a table', function () {
    $product = Product::factory()->create([
        'name' => 'Beras Pandan Wangi 5kg',
        'price' => 75000.50,
        'stock' => 25,
    ]);

    $response = $this->get(route('products.index'));

    $response->assertOk()
        ->assertSeeText('Daftar Produk')
        ->assertSeeText($product->name)
        ->assertSeeText('Rp 75.000,50')
        ->assertSeeText('Tersedia (25)');
});

test('products index page supports searching by name or description', function () {
    Product::factory()->create(['name' => 'Kopi Robusta Lampung']);
    Product::factory()->create(['name' => 'Teh Melati Wangi']);

    $response = $this->get(route('products.index', ['search' => 'Kopi']));

    $response->assertOk()
        ->assertSeeText('Kopi Robusta Lampung')
        ->assertDontSeeText('Teh Melati Wangi');
});

test('create product page renders the form', function () {
    $response = $this->get(route('products.create'));

    $response->assertOk()
        ->assertSeeText('Tambah Produk Baru')
        ->assertSee('name="name"', false)
        ->assertSee('name="description"', false)
        ->assertSee('name="price"', false)
        ->assertSee('name="stock"', false);
});

test('a product can be stored with valid data', function () {
    $response = $this->post(route('products.store'), [
        'name' => 'Minyak Goreng 2L',
        'description' => 'Minyak goreng kemasan pouch 2 liter.',
        'price' => '36500.50',
        'stock' => 40,
    ]);

    $response->assertRedirect(route('products.index'))
        ->assertSessionHas('success', 'Produk berhasil ditambahkan.');

    $this->assertDatabaseHas('product', [
        'name' => 'Minyak Goreng 2L',
        'description' => 'Minyak goreng kemasan pouch 2 liter.',
        'price' => 36500.50,
        'stock' => 40,
    ]);
});

test('a product can be stored without optional description and defaults stock to zero', function () {
    $response = $this->post(route('products.store'), [
        'name' => 'Gula Pasir 1kg',
        'price' => '17500',
    ]);

    $response->assertRedirect(route('products.index'));

    $this->assertDatabaseHas('product', [
        'name' => 'Gula Pasir 1kg',
        'description' => null,
        'price' => 17500.00,
        'stock' => 0,
    ]);
});

test('storing a product with empty payload requires name and price', function () {
    $response = $this->post(route('products.store'), []);

    $response->assertSessionHasErrors([
        'name' => 'Nama produk wajib diisi.',
        'price' => 'Harga produk wajib diisi.',
    ]);
});

test('storing a product rejects name longer than 100 characters', function () {
    $response = $this->post(route('products.store'), [
        'name' => str_repeat('a', 101),
        'price' => 10000,
        'stock' => 5,
    ]);

    $response->assertSessionHasErrors([
        'name' => 'Nama produk maksimal 100 karakter.',
    ]);
});

test('storing a product rejects invalid prices', function (mixed $invalidPrice, string $expectedMessage) {
    $response = $this->post(route('products.store'), [
        'name' => 'Produk Uji',
        'price' => $invalidPrice,
        'stock' => 10,
    ]);

    $response->assertSessionHasErrors([
        'price' => $expectedMessage,
    ]);
})->with([
    'non-numeric' => ['bukan-angka', 'Harga produk harus berupa angka.'],
    'negative' => ['-100', 'Harga produk tidak boleh kurang dari 0.'],
    'more than 2 decimals' => ['1000.123', 'Harga produk maksimal memiliki 2 angka di belakang koma.'],
    'exceeds decimal(10,2)' => ['100000000.00', 'Harga produk maksimal 99.999.999,99.'],
]);

test('storing a product rejects invalid stock values', function (mixed $invalidStock, string $expectedMessage) {
    $response = $this->post(route('products.store'), [
        'name' => 'Produk Uji',
        'price' => 15000,
        'stock' => $invalidStock,
    ]);

    $response->assertSessionHasErrors([
        'stock' => $expectedMessage,
    ]);
})->with([
    'negative integer' => [-1, 'Stok produk tidak boleh kurang dari 0.'],
    'decimal number' => ['10.5', 'Stok produk harus berupa bilangan bulat.'],
    'non-numeric' => ['banyak', 'Stok produk harus berupa bilangan bulat.'],
]);

test('show product page displays product details', function () {
    $product = Product::factory()->create([
        'name' => 'Kopi Arabika 200g',
        'description' => 'Kopi biji pilihan.',
        'price' => 45000,
        'stock' => 12,
    ]);

    $response = $this->get(route('products.show', $product));

    $response->assertOk()
        ->assertSeeText('Kopi Arabika 200g')
        ->assertSeeText('Kopi biji pilihan.')
        ->assertSeeText('Rp 45.000,00')
        ->assertSeeText('12 unit');
});

test('edit product page renders pre-filled form', function () {
    $product = Product::factory()->create([
        'name' => 'Teh Celup Melati',
        'price' => 9500,
        'stock' => 30,
    ]);

    $response = $this->get(route('products.edit', $product));

    $response->assertOk()
        ->assertSeeText('Edit Produk')
        ->assertSee('value="Teh Celup Melati"', false)
        ->assertSee('value="9500.00"', false)
        ->assertSee('value="30"', false);
});

test('a product can be updated with valid data', function () {
    $product = Product::factory()->create([
        'name' => 'Produk Lama',
        'price' => 10000,
        'stock' => 5,
    ]);

    $response = $this->put(route('products.update', $product), [
        'name' => 'Produk Baru',
        'description' => 'Deskripsi terbaru.',
        'price' => 25000.75,
        'stock' => 15,
    ]);

    $response->assertRedirect(route('products.index'))
        ->assertSessionHas('success', 'Produk berhasil diperbarui.');

    $this->assertDatabaseHas('product', [
        'id' => $product->id,
        'name' => 'Produk Baru',
        'description' => 'Deskripsi terbaru.',
        'price' => 25000.75,
        'stock' => 15,
    ]);
});

test('updating a product validates input', function () {
    $product = Product::factory()->create();

    $response = $this->put(route('products.update', $product), [
        'name' => '',
        'price' => -50,
        'stock' => -2,
    ]);

    $response->assertSessionHasErrors(['name', 'price', 'stock']);
});

test('a product can be deleted', function () {
    $product = Product::factory()->create();

    $response = $this->delete(route('products.destroy', $product));

    $response->assertRedirect(route('products.index'))
        ->assertSessionHas('success', 'Produk berhasil dihapus.');

    $this->assertDatabaseMissing('product', [
        'id' => $product->id,
    ]);
});

test('product seeder seeds at least five products idempotently', function () {
    $this->seed(ProductSeeder::class);
    $firstCount = Product::count();

    expect($firstCount)->toBeGreaterThanOrEqual(5);

    $this->seed(ProductSeeder::class);

    expect(Product::count())->toBe($firstCount);
});
