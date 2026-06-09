<section class="mt-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">{{ __('Foto Profil') }}</h2>
        <p class="mt-1 text-sm text-gray-600">{{ __('Unggah foto profil untuk akun Anda.') }}</p>
    </header>

    <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700">Foto Saat Ini</label>
            <div class="mt-2">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="avatar" class="w-20 h-20 rounded-full object-cover">
                @else
                    <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">No</div>
                @endif
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">{{ __('Pilih Foto') }}</label>
            <input type="file" name="profile_photo" accept="image/*" class="mt-2">
            @error('profile_photo') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">{{ __('Unggah') }}</button>
        </div>
    </form>
</section>
