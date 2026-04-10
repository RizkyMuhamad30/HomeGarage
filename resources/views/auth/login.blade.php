<x-layouts.guest>
    <div class="w-full max-w-md" x-data="{ loading: false }">
        <x-card class="relative overflow-hidden">
            {{-- Decorative top bar --}}
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 via-blue-600 to-indigo-600"></div>

            <div class="text-center mb-8 pt-2">
                <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-200">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900">MotoDiagnose AI</h2>
                <p class="text-sm text-gray-400 mt-1">Sign in to your mechanic account</p>
            </div>

            <form method="POST" action="{{ route('login') }}" @submit="loading = true" class="space-y-5">
                @csrf

                <x-input
                    label="Email Address"
                    name="email"
                    type="email"
                    placeholder="mechanic@example.com"
                    :required="true"
                    :error="$errors->first('email')"
                />

                <x-input
                    label="Password"
                    name="password"
                    type="password"
                    placeholder="••••••••"
                    :required="true"
                    :error="$errors->first('password')"
                />

                @if ($errors->has('credentials'))
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3">
                        {{ $errors->first('credentials') }}
                    </div>
                @endif

                <x-button type="submit" variant="primary" class="w-full" ::disabled="loading">
                    <template x-if="loading">
                        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </template>
                    <span x-text="loading ? 'Signing in...' : 'Sign In'"></span>
                </x-button>
            </form>
        </x-card>

        <p class="text-center text-xs text-gray-400 mt-6">&copy; {{ date('Y') }} MotoDiagnose AI. All rights reserved.</p>
    </div>
</x-layouts.guest>
