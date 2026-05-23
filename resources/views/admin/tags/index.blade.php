<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
            Tags Management
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Add New Tag Form --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-md font-bold text-slate-900 mb-4 border-b pb-2">Add New Tag</h3>
                <form action="{{ route('admin.tags.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500" value="{{ old('name') }}" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="w-full bg-orange-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-orange-700 transition-colors shadow-sm">
                        Add Tag
                    </button>
                </form>
            </div>
        </div>

        {{-- Tags List --}}
        <div class="lg:col-span-2">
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
                                    <th scope="col" class="px-6 py-3 font-semibold text-center">Trending Count</th>
                                    <th scope="col" class="px-6 py-3 font-semibold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tags as $tag)
                                    <tr class="bg-white border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4 font-medium text-slate-900">
                                            {{ $tag->name }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-500 font-mono text-xs">
                                            {{ $tag->slug }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="bg-blue-50 text-blue-700 font-bold px-2.5 py-0.5 rounded-full text-xs">
                                                {{ $tag->usage_count }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-2">
                                            <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this tag?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 transition-colors font-medium text-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                            No tags found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $tags->links() }}
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</x-admin-layout>
