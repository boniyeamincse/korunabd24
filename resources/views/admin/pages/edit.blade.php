<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.pages.index') }}" class="text-gray-400 hover:text-orange-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                Edit Page: {{ $page->title }}
            </h2>
        </div>
    </x-slot>

    <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        @method('PUT')

        {{-- Main Column --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Page Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $page->title) }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 transition-shadow text-lg font-medium">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Page Content</label>
                    <textarea name="content" rows="15" 
                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 transition-shadow">{{ old('content', $page->content) }}</textarea>
                    <p class="text-xs text-gray-500 mt-2">You can use basic HTML or plain text.</p>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Sidebar Column --}}
        <div class="space-y-6">
            {{-- Publish Settings --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-slate-900 mb-4 border-b pb-2">Publish Status</h3>
                
                <label class="relative flex items-center cursor-pointer mb-6">
                    <input type="checkbox" name="is_published" value="1" class="sr-only peer" {{ old('is_published', $page->is_published) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-500"></div>
                    <span class="ml-3 text-sm font-medium text-gray-700">Publish immediately</span>
                </label>

                <div class="pt-4 border-t border-gray-100 flex gap-2">
                    <a href="{{ route('admin.pages.index') }}" class="w-1/3 text-center px-4 py-3 rounded-lg text-sm font-bold text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">Cancel</a>
                    <button type="submit" class="w-2/3 px-6 py-3 rounded-lg text-sm font-bold text-white bg-orange-600 hover:bg-orange-700 transition-colors shadow-sm">
                        Update Page
                    </button>
                </div>
            </div>

            {{-- SEO Settings --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-slate-900 mb-4 border-b pb-2">SEO Meta Data</h3>
                
                <div class="mb-4">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" 
                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 transition-shadow text-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Meta Description</label>
                    <textarea name="meta_description" rows="3" 
                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 transition-shadow text-sm">{{ old('meta_description', $page->meta_description) }}</textarea>
                </div>
            </div>

            {{-- Custom Slug --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-slate-900 mb-4 border-b pb-2">URL Slug</h3>
                
                <div>
                    <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" required
                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 transition-shadow text-sm font-mono">
                    <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Changing the slug may break existing links to this page.
                    </p>
                    @error('slug')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </form>
</x-admin-layout>
