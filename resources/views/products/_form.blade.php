@props([
    'product' => null,
    'submitLabel' => 'Simpan Produk',
])

<div class="flex flex-col gap-5">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">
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
            class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-200' }}"
        >
        <div class="mt-1 flex items-center justify-between gap-2">
            @error('name')
                <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
            @else
                <p class="text-xs text-slate-500">Maksimal 100 karakter.</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">
            Deskripsi <span class="text-xs font-normal text-slate-400">(Opsional)</span>
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Tambahkan keterangan atau spesifikasi produk..."
            class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:outline-none focus:ring-2 {{ $errors->has('description') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-200' }}"
        >{{ old('description', $product?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="price" class="block text-sm font-medium text-slate-700">
                Harga (Rp) <span class="text-rose-600">*</span>
            </label>
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-medium text-slate-500">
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
                    class="block w-full rounded-lg border py-2.5 pr-3.5 pl-10 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:outline-none focus:ring-2 {{ $errors->has('price') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-200' }}"
                >
            </div>
            @error('price')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
            @else
                <p class="mt-1 text-xs text-slate-500">Gunakan titik untuk desimal (maks. 2 digit).</p>
            @enderror
        </div>

        <div>
            <label for="stock" class="block text-sm font-medium text-slate-700">
                Stok
            </label>
            <input
                type="number"
                id="stock"
                name="stock"
                value="{{ old('stock', $product?->stock ?? 0) }}"
                step="1"
                min="0"
                class="mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:outline-none focus:ring-2 {{ $errors->has('stock') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-200' }}"
            >
            @error('stock')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
            @else
                <p class="mt-1 text-xs text-slate-500">Jumlah stok tersedia (default: 0).</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5">
        <a
            href="{{ route('products.index') }}"
            class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2"
        >
            Batal
        </a>
        <button
            type="submit"
            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
        >
            {{ $submitLabel }}
        </button>
    </div>
</div>
