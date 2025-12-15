@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div x-data="{ showCreateCategoryModal: false, showEditCategoryModal: false, editCategoryId: null, editCategoryName: '' }">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Categories</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">A list of all product categories.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <button type="button" @click="showCreateCategoryModal = true" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto dark:bg-indigo-500 dark:hover:bg-indigo-400">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Category
            </button>
        </div>
    </div>

    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white dark:bg-gray-800 dark:ring-gray-700">
                    <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6 dark:text-gray-200">No.</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Name</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            @forelse ($categories as $category)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 dark:text-white">
                                        {{ $categories->firstItem() + $loop->index }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-300">{{ $category->name }}</td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <div class="inline-flex items-center space-x-2">
                                            <button
                                                type="button"
                                                class="inline-flex items-center justify-center rounded-full bg-indigo-50 px-2.5 py-2 text-indigo-600 shadow-sm ring-1 ring-inset ring-indigo-200 hover:bg-indigo-100 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-indigo-900/20 dark:text-indigo-300 dark:ring-indigo-700/40 dark:hover:bg-indigo-900/40 dark:hover:text-indigo-200"
                                                @click="showEditCategoryModal = true; editCategoryId = {{ $category->id }}; editCategoryName = '{{ e($category->name) }}';"
                                                aria-label="Edit category"
                                            >
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 0 1 3.182 3.182L7.5 19.313 3 21l1.687-4.5L16.862 3.487z" />
                                                </svg>
                                            </button>
                                            <form id="delete-category-{{ $category->id }}" action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center justify-center rounded-full bg-red-50 px-2.5 py-2 text-red-600 shadow-sm ring-1 ring-inset ring-red-200 hover:bg-red-100 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 js-delete-btn dark:bg-red-900/20 dark:text-red-300 dark:ring-red-700/40 dark:hover:bg-red-900/40 dark:hover:text-red-200"
                                                    data-form-id="delete-category-{{ $category->id }}"
                                                    data-confirm-text="Delete this category?"
                                                    aria-label="Delete category"
                                                >
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 4.5h4.5m-7.5 3h10.5M9.75 9v7.5m4.5-7.5V16.5M6.75 7.5l.56 11.18A2.25 2.25 0 0 0 9.55 21h4.9a2.25 2.25 0 0 0 2.24-2.32L17.25 7.5" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-3 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>

    <!-- Create Category Modal -->
    <div x-cloak x-show="showCreateCategoryModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 dark:bg-black/80">
        <div @click.away="showCreateCategoryModal = false" class="w-full max-w-md rounded-xl bg-white shadow-xl ring-1 ring-black/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="flex items-center justify-between border-b px-4 py-3 sm:px-6 dark:border-gray-700">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Add Category</h2>
                <button type="button" @click="showCreateCategoryModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <span class="sr-only">Close</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="px-4 py-4 sm:p-6">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="modal_category_name" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Category Name</label>
                            <div class="mt-2">
                                <input type="text" name="name" id="modal_category_name" value="{{ old('name') }}" class="block w-full rounded-md border-0 py-1.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600 dark:placeholder:text-gray-500">
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-x-3">
                        <button type="button" @click="showCreateCategoryModal = false" class="text-sm font-semibold text-gray-700 dark:text-gray-300 dark:hover:text-white">Cancel</button>
                        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 dark:bg-indigo-500 dark:hover:bg-indigo-400">Save Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div x-cloak x-show="showEditCategoryModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 dark:bg-black/80">
        <div @click.away="showEditCategoryModal = false" class="w-full max-w-md rounded-xl bg-white shadow-xl ring-1 ring-black/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="flex items-center justify-between border-b px-4 py-3 sm:px-6 dark:border-gray-700">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Edit Category</h2>
                <button type="button" @click="showEditCategoryModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <span class="sr-only">Close</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="px-4 py-4 sm:p-6">
                <form method="POST" x-bind:action="'{{ url('admin/categories') }}/' + editCategoryId">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label for="edit_category_name" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Category Name</label>
                            <div class="mt-2">
                                <input type="text" name="name" id="edit_category_name" x-model="editCategoryName" class="block w-full rounded-md border-0 py-1.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600 dark:placeholder:text-gray-500">
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-x-3">
                        <button type="button" @click="showEditCategoryModal = false" class="text-sm font-semibold text-gray-700 dark:text-gray-300 dark:hover:text-white">Cancel</button>
                        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 dark:bg-indigo-500 dark:hover:bg-indigo-400">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
@endsection
