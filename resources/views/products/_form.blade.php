@props([
    'product' => null,
    'submitLabel' => 'Simpan Produk',
])

<div class="flex flex-col gap-5">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">
            Nama Produk <span class="text-rose-600">*</span>
        </label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $product?->name) }}"
            maxlength="100"
            required
            placeholder="Contoh: Beras Premium Pandan Wangi 5kg"
            class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-2xs focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 bg-white focus:border-green-600 focus:ring-green-200' }}"
        >
        <div class="mt-1 flex items-center justify-between gap-2">
            @error('name')
                <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
            @else
                <p class="text-xs text-gray-500">Maksimal 100 karakter.</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">
            Deskripsi <span class="text-xs font-normal text-gray-400">(Opsional)</span>
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Tambahkan keterangan atau spesifikasi produk..."
            class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-2xs focus:outline-none focus:ring-2 {{ $errors->has('description') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 bg-white focus:border-green-600 focus:ring-green-200' }}"
        >{{ old('description', $product?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700">
                Harga (Rp) <span class="text-rose-600">*</span>
            </label>
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-medium text-gray-500">
                    Rp
                </span>
                <input
                    type="number"
                    id="price"
                    name="price"
                    value="{{ old('price', $product?->price) }}"
                    step="0.01"
                    min="0"
                    max="99999999.99"
                    required
                    placeholder="0.00"
                    class="block w-full rounded-lg border py-2.5 pr-3.5 pl-10 text-sm text-gray-900 placeholder-gray-400 shadow-2xs focus:outline-none focus:ring-2 {{ $errors->has('price') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 bg-white focus:border-green-600 focus:ring-green-200' }}"
                >
            </div>
            @error('price')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
            @else
                <p class="mt-1 text-xs text-gray-500">Gunakan titik untuk desimal (maks. 2 digit).</p>
            @enderror
        </div>

        <div>
            <label for="stock" class="block text-sm font-medium text-gray-700">
                Stok
            </label>
            <input
                type="number"
                id="stock"
                name="stock"
                value="{{ old('stock', $product?->stock ?? 0) }}"
                step="1"
                min="0"
                class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-2xs focus:outline-none focus:ring-2 {{ $errors->has('stock') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 bg-white focus:border-green-600 focus:ring-green-200' }}"
            >
            @error('stock')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
            @else
                <p class="mt-1 text-xs text-gray-500">Jumlah stok tersedia (default: 0).</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-5">
        <a
            href="{{ route('products.index') }}"
            class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:border-green-300 hover:bg-green-50 hover:text-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors"
        >
            Batal
        </a>
        <button
            type="submit"
            class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors"
        >
            {{ $submitLabel }}
        </button>
    </div>
</div>
