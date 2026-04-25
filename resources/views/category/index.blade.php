<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-8">

                <!-- HEADER -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                            Category List
                        </h1>
                        <p class="text-gray-500 text-sm mt-1">
                            Manage your product categories
                        </p>
                    </div>

                    <a href="{{ route('category.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-medium shadow transition">
                        + Add Category
                    </a>
                </div>

                <!-- SUCCESS MESSAGE -->
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-700 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- TABLE -->
                <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-3 text-left">#</th>
                                <th class="px-5 py-3 text-left">Name</th>
                                <th class="px-5 py-3 text-left text-center">Total Product</th>
                                <th class="px-5 py-3 text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="px-5 py-4 text-gray-400">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-gray-800 dark:text-gray-100">
                                        {{ $category->name }}
                                    </td>
                                    <td class="px-5 py-4 text-center text-gray-700 dark:text-gray-200 font-medium">
                                        {{ $category->products_count }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-center gap-4 text-sm items-center">
                                            <x-edit-button :url="route('category.edit', $category)" />
                                            <x-delete-button :url="route('category.destroy', $category)" />
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-10 text-gray-400">
                                        No categories available
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
