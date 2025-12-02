@extends('layouts.admin')

@section('title', 'Manajemen Users')
@section('header_title', 'Data Pengguna')

@section('content')
    <div class="overflow-x-auto">
    @section('content')

        @if (session('success'))
            <div class="bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-5 shadow-sm">
                <span>{{ session('success') }}</span>
            </div>
        @endif
        {{-- <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden"> </div> --}}
    </div>
    </div>
@endsection
