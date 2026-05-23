<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Setup Two-Factor Authentication
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-6">
                <p class="text-sm text-gray-600">
                    Scan the QR code below with your authenticator app (Google Authenticator, Authy, etc.), then enter the 6-digit code to confirm.
                </p>

                <div class="flex justify-center">
                    <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR Code" class="w-48 h-48" />
                </div>

                <div class="bg-gray-50 border rounded p-3 text-center">
                    <p class="text-xs text-gray-500 mb-1">Manual entry key:</p>
                    <code class="text-sm font-mono font-bold tracking-widest text-gray-800">{{ $secret }}</code>
                </div>

                <form method="POST" action="{{ route('two-factor.enable') }}" class="space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="code" value="Verification Code" />
                        <x-text-input id="code" name="code" type="text" inputmode="numeric" maxlength="6"
                            class="mt-1 block w-full text-center text-xl tracking-widest" autofocus placeholder="000000" />
                        <x-input-error :messages="$errors->get('code')" class="mt-2" />
                    </div>
                    <x-primary-button class="w-full justify-center">Confirm & Enable 2FA</x-primary-button>
                </form>

                <div class="text-center">
                    <a href="{{ route('profile.edit') }}" class="text-sm text-gray-500 underline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
