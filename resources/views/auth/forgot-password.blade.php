<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-100 to-purple-50 px-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

            <!-- Branding -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-indigo-700 tracking-wide">
                    Velion DKN
                </h1>
                <p class="text-sm text-gray-500 mt-2">
                    Digital Knowledge Network
                </p>
            </div>

            <!-- Description -->
            <div class="mb-6 text-sm text-gray-600 text-center">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 font-medium" />
                    <x-text-input id="email" type="email" name="email"
                        class="mt-1 w-full h-12 rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-sm" />
                </div>

                <!-- Submit -->
                <x-primary-button
                    class="w-full justify-center h-12 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-lg shadow-md transition">
                    {{ __('Email Password Reset Link') }}
                </x-primary-button>

                <!-- Back to Login -->
                <div class="text-center mt-3">
                    <a href="{{ route('login') }}"
                        class="text-sm text-indigo-600 hover:text-indigo-700 hover:underline transition">
                        Back to login
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
