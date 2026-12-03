<x-layout title="Daftar Produk">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Daftar Produk</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Kelola data produk, harga, dan ketersediaan stok secara terpusat.
                </p>
            </div>
            <a
                href="{{ route('products.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors"
            >
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                <span>Tambah Produk</span>
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-green-200/80 bg-white p-4 shadow-2xs">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Total Produk</p>
                <p class="mt-1.5 text-2xl font-bold text-gray-900">{{ number_format((int) $summary->total_products) }}</p>
            </div>
            <div class="rounded-xl border border-green-200/80 bg-white p-4 shadow-2xs">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Total Stok Unit</p>
                <p class="mt-1.5 text-2xl font-bold text-gray-900">{{ number_format((int) $summary->total_stock) }}</p>
            </div>
            <div class="rounded-xl border border-green-200/80 bg-white p-4 shadow-2xs">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Stok Habis</p>
                <p class="mt-1.5 text-2xl font-bold {{ (int) $summary->out_of_stock_count > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                    {{ number_format((int) $summary->out_of_stock_count) }}
                </p>
            </div>
        </div>

        <div class="rounded-2xl border border-green-200/80 bg-white shadow-xs">
            <div class="flex flex-col gap-3 border-b border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('products.index') }}" class="flex w-full max-w-md items-center gap-2">
                    <div class="relative grow">
                        <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari nama atau deskripsi produk..."
                            class="block w-full rounded-lg border border-gray-300 bg-white py-2 pr-3 pl-9 text-sm text-gray-900 placeholder-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-200"
                        >
                    </div>
                    <button
                        type="submit"
                        class="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 hover:border-green-300 hover:bg-green-50 hover:text-green-700 transition-colors"
                    >
                        Cari
                    </button>
                    @if ($search !== '')
                        <a
                            href="{{ route('products.index') }}"
                            class="rounded-lg px-2.5 py-2 text-sm font-medium text-gray-500 hover:bg-green-50 hover:text-green-700 transition-colors"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                <p class="text-xs text-gray-500">
                    Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk
                </p>
            </div>

            @if ($products->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <div class="flex size-12 items-center justify-center rounded-full bg-green-50 text-green-600">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </div>
                    <h2 class="mt-4 text-base font-semibold text-gray-900">
                        {{ $search !== '' ? 'Produk tidak ditemukan' : 'Belum ada data produk' }}
                    </h2>
                    <p class="mt-1 max-w-sm text-sm text-gray-500">
                        {{ $search !== '' ? 'Coba gunakan kata kunci lain atau reset pencarian Anda.' : 'Mulai dengan menambahkan produk pertama ke dalam sistem.' }}
                    </p>
                    <div class="mt-6">
                        @if ($search !== '')
                            <a
                                href="{{ route('products.index') }}"
                                class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:border-green-300 hover:bg-green-50 hover:text-green-700 transition-colors"
                            >
                                Lihat Semua Produk
                            </a>
                        @else
                            <a
                                href="{{ route('products.create') }}"
                                class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors"
                            >
                                + Tambah Produk Pertama
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-green-50/70 text-xs font-semibold uppercase tracking-wider text-gray-600">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">ID</th>
                                <th scope="col" class="px-5 py-3.5">Produk</th>
                                <th scope="col" class="px-5 py-3.5">Harga</th>
                                <th scope="col" class="px-5 py-3.5">Stok</th>
                                <th scope="col" class="px-5 py-3.5">Diperbarui</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($products as $product)
                                <tr class="hover:bg-green-50/40 transition-colors">
                                    <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-gray-500">
                                        #{{ $product->id }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <a
                                            href="{{ route('products.show', $product) }}"
                                            class="font-semibold text-gray-900 hover:text-green-700 transition-colors"
                                        >
                                            {{ $product->name }}
                                        </a>
                                        @if ($product->description)
                                            <p class="mt-0.5 line-clamp-2 max-w-md text-xs text-gray-500">
                                                {{ $product->description }}
                                            </p>
                                        @else
                                            <p class="mt-0.5 text-xs italic text-gray-400">
                                                Tidak ada deskripsi
                                            </p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-900 tabular-nums">
                                        Rp {{ number_format((float) $product->price, 2, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($product->stock === 0)
                                            <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-600/20">
                                                Habis (0)
                                            </span>
                                        @elseif ($product->stock <= 10)
                                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                                Menipis ({{ $product->stock }})
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                                Tersedia ({{ $product->stock }})
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs text-gray-500">
                                        {{ $product->updated_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('products.edit', $product) }}"
                                                class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:border-green-300 hover:bg-green-50 hover:text-green-700 transition-colors"
                                            >
                                                Edit
                                            </a>
                                            <button
                                                type="button"
                                                data-delete-trigger
                                                data-delete-url="{{ route('products.destroy', $product) }}"
                                                data-delete-name="{{ $product->name }}"
                                                class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100 transition-colors"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($products->hasPages())
                    <div class="border-t border-gray-200 px-5 py-4">
                        {{ $products->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    <x-delete-modal />
</x-layout>
