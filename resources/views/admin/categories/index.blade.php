<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                Categories
            </h2>
            <a href="{{ route('admin.categories.create') }}" class="bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-orange-700 transition-colors shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Add Category
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 border-b border-green-100 font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-400 uppercase bg-gray-50/50">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-semibold">Name</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Slug</th>
                            <th scope="col" class="px-6 py-3 font-semibold text-center">Sort Order</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                            <th scope="col" class="px-6 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr class="bg-white border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-900">
                                    <div class="flex items-center space-x-2">
                                        @if($category->parent_id)
                                            <span class="text-gray-400">—</span>
                                            <span class="text-xs text-gray-400 mr-1">{{ $category->parent->name }} ></span>
                                        @endif
                                        <span>{{ $category->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-500 font-mono text-xs">
                                    {{ $category->slug }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    {{ $category->sort_order }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($category->status === 'active')
                                        <span class="bg-green-100 text-green-700 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">Active</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-700 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-blue-500 hover:text-blue-700 transition-colors font-medium text-sm">Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 transition-colors font-medium text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    No categories found. <a href="{{ route('admin.categories.create') }}" class="text-orange-600 hover:underline">Create your first category</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
