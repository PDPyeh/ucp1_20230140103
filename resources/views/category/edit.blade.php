<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 dark:text-gray-100">

                    {{-- Header dengan back button --}}
                    <div class="flex items-center gap-3 mb-8">
                        <a href="{{ route('category.index') }}" 
                           class="p-1.5 rounded-md text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 tracking-tight">Edit Category</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Update category information</p>
                        </div>
                    </div>

                    {{-- Form Edit Category --}}
                    <form action="{{ route('category.update', $kategori->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Category Name Input --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Category <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', $kategori->name) }}" 
                                placeholder="Electronic"
                                class="w-full px-4 py-2.5 rounded-lg border text-sm 
                                    @error('name') border-red-500 bg-red-50 dark:bg-red-900/20 @else border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 @enderror 
                                    text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 
                                    focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                            
                            {{-- Error message jika validasi gagal --}}
                            @error('name')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Action Buttons (Cancel & Update) --}}
                        <div class="flex items-center justify-end gap-3 pt-2">
                            <a href="{{ route('category.index') }}" 
                               class="px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                Cancel
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                                Update Category
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
