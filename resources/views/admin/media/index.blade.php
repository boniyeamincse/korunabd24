<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
            Media Library
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 bg-green-50 text-green-700 p-4 rounded-xl border border-green-100 font-medium shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-xl border border-red-100 font-medium shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Upload Section --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <h3 class="text-md font-bold text-slate-900 mb-4">Upload New Media</h3>
        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row items-end gap-4">
            @csrf
            <div class="w-full md:w-auto flex-1">
                <input type="file" name="file" required accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 transition-colors border border-gray-200 rounded-lg p-1">
            </div>
            <button type="submit" class="w-full md:w-auto bg-orange-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-orange-700 transition-colors shadow-sm">
                Upload
            </button>
        </form>
        @error('file')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- Grid Section --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-md font-bold text-slate-900 mb-6 border-b pb-2">All Media Files</h3>

        @if($mediaItems->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6" x-data="mediaGrid()">
                @foreach($mediaItems as $media)
                    <div class="group relative bg-gray-50 rounded-xl border border-gray-200 overflow-hidden hover:border-orange-500 hover:shadow-md transition-all">
                        {{-- Image Preview --}}
                        <div class="aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
                            @if(str_starts_with($media->mime_type, 'image/'))
                                <img src="{{ $media->hasGeneratedConversion('thumb') ? $media->getUrl('thumb') : $media->getUrl() }}" alt="{{ $media->name }}" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300">
                            @else
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            @endif
                        </div>
                        
                        {{-- Info & Actions --}}
                        <div class="p-3 bg-white">
                            <p class="text-xs font-medium text-gray-700 truncate" title="{{ $media->name }}">{{ $media->name }}</p>
                            <p class="text-[10px] text-gray-500 mb-3">{{ round($media->size / 1024, 1) }} KB</p>

                            <div class="flex items-center justify-between gap-2">
                                <button type="button" @click="copyUrl('{{ $media->getUrl() }}')" class="flex-1 text-xs bg-gray-100 hover:bg-orange-50 text-gray-700 hover:text-orange-700 py-1.5 rounded transition-colors font-medium">
                                    Copy URL
                                </button>
                                <form action="{{ route('admin.media.destroy', $media->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this media completely?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $mediaItems->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <p>No media files found in the library.</p>
                <p class="text-sm mt-1">Upload your first image above!</p>
            </div>
        @endif
    </div>

    {{-- Alpine Logic for Copying URL --}}
    <script>
        function mediaGrid() {
            return {
                copyUrl(url) {
                    navigator.clipboard.writeText(url).then(() => {
                        alert('Image URL copied to clipboard!');
                    }).catch(err => {
                        console.error('Failed to copy: ', err);
                    });
                }
            }
        }
    </script>
</x-admin-layout>
