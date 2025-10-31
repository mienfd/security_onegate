<div class="space-y-6">
    <div class="text-center mb-6">
        <p class="text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </div>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <!-- Name Field -->
        <div class="form-group">
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-user mr-2 text-blue-600"></i>Nama Lengkap
            </label>
            <input id="name" name="name" type="text" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                   value="{{ old('name', $user?->name ?? '') }}" 
                   required autofocus autocomplete="name" 
                   placeholder="Masukkan nama lengkap Anda">
            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Field -->
        <div class="form-group">
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-envelope mr-2 text-blue-600"></i>Email
            </label>
            <input id="email" name="email" type="email" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                   value="{{ old('email', $user?->email ?? '') }}" 
                   required autocomplete="username" 
                   placeholder="Masukkan alamat email Anda">
            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        @php
            $role = auth()->user()->role ?? ($user->role ?? 'user');
            $dashboardRoute = $role === 'superadmin' ? 'superadmin.dashboard' : ($role === 'admin' ? 'admin.dashboard' : 'user.dashboard');
        @endphp

        <!-- Action Buttons -->
        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
            <a href="{{ route($dashboardRoute) }}" 
               class="inline-flex items-center px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>

            <div class="flex items-center gap-4">
                @if (session('status') === 'profile-updated')
                    <div class="flex items-center text-green-600">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span class="text-sm font-medium">Profil berhasil diperbarui!</span>
                    </div>
                @endif

                <button type="submit" 
                        class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
