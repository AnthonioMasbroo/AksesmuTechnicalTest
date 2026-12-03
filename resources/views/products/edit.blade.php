<x-layout title="Edit Produk">
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a
                href="{{ route('products.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-green-700 transition-colors"
            >
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                </svg>
                <span>Kembali ke Daftar Produk</span>
            </a>
            <h1 class="mt-3 text-2xl font-bold tracking-tight text-gray-900">Edit Produk</h1>
            <p class="mt-1 text-sm text-gray-600">
                Perbarui detail untuk <span class="font-medium text-gray-900">{{ $product->name }}</span>.
            </p>
        </div>

        <div class="rounded-2xl border border-green-200/80 bg-white p-6 shadow-xs sm:p-8">
            <form method="POST" action="{{ route('products.update', $product) }}">
                @csrf
                @method('PUT')
                @include('products._form', [
                    'product' => $product,
                    'submitLabel' => 'Perbarui Produk',
                ])
            </form>
        </div>
    </div>
</x-layout>
