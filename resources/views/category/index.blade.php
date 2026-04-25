<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Header dengan Title dan Add Button --}}
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 tracking-tight">Category List</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage your category</p>
                        </div>
                        {{-- Hanya Admin yang dapat menambah kategori --}}
                        @can('manage-category')
                            <a href="{{ route('category.create') }}" 
                               class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                                + Add Category
                            </a>
                        @endcan
                    </div>

                    {{-- Alert Messages --}}
                    @if ($message = Session::get('success'))
                        <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                            <p class="text-green-800 dark:text-green-300 text-sm">{{ $message }}</p>
                        </div>
                    @endif

                    {{-- Table Container --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    {{-- Column headers --}}
                                    <th class="text-left px-4 py-3 font-semibold text-gray-700 dark:text-gray-300">ID</th>
                                    <th class="text-left px-4 py-3 font-semibold text-gray-700 dark:text-gray-300">NAME</th>
                                    <th class="text-left px-4 py-3 font-semibold text-gray-700 dark:text-gray-300">TOTAL PRODUCT</th>
                                    <th class="text-center px-4 py-3 font-semibold text-gray-700 dark:text-gray-300">ACTION</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                {{-- Loop semua kategori dari database --}}
                                @forelse ($categories as $category)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                        {{-- ID Kategori --}}
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                            #{{ $category->id }}
                                        </td>

                                        {{-- Nama Kategori --}}
                                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-100">
                                            {{ $category->name }}
                                        </td>

                                        {{-- Total Product dalam kategori ini --}}
                                        <td class="px-4 py-3">
                                            {{-- Badge yang menampilkan jumlah product dengan warna berbeda berdasarkan jumlah --}}
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                {{ $category->products->count() > 0 ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-900/40 dark:text-gray-300' }}">
                                                {{ $category->products->count() }} {{ $category->products->count() == 1 ? 'product' : 'products' }}
                                            </span>
                                        </td>

                                        {{-- Action Buttons (Edit & Delete) --}}
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-center gap-2">
                                                {{-- Edit button - hanya visible untuk admin --}}
                                                @can('manage-category')
                                                    <a href="{{ route('category.edit', $category->id) }}" 
                                                       class="p-1.5 rounded-md text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition"
                                                       title="Edit">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </a>

                                                    {{-- Delete button dengan confirmation --}}
                                                    <form action="{{ route('category.destroy', $category->id) }}" method="POST" class="inline" 
                                                          onsubmit="return confirm('Are you sure want to delete this category? All products in this category will also be deleted!');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-1.5 rounded-md text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition"
                                                                title="Delete">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    {{-- Jika tidak ada kategori --}}
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                            <p>No categories found. Start by creating one!</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
