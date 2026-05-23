<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.permissions.index') }}" class="text-gray-400 hover:text-orange-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                Edit Permission: <span class="font-mono text-xl">{{ $permission->name }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="mb-6 bg-orange-50 text-orange-800 p-4 rounded-xl border border-orange-100 shadow-sm flex items-start gap-3">
            <svg class="w-6 h-6 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <h4 class="font-bold text-sm">Warning: System Linkage</h4>
                <p class="text-sm mt-1">Changing a permission key may break functionality if the application code hardcodes checks for the exact spelling of this permission.</p>
            </div>
        </div>

        <form action="{{ route('admin.permissions.update', $permission) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-6">
                <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-4">Permission Details</h3>
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Permission Key <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $permission->name) }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 transition-shadow font-mono text-sm" 
                        placeholder="e.g. manage-articles">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.permissions.index') }}" class="px-6 py-3 rounded-lg text-sm font-bold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors">Cancel</a>
                <button type="submit" class="px-8 py-3 rounded-lg text-sm font-bold text-white bg-orange-600 hover:bg-orange-700 transition-colors shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
</x-admin-layout>
