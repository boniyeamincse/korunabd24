<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Assign Roles: {{ $user->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <div class="mb-4 p-3 bg-gray-50 rounded text-sm text-gray-600">
                    <strong>Email:</strong> {{ $user->email }}<br>
                    <strong>Joined:</strong> {{ $user->created_at->format('M d, Y') }}
                </div>

                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                    @csrf @method('PUT')

                    <div>
                        <x-input-label value="Roles" />
                        <div class="mt-2 space-y-2">
                            @foreach($roles as $role)
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                    {{ in_array($role->id, old('roles', $userRoles)) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600">
                                {{ $role->name }}
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <x-primary-button>Save Roles</x-primary-button>
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-sm text-gray-600 underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
