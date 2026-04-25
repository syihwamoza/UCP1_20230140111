<x-app-layout>
<div class="py-8">
<div class="max-w-7xl mx-auto px-6">

<div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-8">

<!-- HEADER -->
<div class="flex items-center justify-between mb-8">

<div>
<h1 class="text-2xl font-bold text-gray-800 dark:text-white">
Product Inventory
</h1>

<p class="text-gray-500 text-sm mt-1">
Manage and monitor your product stock
</p>
</div>

<div class="flex gap-2">
    @can('export-product')
    <a href="#"
    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-medium shadow transition">
    Export
    </a>
    @endcan

    <a href="{{ route('product.create') }}"
    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-medium shadow transition">
    + Add Product
    </a>
</div>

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
<th class="px-5 py-3 text-left">Product</th>
<th class="px-5 py-3 text-left">Stock</th>
<th class="px-5 py-3 text-left">Price</th>
<th class="px-5 py-3 text-left">Owner</th>
<th class="px-5 py-3 text-center">Action</th>
</tr>
</thead>


<tbody class="divide-y divide-gray-200 dark:divide-gray-700">

@forelse ($products as $product)

<tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">

<td class="px-5 py-4 text-gray-400">
{{ $loop->iteration }}
</td>

<td class="px-5 py-4 font-semibold text-gray-800 dark:text-gray-100">
{{ $product->name }}
</td>


<td class="px-5 py-4">

@if($product->qty > 10)

<span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">
{{ $product->qty }} In Stock
</span>

@else

<span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">
Low ({{ $product->qty }})
</span>

@endif

</td>


<td class="px-5 py-4 text-gray-700 dark:text-gray-200 font-medium">
Rp {{ number_format($product->price,0,',','.') }}
</td>


<td class="px-5 py-4 text-gray-500">
{{ $product->user->name ?? '-' }}
</td>


<td class="px-5 py-4">

                <div class="flex justify-center gap-4 text-sm items-center">

                    <a href="{{ route('product.show', $product->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        View
                    </a>

                    @can('update', $product)
                        <x-edit-button :url="route('product.edit', $product)" />
                    @endcan

                    @can('delete', $product)
                        <x-delete-button :url="route('product.delete', $product->id)" />
                    @endcan

                </div>

</td>

</tr>

@empty

<tr>
<td colspan="6" class="text-center py-10 text-gray-400">
No products available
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