<x-staff-layout title="My Account">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">My Account</h2>
        <p class="text-sm text-slate-500 mt-1">Update your profile and password</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-xl">
        <form method="POST" action="{{ route('staff.account.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')

            @if (auth()->user()->profile_image)
                <img src="{{ Storage::url(auth()->user()->profile_image) }}" class="w-16 h-16 rounded-full object-cover">
            @endif

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Profile Image</label>
                <input type="file" name="profile_image" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
            </div>

            <div class="border-t border-gray-100 pt-4">
                <label class="block text-xs font-medium text-slate-600 mb-1">New Password</label>
                <input type="password" name="password" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
            </div>

            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200">
                Update Profile
            </button>
        </form>
    </div>
</x-staff-layout>