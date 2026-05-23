<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('status') === '2fa-enabled')
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">Two-Factor Authentication has been enabled.</div>
            @elseif(session('status') === '2fa-disabled')
                <div class="p-4 bg-yellow-100 text-yellow-700 rounded-lg">Two-Factor Authentication has been disabled.</div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Two Factor Authentication --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Two-Factor Authentication</h2>
                        <p class="mt-1 text-sm text-gray-600">Add additional security to your account using an authenticator app.</p>
                    </header>

                    @if(auth()->user()->two_factor_enabled)
                        <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded text-green-700 text-sm">
                            ✅ Two-Factor Authentication is <strong>enabled</strong>.
                        </div>
                        <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-4">
                            @csrf
                            <div class="mb-3">
                                <x-input-label for="password_2fa" :value="__('Confirm Password to Disable')" />
                                <x-text-input id="password_2fa" name="password" type="password" class="mt-1 block w-full" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Disable 2FA</button>
                        </form>
                    @else
                        <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded text-yellow-700 text-sm">
                            ⚠️ Two-Factor Authentication is <strong>not enabled</strong>.
                        </div>
                        <a href="{{ route('two-factor.setup') }}" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">Enable 2FA</a>
                    @endif
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

