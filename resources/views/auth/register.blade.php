<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full"
                type="text" name="name"
                :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full"
                type="email" name="email"
                :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Role Picker -->
        <div class="mt-4">
            <x-input-label :value="__('Daftar sebagai')" />

            <div class="flex gap-4 mt-2">
                <!-- Pengguna -->
                <label class="flex-1">
                    <input type="radio" name="role" value="user" class="peer hidden"
                        {{ old('role', 'user') == 'user' ? 'checked' : '' }}>

                    <div
                        class="border rounded-lg p-3 cursor-pointer transition
                        peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-indigo-400">
                        <div class="flex items-start gap-2">
                            <div
                                class="w-4 h-4 mt-1 rounded-full border border-gray-400
                                peer-checked:border-indigo-500 peer-checked:bg-indigo-500">
                            </div>
                            <div>
                                <p class="font-semibold text-black">User</p>
                                <p class="text-sm text-gray-600">Belanja dan lakukan pemesanan produk.</p>
                            </div>
                        </div>
                    </div>
                </label>

                <!-- Penjual -->
                <label class="flex-1">
                    <input type="radio" name="role" value="seller" class="peer hidden"
                        {{ old('role') == 'seller' ? 'checked' : '' }}>

                    <div
                        class="border rounded-lg p-3 cursor-pointer transition
                        peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-indigo-400">
                        <div class="flex items-start gap-2">
                            <div
                                class="w-4 h-4 mt-1 rounded-full border border-gray-400
                                peer-checked:border-indigo-500 peer-checked:bg-indigo-500">
                            </div>
                            <div>
                                <p class="font-semibold text-black">Seller</p>
                                <p class="text-sm text-gray-600">Kelola produk dan proses pesanan pelanggan.</p>
                            </div>
                        </div>
                    </div>
                </label>
            </div>

            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
