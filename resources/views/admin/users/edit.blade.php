<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-orange-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                Manage User Roles: {{ $user->name }}
            </h2>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        {{-- Profile Card --}}
        <div class="col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center text-center">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=ea580c&color=fff&size=128" class="w-32 h-32 rounded-full border-4 border-gray-50 mb-4 shadow-sm">
                <h3 class="text-xl font-bold text-slate-900">{{ $user->name }}</h3>
                <p class="text-gray-500 mb-4">{{ $user->email }}</p>
                <div class="w-full pt-4 border-t border-gray-100 flex justify-between text-sm">
                    <span class="text-gray-500">Joined</span>
                    <span class="font-medium text-slate-900">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Roles Form --}}
        <div class="col-span-1 md:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                <h3 class="text-lg font-bold text-slate-900 mb-2 border-b pb-4">Assign Roles</h3>
                <p class="text-sm text-gray-500 mb-6">Select the roles you wish to assign to this user. Roles define what permissions they have across the CMS.</p>

                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                        @foreach($roles as $role)
                            <label class="relative flex items-start p-4 cursor-pointer rounded-xl border {{ in_array($role->id, $userRoles) ? 'border-orange-500 bg-orange-50/50' : 'border-gray-200 bg-white hover:bg-gray-50' }} transition-colors">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" name="roles[]" value="{{ $role->id }}" 
                                        class="w-4 h-4 text-orange-600 bg-gray-100 border-gray-300 rounded focus:ring-orange-500"
                                        {{ in_array($role->id, $userRoles) ? 'checked' : '' }}>
                                </div>
                                <div class="ml-3 text-sm flex-1">
                                    <span class="font-bold text-gray-900">{{ $role->name }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @error('roles')
                        <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-end gap-3 pt-6 border-t border-gray-100">
                        <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 rounded-lg text-sm font-bold text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">Cancel</a>
                        <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-bold text-white bg-orange-600 hover:bg-orange-700 transition-colors shadow-sm">Save Roles</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
