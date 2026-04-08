<x-guest-layout>
<<<<<<< HEAD
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
=======
    <div class="mb-10">
        <h2 class="syncopate text-2xl text-white uppercase tracking-[4px] font-bold">Login Portal</h2>
        
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="relative group mb-8">
        <label class="block font-medium text-xs text-gray-500 uppercase tracking-[2px] mb-3 transition-colors group-focus-within:text-[#ff2b2b]">
            Email
        </label>
        
        <input id="email" 
               class="block w-full bg-white/[0.03] border-none text-black p-4 focus:ring-0 focus:bg-white/[0.05] rounded-xl transition-all duration-300 placeholder:text-gray-700" 
               type="email" name="email" :value="old('email')" required autofocus 
               placeholder="Enter your engineer ID"/>
        
        <div class="absolute bottom-0 left-0 h-[1px] w-0 bg-[#ff2b2b] transition-all duration-500 group-focus-within:w-full"></div>
        
        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-400" />
    </div>

    <div class="relative group mb-6">
        <label class="block font-medium text-xs text-gray-500 uppercase tracking-[2px] mb-3 transition-colors group-focus-within:text-[#ff2b2b]">
            Password
        </label>
        
        <input id="password" 
               class="block w-full bg-white/[0.03] border-none text-black p-4 focus:ring-0 focus:bg-white/[0.05] rounded-xl transition-all duration-300 placeholder:text-gray-700"
               type="password" name="password" required 
               placeholder="••••••••" />
        
        <div class="absolute bottom-0 left-0 h-[1px] w-0 bg-[#ff2b2b] transition-all duration-500 group-focus-within:w-full"></div>
        
        <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-400" />
    </div>

    <div class="mt-10">
        <button type="submit" 
                class="w-full bg-[#ff2b2b] text-white font-bold py-4 rounded-xl uppercase text-xs tracking-[4px] shadow-[0_10px_20px_rgba(255,43,43,0.2)] transition-all duration-300 hover:shadow-[0_15px_30px_rgba(255,43,43,0.4)] hover:scale-[1.01] active:scale-[0.98]">
            Initiate Access
        </button>
    </div>

    <div class="mt-10 text-center">
        <p class="text-xs text-gray-600 tracking-wider">
            Need a new access? 
            <a href="{{ route('register') }}" class="text-white hover:text-[#ff2b2b] ml-1 font-bold transition-colors">Create Account</a>
        </p>
    </div>
</form>
</x-guest-layout>
>>>>>>> 23deba2907c6c61ed492ed2c5f7695c52e8efdb4
