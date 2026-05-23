<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Please enter the 6-digit code from your authenticator app to continue.
    </div>

    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf

        <div>
            <x-input-label for="code" value="Authentication Code" />
            <x-text-input id="code" class="block mt-1 w-full text-center text-xl tracking-widest"
                type="text" inputmode="numeric" maxlength="6"
                name="code" autofocus placeholder="000000" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>Verify</x-primary-button>
        </div>
    </form>
</x-guest-layout>
