<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-2xl font-bold text-white text-center mb-6">Create a new account</h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Name" class="text-gray-100" />
            <div class="mt-2">
                <x-text-input
                    id="name"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    class="block w-full rounded-md bg-white/20 px-3 py-2 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-sm text-red-500" />
            </div>
        </div>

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
                    autocomplete="new-password"
                    class="block w-full rounded-md bg-white/20 px-3 py-2 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-500" />
            </div>
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="Confirm Password" class="text-gray-100" />
            <div class="mt-2">
                <x-text-input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    class="block w-full rounded-md bg-white/20 px-3 py-2 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-sm text-red-500" />
            </div>
        </div>

        <!-- Already registered -->
        <div class="flex items-center justify-between">
            <a class="text-sm text-indigo-200 hover:text-white" href="{{ route('login') }}">
                Already registered?
            </a>

            <x-primary-button class="bg-indigo-500 hover:bg-indigo-400 text-white px-6 py-2 rounded-md">
                Register
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
