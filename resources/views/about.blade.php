@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-green-600 to-green-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-center">Tentang Kami</h1>
        <p class="text-center text-xl mt-4">Mengenal lebih dekat PT Jaya Satwa Unggul</p>
    </div>
</div>

@if($companyProfile)
<!-- Company Profile -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Company Name -->
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">{{ $companyProfile->company_name }}</h2>
        <p class="text-gray-600 max-w-3xl mx-auto">
            Perusahaan pakan ternak terpercaya yang berkomitmen untuk menyediakan produk berkualitas tinggi bagi peternak Indonesia.
        </p>
    </div>

    <!-- Vision & Mission -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="flex items-center mb-6">
                <div class="bg-green-100 rounded-full p-3 mr-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800">Visi</h3>
            </div>
            <p class="text-gray-600 leading-relaxed">{{ $companyProfile->vision }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="flex items-center mb-6">
                <div class="bg-green-100 rounded-full p-3 mr-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800">Misi</h3>
            </div>
            <p class="text-gray-600 leading-relaxed">{{ $companyProfile->mission }}</p>
        </div>
    </div>

    <!-- History -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-16">
        <div class="flex items-center mb-6">
            <div class="bg-green-100 rounded-full p-3 mr-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Sejarah Perusahaan</h3>
        </div>
        <p class="text-gray-600 leading-relaxed text-lg">{{ $companyProfile->history }}</p>
    </div>

    <!-- Values -->
    <div class="mb-16">
        <h3 class="text-3xl font-bold text-center text-gray-800 mb-12">Nilai-Nilai Kami</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="bg-green-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Kualitas</h4>
                <p class="text-gray-600">Mengutamakan kualitas produk terbaik</p>
            </div>

            <div class="text-center">
                <div class="bg-green-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Kepercayaan</h4>
                <p class="text-gray-600">Membangun kepercayaan pelanggan</p>
            </div>

            <div class="text-center">
                <div class="bg-green-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Inovasi</h4>
                <p class="text-gray-600">Terus berinovasi untuk kemajuan</p>
            </div>

            <div class="text-center">
                <div class="bg-green-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Dedikasi</h4>
                <p class="text-gray-600">Dedikasi penuh untuk peternak</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Call to Action -->
<div class="bg-green-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Bergabunglah dengan Ribuan Peternak yang Puas</h2>
        <p class="text-xl mb-8">Tingkatkan produktivitas ternak Anda bersama kami!</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('products.index') }}" class="inline-block bg-cart-yellow hover:bg-yellow-500 text-gray-800 font-bold py-3 px-8 rounded-lg transition duration-300">
                Lihat Produk
            </a>
            <a href="{{ route('contact') }}" class="inline-block bg-white hover:bg-gray-100 text-green-600 font-bold py-3 px-8 rounded-lg transition duration-300">
                Hubungi Kami
            </a>
        </div>
    </div>
</div>
@endsection
