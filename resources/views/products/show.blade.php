<x-layout title="Detail Produk">
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between gap-4">
            <a
                href="{{ route('products.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-green-700 transition-colors"
            >
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
                <span>Kembali ke Daftar Produk</span>
            </a>
        </div>

        <div class="rounded-2xl border border-green-200/80 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex flex-col gap-4 border-b border-gray-200 pb-5 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <span class="font-mono text-xs text-gray-400">ID #{{ $product->id }}</span>
                    <h1 class="mt-1 text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
                </div>
                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('products.edit', $product) }}"
                        class="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 hover:border-green-300 hover:bg-green-50 hover:text-green-700 transition-colors"
                    >
                        Edit
                    </a>
                    <button
                        type="button"
                        data-delete-trigger
                        data-delete-url="{{ route('products.destroy', $product) }}"
                        data-delete-name="{{ $product->name }}"
                        class="rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm font-medium text-rose-700 hover:bg-rose-100 transition-colors"
                    >
                        Hapus
                    </button>
                </div>
            </div>

            <dl class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Harga</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900 tabular-nums">
                        Rp {{ number_format((float) $product->price, 2, ',', '.') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Stok</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">
                        {{ number_format($product->stock) }} unit
                    </dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Deskripsi</dt>
                    <dd class="mt-1.5 text-sm leading-relaxed text-gray-700">
                        {{ $product->description ?: 'Tidak ada deskripsi untuk produk ini.' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Dibuat Pada</dt>
                    <dd class="mt-1 text-sm text-gray-700">{{ $product->created_at->format('d M Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Terakhir Diperbarui</dt>
                    <dd class="mt-1 text-sm text-gray-700">{{ $product->updated_at->format('d M Y, H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <x-delete-modal />
</x-layout>
