@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.client')

@section('title', 'Profile Settings')
@section('header_title', 'Profile Settings')

@section('content')
    <div class="space-y-6">
        <!-- Profile Information -->
        <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-200">
            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-900">Profile Information</h3>
                <p class="text-sm text-gray-600 mt-1">Update informasi profil dan email Anda.</p>
            </div>
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Update Password -->
        <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-200">
            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-900">Update Password</h3>
                <p class="text-sm text-gray-600 mt-1">Pastikan akun Anda menggunakan password yang kuat untuk keamanan.</p>
            </div>
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account -->
        <div class="bg-white rounded-xl shadow-sm p-8 border border-red-200">
            <div class="mb-6">
                <h3 class="text-xl font-bold text-red-900">Delete Account</h3>
                <p class="text-sm text-gray-600 mt-1">Setelah akun dihapus, semua data akan hilang permanen.</p>
            </div>
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection