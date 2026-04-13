<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-3">
                <a href="{{ route('products.index') }}" class="block rounded-lg border border-gray-200 bg-white p-6 shadow-sm hover:border-indigo-500 hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-gray-900">Products</h3>
                    <p class="mt-2 text-sm text-gray-600">Manage product inventory, add new products, and review your product list.</p>
                </a>
                <a href="{{ route('suppliers.index') }}" class="block rounded-lg border border-gray-200 bg-white p-6 shadow-sm hover:border-indigo-500 hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-gray-900">Suppliers</h3>
                    <p class="mt-2 text-sm text-gray-600">Create and view suppliers for your inventory operations.</p>
                </a>
                <a href="{{ route('stocks.index') }}" class="block rounded-lg border border-gray-200 bg-white p-6 shadow-sm hover:border-indigo-500 hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-gray-900">Stock</h3>
                    <p class="mt-2 text-sm text-gray-600">Track incoming stock, quantities, and inventory movements.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
