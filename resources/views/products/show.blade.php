<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Product Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-6">
                
                <!-- Product Name -->
                <h1 class="text-3xl font-semibold text-gray-900 mb-6">{{ $product->name }}</h1>

                <!-- Product Details Grid -->
                <div class="space-y-5">
                    
                    <!-- Category -->
                    <div class="border-b border-gray-200 pb-5">
                        <label class="block text-sm font-medium text-gray-600">Category</label>
                        <p class="mt-2 text-lg text-gray-900">
                            <span class="inline-block px-3 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </span>
                        </p>
                    </div>

                    <!-- SKU -->
                    <div class="border-b border-gray-200 pb-5">
                        <label class="block text-sm font-medium text-gray-600">SKU</label>
                        <p class="mt-2 text-lg text-gray-900">{{ $product->sku }}</p>
                    </div>

                    <!-- Price -->
                    <div class="border-b border-gray-200 pb-5">
                        <label class="block text-sm font-medium text-gray-600">Price</label>
                        <p class="mt-2 text-lg font-semibold text-gray-900">${{ number_format($product->price, 2) }}</p>
                    </div>

                    <!-- Stock Quantity -->
                    <div class="border-b border-gray-200 pb-5">
                        <label class="block text-sm font-medium text-gray-600">Stock Quantity</label>
                        <p class="mt-2 text-lg text-gray-900">
                            <span class="inline-block px-3 py-1 text-sm font-medium {{ $product->stock_quantity > 0 ? 'text-green-800 bg-green-100' : 'text-red-800 bg-red-100' }} rounded-full">
                                {{ $product->stock_quantity }}
                            </span>
                        </p>
                    </div>

                    <!-- Details -->
                    <div class="pt-5">
                        <label class="block text-sm font-medium text-gray-600">Details</label>
                        <p class="mt-2 text-gray-900 leading-relaxed">{{ $product->detail }}</p>
                    </div>

                </div>

                <!-- Actions -->
                <div class="flex items-center gap-3 pt-8 mt-8 border-t border-gray-200">
                    <a href="{{ route('products.edit', $product->id) }}" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">Edit Product</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-3 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition">Delete Product</button>
                    </form>
                    <a href="{{ route('products.index') }}" class="px-6 py-3 bg-gray-200 text-gray-900 font-medium rounded-lg hover:bg-gray-300 transition">Back to Products</a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>