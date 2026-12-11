@php
    $layout = auth()->user()->role === 'admin' ? 'admin-layout' : 'staff-layout';
@endphp
<x-dynamic-component :component="$layout" title="Profile">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Profile</h2>
        <p class="text-sm text-slate-500 mt-1">Manage your account information and security</p>
    </div>

    <div class="space-y-6 max-w-2xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            @include('profile.partials.update-password-form')
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-dynamic-component>