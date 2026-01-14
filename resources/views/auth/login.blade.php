<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-2xl font-bold text-white text-center mb-6">Sign in to your account</h2>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email address" class="text-gray-100" />
            <div class="mt-2">
                <x-text-input
                    id="email"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    class="block w-full rounded-md bg-white/20 px-3 py-2 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-red-500" />
            </div>
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Password" class="text-gray-100" />
            <div class="mt-2">
                <x-text-input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="block w-full rounded-md bg-white/20 px-3 py-2 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-500" />
            </div>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember"
                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
            <label for="remember_me" class="ml-2 text-sm text-gray-200">
                Remember me
            </label>
        </div>

        <!-- Forgot Password & Login Button -->
        <div class="flex items-center justify-between">
            @if (Route::has('password.request'))
                <a class="text-sm text-indigo-200 hover:text-white" href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif

            <x-primary-button class="bg-indigo-500 hover:bg-indigo-400 text-white px-6 py-2 rounded-md">
                Log in
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

