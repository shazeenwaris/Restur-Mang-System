<x-admin-layout title="Add Staff">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Add Staff</h2>
        <p class="text-sm text-slate-500 mt-1">Create a new staff account</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-xl">
        <form method="POST" action="{{ route('admin.staff.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Password</label>
                <input type="password" name="password" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Profile Image</label>
                <input type="file" name="profile_image" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200">Save</button>
                <a href="{{ route('admin.staff.index') }}" class="px-5 py-2.5 rounded-lg text-sm border border-gray-200">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>