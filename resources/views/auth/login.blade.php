<x-guest-layout>
  {{-- override autofill agar teks selalu putih di semua state --}}
  <style>
    input,
    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus,
    input:-webkit-autofill:active {
      /* teks putih */
      color: #fff !important;
      -webkit-text-fill-color: #fff !important;
    }

    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus,
    input:-webkit-autofill:active {
      /* jaga background tetap transparan */
      background-color: transparent !important;
      -webkit-box-shadow: inset 0 0 0px 1000px rgba(255,255,255,0) !important;
              box-shadow: inset 0 0 0px 1000px rgba(255,255,255,0) !important;
      /* mencegah flash kuning */
      transition: background-color 5000s ease-in-out 0s !important;
    }
  </style>

  <form method="POST" action="{{ route('login') }}"
        class="bg-white/0 backdrop-blur-md p-8 rounded-lg w-full max-w-md shadow-lg">
    @csrf

    <div>
      <x-input-label for="email" :value="__('Email')" class="text-white" />
      <x-text-input
        id="email"
        class="mt-1 w-full bg-transparent backdrop-blur-sm border border-white rounded-md text-white"
        type="email"
        name="email"
        :value="old('email')"
        required
        autofocus
      />
      <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div class="mt-4">
      <x-input-label for="password" :value="__('Password')" class="text-white" />
      <x-text-input
        id="password"
        class="mt-1 w-full bg-transparent backdrop-blur-sm border border-white rounded-md text-white"
        type="password"
        name="password"
        required
      />
      <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div class="mt-6 flex justify-end">
      <button
        type="submit"
        class="text-white bg-gradient-to-br from-purple-600 to-blue-500
               hover:bg-gradient-to-bl focus:ring-4 focus:outline-none
               dark:focus:ring-blue-700 font-medium rounded-lg text-sm
               text-center px-10 py-2.5"
      >
        {{ __('Log in') }}
      </button>
    </div>
  </form>
</x-guest-layout>
