<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.news.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                Edit News Article
            </h2>
        </div>
    </x-slot>

    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @method('PUT')

        {{-- Main Content Column --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Article Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500 text-lg" value="{{ old('title', $news->title) }}" required>
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="summary" class="block text-sm font-medium text-gray-700 mb-1">Short Summary (Excerpt)</label>
                        <textarea name="summary" id="summary" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm">{{ old('summary', $news->summary) }}</textarea>
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Article Content <span class="text-red-500">*</span></label>
                        <textarea name="content" id="content" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('content', $news->content) }}</textarea>
                        @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-md font-bold text-slate-900 mb-4 border-b pb-2">Media & Embeds</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                        @if($news->featured_image)
                            <div class="mb-3">
                                <img src="{{ Storage::url($news->featured_image) }}" class="w-full h-48 object-cover rounded-lg border border-gray-200">
                            </div>
                        @endif
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg bg-gray-50 hover:bg-gray-100 transition-colors cursor-pointer" onclick="document.getElementById('featured_image').click()">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <span class="relative font-medium text-orange-600 hover:text-orange-500">
                                        Upload a new file
                                    </span>
                                </div>
                            </div>
                            <input id="featured_image" name="featured_image" type="file" class="sr-only" accept="image/*">
                        </div>
                        @error('featured_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="image_caption" class="block text-sm font-medium text-gray-700 mb-1">Image Caption</label>
                        <input type="text" name="image_caption" id="image_caption" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm" value="{{ old('image_caption', $news->image_caption) }}">
                    </div>

                    <div>
                        <label for="video_embed_code" class="block text-sm font-medium text-gray-700 mb-1">Video Embed Code (Optional)</label>
                        <textarea name="video_embed_code" id="video_embed_code" rows="2" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm font-mono text-gray-600">{{ old('video_embed_code', $news->video_embed_code) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar Column --}}
        <div class="space-y-6">
            {{-- Publishing Options --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-md font-bold text-slate-900 mb-4 border-b pb-2">Publishing</h3>
                
                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="status" name="status" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm">
                            <option value="draft" {{ old('status', $news->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="pending" {{ old('status', $news->status) == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                            <option value="published" {{ old('status', $news->status) == 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select id="category_id" name="category_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm">
                            <option value="">Select Category...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $news->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1">Schedule Publish Date</label>
                        <input type="datetime-local" name="published_at" id="published_at" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm" value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}">
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100">
                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2.5 rounded-lg font-bold hover:bg-blue-700 transition-colors shadow-sm">
                        Update Article
                    </button>
                </div>
            </div>

            {{-- Tags --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-md font-bold text-slate-900 mb-4 border-b pb-2">Tags</h3>
                <div>
                    <input name="tags" id="tags" class="w-full border-gray-300 rounded-lg shadow-sm text-sm" placeholder="Type and press enter..." value="{{ old('tags', implode(',', $news->tags->pluck('name')->toArray())) }}">
                    <p class="text-xs text-gray-500 mt-2">Separate tags with commas. New tags will be created automatically.</p>
                </div>
            </div>

            {{-- Post Attributes --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-md font-bold text-slate-900 mb-4 border-b pb-2">Attributes</h3>
                
                <div class="space-y-3">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="is_breaking" value="1" class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500 w-5 h-5" {{ old('is_breaking', $news->is_breaking) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Breaking News</span>
                    </label>

                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="rounded border-gray-300 text-purple-600 shadow-sm focus:ring-purple-500 w-5 h-5" {{ old('is_featured', $news->is_featured) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Featured (Hero)</span>
                    </label>

                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="is_sticky" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 w-5 h-5" {{ old('is_sticky', $news->is_sticky) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Sticky Post</span>
                    </label>
                </div>
            </div>
        </div>
    </form>

    <!-- TinyMCE Initialization -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
      tinymce.init({
        selector: '#content',
        height: 500,
        plugins: [
          'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
          'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
          'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | ' +
        'bold italic backcolor | alignleft aligncenter ' +
        'alignright alignjustify | bullist numlist outdent indent | ' +
        'removeformat | image media link | help',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
      });
    </script>

    <!-- Tagify for Tags -->
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
    <script>
        var input = document.querySelector('input[name=tags]');
        var tagify = new Tagify(input, {
            whitelist: [],
            enforceWhitelist: false,
            dropdown: {
                maxItems: 10,
                classname: "tags-look",
                enabled: 1, // show suggestions on focus
                closeOnSelect: false
            }
        });

        tagify.on('input', function(e) {
            var value = e.detail.value;
            tagify.whitelist = null; // reset whitelist
            
            // fetch data from API
            fetch("{{ route('admin.tags.search') }}?q=" + value)
                .then(RES => RES.json())
                .then(function(newWhitelist) {
                    tagify.whitelist = newWhitelist.map(tag => tag.name);
                    tagify.dropdown.show(value); // render the suggestions dropdown
                });
        });
    </script>
</x-admin-layout>
