<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.roles.index') }}" class="text-gray-400 hover:text-orange-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                Create New Role
            </h2>
        </div>
    </x-slot>

    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-6">
            <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-4">Role Details</h3>
            
            <div class="mb-6 max-w-xl">
                <label class="block text-sm font-bold text-slate-700 mb-2">Role Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 transition-shadow" 
                    placeholder="e.g. Editor, Moderator, Subscriber">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-8">
            <h3 class="text-lg font-bold text-slate-900 mb-2 border-b pb-4">Assign Permissions</h3>
            <p class="text-sm text-gray-500 mb-6">Select the permissions this role should have. Be careful when granting destructive permissions like 'delete'.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($permissions as $permission)
                    <label class="relative flex items-start p-4 cursor-pointer rounded-xl border border-gray-200 bg-white hover:bg-gray-50 transition-colors group">
                        <div class="flex items-center h-5">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" 
                                class="w-4 h-4 text-orange-600 bg-gray-100 border-gray-300 rounded focus:ring-orange-500"
                                {{ (is_array(old('permissions')) && in_array($permission->id, old('permissions'))) ? 'checked' : '' }}>
                        </div>
                        <div class="ml-3 text-sm flex-1">
                            <span class="font-bold text-gray-900">{{ $permission->name }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
            
            @error('permissions')
                <p class="text-red-500 text-sm mt-4">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.roles.index') }}" class="px-6 py-3 rounded-lg text-sm font-bold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors">Cancel</a>
            <button type="submit" class="px-8 py-3 rounded-lg text-sm font-bold text-white bg-orange-600 hover:bg-orange-700 transition-colors shadow-sm">Create Role</button>
        </div>
    </form>
</x-admin-layout>
