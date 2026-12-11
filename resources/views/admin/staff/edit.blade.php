<x-admin-layout title="Edit Staff">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Edit Staff</h2>
        <p class="text-sm text-slate-500 mt-1">Update {{ $staff->name }}'s account</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-xl">
        <form method="POST" action="{{ route('admin.staff.update', $staff) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $staff->name) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $staff->email) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
            </div>
            @if ($staff->profile_image)
                <img src="{{ Storage::url($staff->profile_image) }}" class="w-16 h-16 rounded-full object-cover">
            @endif
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Replace Profile Image</label>
                <input type="file" name="profile_image" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm shadow-orange-200">Update</button>
                <a href="{{ route('admin.staff.index') }}" class="px-5 py-2.5 rounded-lg text-sm border border-gray-200">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>