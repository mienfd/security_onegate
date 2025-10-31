<div class="space-y-6">
    <div class="text-center mb-6">
        <p class="text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <!-- Current Password Field -->
        <div class="form-group">
            <label for="update_password_current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-lock mr-2 text-blue-600"></i>Password Saat Ini
            </label>
            <input id="update_password_current_password" name="current_password" type="password" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                   autocomplete="current-password" 
                   placeholder="Masukkan password saat ini">
            @error('current_password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- New Password Field -->
        <div class="form-group">
            <label for="update_password_password" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-key mr-2 text-blue-600"></i>Password Baru
            </label>
            <input id="update_password_password" name="password" type="password" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                   autocomplete="new-password" 
                   placeholder="Masukkan password baru (min. 8 karakter)">
            @error('password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password Field -->
        <div class="form-group">
            <label for="update_password_password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-check-circle mr-2 text-blue-600"></i>Konfirmasi Password
            </label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                   autocomplete="new-password" 
                   placeholder="Ulangi password baru">
            @error('password_confirmation')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end items-center pt-6 border-t border-gray-200">
            <div class="flex items-center gap-4">
                @if (session('status') === 'password-updated')
                    <div class="flex items-center text-green-600">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span class="text-sm font-medium">Password berhasil diperbarui!</span>
                    </div>
                @endif

                <button type="submit" 
                        class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-save mr-2"></i>
                    Update Password
                </button>
            </div>
        </div>
    </form>
</div>
