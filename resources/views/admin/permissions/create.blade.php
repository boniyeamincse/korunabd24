<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.permissions.index') }}" class="text-gray-400 hover:text-orange-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                Register System Permission
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form action="{{ route('admin.permissions.store') }}" method="POST">
            @csrf
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-6">
                <h3 class="text-lg font-bold text-slate-900 mb-2 border-b pb-4">Permission Details</h3>
                <p class="text-sm text-gray-500 mb-6">Permissions are typically hardcoded strings that the backend code checks (e.g. 'delete-users'). Only register permissions that the system logic actively supports.</p>
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Permission Key <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 transition-shadow font-mono text-sm" 
                        placeholder="e.g. manage-articles">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.permissions.index') }}" class="px-6 py-3 rounded-lg text-sm font-bold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors">Cancel</a>
                <button type="submit" class="px-8 py-3 rounded-lg text-sm font-bold text-white bg-orange-600 hover:bg-orange-700 transition-colors shadow-sm">Register Permission</button>
            </div>
        </form>
    </div>
</x-admin-layout>
