<div
    id="delete-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="delete-modal-title"
>
    <div data-modal-backdrop class="fixed inset-0 bg-gray-900/50 backdrop-blur-xs transition-opacity"></div>

    <div class="relative z-10 w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl">
        <div class="flex items-start gap-4">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div class="grow">
                <h3 id="delete-modal-title" class="text-base font-semibold text-gray-900">
                    Konfirmasi Hapus Produk
                </h3>
                <p class="mt-2 text-sm text-gray-600">
                    Apakah Anda yakin ingin menghapus produk
                    <span id="delete-modal-product-name" class="font-semibold text-gray-900"></span>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        <form id="delete-modal-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-3">
            @csrf
            @method('DELETE')
            <button
                type="button"
                data-modal-cancel
                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:border-green-300 hover:bg-green-50 hover:text-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors"
            >
                Batal
            </button>
            <button
                type="submit"
                class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2"
            >
                Ya, Hapus Produk
            </button>
        </form>
    </div>
</div>
