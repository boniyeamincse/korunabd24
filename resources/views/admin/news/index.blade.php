<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                News Management
            </h2>
            <a href="{{ route('admin.news.create') }}" class="bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-orange-700 transition-colors shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Add News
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
                            <th scope="col" class="px-6 py-3 font-semibold">Title</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Author</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Category</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Date</th>
                            <th scope="col" class="px-6 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($news as $item)
                        <tr class="bg-white border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-900 w-1/3">
                                <div class="flex items-center space-x-3">
                                    @if($item->featured_image)
                                        <img src="{{ Storage::url($item->featured_image) }}" class="w-12 h-12 rounded object-cover shadow-sm shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded bg-gray-100 flex items-center justify-center text-gray-400 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="line-clamp-1" title="{{ $item->title }}">{{ $item->title }}</div>
                                        <div class="flex gap-1 mt-1">
                                            @if($item->is_breaking) <span class="bg-red-100 text-red-700 text-[9px] px-1.5 py-0.5 rounded font-bold uppercase">Breaking</span> @endif
                                            @if($item->is_featured) <span class="bg-purple-100 text-purple-700 text-[9px] px-1.5 py-0.5 rounded font-bold uppercase">Featured</span> @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->author->name ?? 'Unknown' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->category->name ?? 'Uncategorized' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($item->status === 'published')
                                    <span class="bg-green-100 text-green-700 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">Published</span>
                                @elseif($item->status === 'pending')
                                    <span class="bg-orange-100 text-orange-700 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">Pending</span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs">
                                {{ $item->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.news.edit', $item->id) }}" class="text-blue-500 hover:text-blue-700 transition-colors font-medium text-sm">Edit</a>
                                <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this news article?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors font-medium text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                No news articles found. <a href="{{ route('admin.news.create') }}" class="text-orange-600 hover:underline">Create your first article</a>.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $news->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
