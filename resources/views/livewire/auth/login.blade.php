<x-layouts.auth>
    <div class="flex flex-col gap-6 p-8 bg-gradient-to-br from-pink-50 via-white to-purple-50 shadow-2xl rounded-3xl w-full max-w-md border border-pink-200 backdrop-blur-sm">

        <!-- Header -->
        <x-auth-header
            :title="__('Log in to your account')"
            :description="__('Enter your email and password below to log in')"
            class="text-center bg-gradient-to-r from-pink-600 via-purple-600 to-blue-600 bg-clip-text text-transparent font-bold"
        />

        <!-- Session Status -->
        <x-auth-session-status
            class="text-center text-sm text-purple-600 bg-pink-50 rounded-lg p-2"
            :status="session('status')"
        />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <!-- Email -->
            <div class="relative">
                <flux:input
                    name="email"
                    :label="__('Email address')"
                    :value="old('email')"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@example.com"
                    class="focus:ring-pink-400 focus:border-purple-400 border-pink-200 bg-white/80 backdrop-blur-sm rounded-xl transition-all duration-300 hover:shadow-md"
                />
                <div class="absolute inset-0 bg-gradient-to-r from-pink-100/20 to-purple-100/20 rounded-xl pointer-events-none"></div>
            </div>

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                    class="focus:ring-pink-400 focus:border-purple-400 border-pink-200 bg-white/80 backdrop-blur-sm rounded-xl transition-all duration-300 hover:shadow-md"
                />
                <div class="absolute inset-0 bg-gradient-to-r from-pink-100/20 to-purple-100/20 rounded-xl pointer-events-none"></div>

                @if (Route::has('password.request'))
                    <flux:link
                        class="absolute -top-1 end-0 text-sm text-purple-600 hover:text-pink-600 transition-colors duration-200 font-medium"
                        :href="route('password.request')"
                        wire:navigate
                    >
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember -->
            <div class="flex items-center space-x-2 p-3 bg-gradient-to-r from-pink-50 to-purple-50 rounded-xl">
                <flux:checkbox
                    name="remember"
                    :label="__('Remember me')"
                    :checked="old('remember')"
                    class="text-purple-600 focus:ring-pink-400"
                />
            </div>

            <!-- Button -->
            <div class="flex items-center justify-end mt-4">
                <flux:button
                    variant="primary"
                    type="submit"
                    class="w-full bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 hover:from-pink-600 hover:via-purple-600 hover:to-blue-600 active:from-pink-700 active:via-purple-700 active:to-blue-700 text-white rounded-xl py-3 px-6 font-semibold shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300"
                    data-test="login-button"
                >
                    <span class="flex items-center justify-center gap-2">
                        {{ __('Log in') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </span>
                </flux:button>
            </div>
        </form>

        <!-- Register -->
        @if (Route::has('register'))
            <div class="text-sm text-center p-4 bg-gradient-to-r from-purple-50 via-pink-50 to-blue-50 rounded-xl border border-purple-100">
                <span class="text-purple-700">{{ __('Don\'t have an account?') }}</span>
                <flux:link
                    :href="route('register')"
                    wire:navigate
                    class="font-semibold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent hover:from-pink-700 hover:to-purple-700 transition-all duration-200 ml-1"
                >
                    {{ __('Sign up') }}
                </flux:link>
            </div>
        @endif

        <!-- Decorative Elements -->
        <div class="absolute -top-2 -left-2 w-20 h-20 bg-gradient-to-br from-pink-300/30 to-purple-300/30 rounded-full blur-xl"></div>
        <div class="absolute -bottom-2 -right-2 w-16 h-16 bg-gradient-to-br from-blue-300/30 to-pink-300/30 rounded-full blur-xl"></div>
    </div>
</x-layouts.auth>
