@extends('layouts.admin')

@section('title', 'Products')

@section('content')
    <div x-data="{
        showCreateModal: false,
        showEditModal: false,
        editProductId: null,
        editName: '',
        editCategoryId: '',
        editDescription: '',
        editPrice: '',
        editStock: '',
        editEnabled: '1'
    }">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Products</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">A list of all products in the catalog including their name, price, stock, and status.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none flex space-x-3">
             <a href="{{ route('admin.products.export') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto dark:bg-gray-800 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                Export Excel
            </a>
            <button type="button" @click="showCreateModal = true; $nextTick(() => window.initSelect2 && window.initSelect2());" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Product
            </button>
        </div>
    </div>

    <div class="mt-8 bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-lg dark:bg-gray-800 dark:ring-gray-700">
        <div class="border-b border-gray-200 px-4 py-5 sm:px-6 dark:border-gray-700">
            <div class="-ml-4 -mt-2 flex flex-wrap items-center justify-between sm:flex-nowrap">
                <div class="ml-4 mt-2">
                    <form method="GET" action="{{ route('admin.products.index') }}" class="flex items-center space-x-4">
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="text-gray-500 sm:text-sm dark:text-gray-400">Filter:</span>
                            </div>
                            <select name="status" class="block w-full rounded-md border-gray-300 py-2 pl-14 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 dark:focus:border-indigo-400">
                                <option value="">All Statuses</option>
                                <option value="1" @selected(request('status') === '1')>Enabled</option>
                                <option value="0" @selected(request('status') === '0')>Disabled</option>
                            </select>
                        </div>
                        <button type="submit" class="inline-flex items-center rounded border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-600">
                            Apply
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.products.bulk-destroy') }}" id="bulk-delete-form">
            @csrf
            @method('DELETE')
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th scope="col" class="relative px-7 sm:w-12 sm:px-6">
                                <input type="checkbox" onclick="document.querySelectorAll('.js-bulk-item').forEach(cb => cb.checked = this.checked)" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600 sm:left-6 dark:bg-gray-700 dark:border-gray-600 dark:checked:bg-indigo-500">
                            </th>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0 dark:text-gray-200">No.</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Name</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Category</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Price</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Stock</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Status</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($products as $product)
                            <tr>
                                <td class="relative px-7 sm:w-12 sm:px-6">
                                    <div class="absolute inset-y-0 left-0 w-0.5 bg-indigo-600"></div>
                                    <input type="checkbox" name="ids[]" value="{{ $product->id }}" class="js-bulk-item absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600 sm:left-6 dark:bg-gray-700 dark:border-gray-600 dark:checked:bg-indigo-500">
                                </td>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0 dark:text-white">
                                    {{ $products->firstItem() + $loop->index }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-300">{{ $product->name }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-300">
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10 dark:bg-blue-900/30 dark:text-blue-300 dark:ring-blue-700/30">{{ $product->category?->name }}</span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 font-mono dark:text-gray-300">RM {{ number_format($product->price, 2) }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-300">{{ $product->stock }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-300">
                                    @if ($product->enabled)
                                        <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20 dark:bg-green-900/30 dark:text-green-300 dark:ring-green-700/30">Active</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10 dark:bg-gray-700/50 dark:text-gray-400 dark:ring-gray-600/50">Inactive</span>
                                    @endif
                                </td>
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                    <div class="inline-flex items-center space-x-2">
                                        <button
                                            type="button"
                                            class="inline-flex items-center justify-center rounded-full bg-indigo-50 px-2.5 py-2 text-indigo-600 shadow-sm ring-1 ring-inset ring-indigo-200 hover:bg-indigo-100 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-indigo-900/20 dark:text-indigo-300 dark:ring-indigo-700/40 dark:hover:bg-indigo-900/40 dark:hover:text-indigo-200"
                                            @click="
                                                showEditModal = true;
                                                editProductId = {{ $product->id }};
                                                editName = @js($product->name);
                                                editCategoryId = '{{ $product->category_id }}';
                                                editDescription = @js($product->description);
                                                editPrice = '{{ $product->price }}';
                                                editStock = '{{ $product->stock }}';
                                                editEnabled = '{{ $product->enabled ? '1' : '0' }}';
                                                $nextTick(() => window.initSelect2 && window.initSelect2());
                                            "
                                            aria-label="Edit product"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 0 1 3.182 3.182L7.5 19.313 3 21l1.687-4.5L16.862 3.487z" />
                                            </svg>
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex items-center justify-center rounded-full bg-red-50 px-2.5 py-2 text-red-600 shadow-sm ring-1 ring-inset ring-red-200 hover:bg-red-100 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 js-delete-btn dark:bg-red-900/20 dark:text-red-300 dark:ring-red-700/40 dark:hover:bg-red-900/40 dark:hover:text-red-200"
                                            data-form-id="delete-product-{{ $product->id }}"
                                            data-confirm-text="Delete this product?"
                                            aria-label="Delete product"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 4.5h4.5m-7.5 3h10.5M9.75 9v7.5m4.5-7.5V16.5M6.75 7.5l.56 11.18A2.25 2.25 0 0 0 9.55 21h4.9a2.25 2.25 0 0 0 2.24-2.32L17.25 7.5" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-3 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
        @foreach($products as $product)
            <form id="delete-product-{{ $product->id }}" action="{{ route('admin.products.destroy', $product) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        <div class="border-t border-gray-200 px-4 py-4 sm:px-6 dark:border-gray-700">
            <div class="flex items-center justify-between">
                 <div class="flex-1">
                    {{ $products->links() }}
                 </div>
                 <div class="ml-4">
                     <button type="button" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-red-600 shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-50 js-bulk-delete-btn dark:bg-gray-800 dark:text-red-400 dark:ring-red-900/50 dark:hover:bg-gray-700" data-form-id="bulk-delete-form" data-confirm-text="Delete all selected products?">
                        Delete Selected
                     </button>
                 </div>
            </div>
        </div>
    </div>

    <!-- Create Product Modal -->
    <div x-cloak x-show="showCreateModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 dark:bg-black/80">
        <div @click.away="showCreateModal = false" class="w-full max-w-2xl rounded-xl bg-white shadow-xl ring-1 ring-black/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="flex items-center justify-between border-b px-4 py-3 sm:px-6 dark:border-gray-700">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Add Product</h2>
                <button type="button" @click="showCreateModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <span class="sr-only">Close</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="px-4 py-4 sm:p-6">
                <form method="POST" action="{{ route('admin.products.store') }}">
                    @csrf
                    <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-4">
                            <label for="modal_name" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Product Name</label>
                            <div class="mt-2">
                                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md dark:ring-gray-600">
                                    <input type="text" name="name" id="modal_name" value="{{ old('name') }}" class="block flex-1 border-0 bg-transparent py-1.5 pl-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 dark:text-white dark:placeholder:text-gray-500" placeholder="e.g. Wireless Headphones">
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-3">
                            <label for="modal_category_id" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Category</label>
                            <div class="mt-2">
                                <select id="modal_category_id" name="category_id" data-placeholder="Select a category" class="js-select2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600">
                                    <option value="">Select a category</option>
                                    @foreach (\App\Models\Category::orderBy('name')->pluck('name', 'id') as $id => $name)
                                        <option value="{{ $id }}" @selected(old('category_id') == $id)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-span-full">
                            <label for="modal_description" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Description</label>
                            <div class="mt-2">
                                <textarea id="modal_description" name="description" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600 dark:placeholder:text-gray-500">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="modal_price" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Price</label>
                            <div class="mt-2">
                                <div class="relative rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 sm:text-sm dark:text-gray-400">RM</span>
                                    </div>
                                    <input type="number" name="price" id="modal_price" step="0.01" value="{{ old('price') }}" class="block w-full rounded-md border-0 py-1.5 pl-7 pr-12 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600 dark:placeholder:text-gray-500" placeholder="0.00">
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="modal_stock" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Stock</label>
                            <div class="mt-2">
                                <input type="number" name="stock" id="modal_stock" value="{{ old('stock', 0) }}" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600 dark:placeholder:text-gray-500">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="modal_enabled" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Status</label>
                            <div class="mt-2">
                                <select id="modal_enabled" name="enabled" class="js-select2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600">
                                    <option value="1" @selected(old('enabled', '1') === '1')>Active</option>
                                    <option value="0" @selected(old('enabled') === '0')>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-x-3">
                        <button type="button" @click="showCreateModal = false" class="text-sm font-semibold text-gray-700 dark:text-gray-300 dark:hover:text-white">Cancel</button>
                        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 dark:bg-indigo-500 dark:hover:bg-indigo-400">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div x-cloak x-show="showEditModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 dark:bg-black/80">
        <div @click.away="showEditModal = false" class="w-full max-w-2xl rounded-xl bg-white shadow-xl ring-1 ring-black/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="flex items-center justify-between border-b px-4 py-3 sm:px-6 dark:border-gray-700">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Edit Product</h2>
                <button type="button" @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <span class="sr-only">Close</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="px-4 py-4 sm:p-6">
                <form method="POST" x-bind:action="'{{ url('admin/products') }}/' + editProductId">
                    @csrf
                    @method('PUT')
                    <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-4">
                            <label for="edit_name" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Product Name</label>
                            <div class="mt-2">
                                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md dark:ring-gray-600">
                                    <input type="text" name="name" id="edit_name" x-model="editName" class="block flex-1 border-0 bg-transparent py-1.5 pl-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 dark:text-white dark:placeholder:text-gray-500" placeholder="e.g. Wireless Headphones">
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-3">
                            <label for="edit_category_id" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Category</label>
                            <div class="mt-2">
                                <select id="edit_category_id" name="category_id" x-model="editCategoryId" data-placeholder="Select a category" class="js-select2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600">
                                    <option value="">Select a category</option>
                                    @foreach (\App\Models\Category::orderBy('name')->pluck('name', 'id') as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-span-full">
                            <label for="edit_description" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Description</label>
                            <div class="mt-2">
                                <textarea id="edit_description" name="description" rows="3" x-model="editDescription" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600 dark:placeholder:text-gray-500"></textarea>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="edit_price" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Price</label>
                            <div class="mt-2">
                                <div class="relative rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 sm:text-sm dark:text-gray-400">RM</span>
                                    </div>
                                    <input type="number" name="price" id="edit_price" step="0.01" x-model="editPrice" class="block w-full rounded-md border-0 py-1.5 pl-7 pr-12 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600 dark:placeholder:text-gray-500" placeholder="0.00">
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="edit_stock" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Stock</label>
                            <div class="mt-2">
                                <input type="number" name="stock" id="edit_stock" x-model="editStock" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600 dark:placeholder:text-gray-500">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="edit_enabled" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Status</label>
                            <div class="mt-2">
                                <select id="edit_enabled" name="enabled" x-model="editEnabled" class="js-select2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-x-3">
                        <button type="button" @click="showEditModal = false" class="text-sm font-semibold text-gray-700 dark:text-gray-300 dark:hover:text-white">Cancel</button>
                        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 dark:bg-indigo-500 dark:hover:bg-indigo-400">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
@endsection
