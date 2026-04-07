<x-guest-layout>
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