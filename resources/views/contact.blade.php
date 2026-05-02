@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800">Hubungi Kami</h1>
        <p class="text-gray-500 mt-4">Kami senang mendengar dari Anda</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Kontak</h2>

            <div class="space-y-6">
                <div class="flex items-start space-x-4">
                    <div class="bg-primary-100 p-3 rounded-full flex-shrink-0">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Alamat</h3>
                        <p class="text-gray-600">Jl. Merapi No.31, Pondang, Banaran,<br>Kec. Grogol, Kabupaten Sukoharjo,<br>Jawa Tengah 57552</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4">
                    <div class="bg-primary-100 p-3 rounded-full flex-shrink-0">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Jam Buka</h3>
                        <p class="text-gray-600">Setiap Hari: 06:00 - 18:00 WIB</p>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="font-semibold text-gray-800 mb-4">Lokasi Kami</h3>
                <div class="rounded-lg overflow-hidden shadow-md">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.1!2d110.78!3d-7.57!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMzQnMTIuMCJTIDExMMKwNDYnNDguMCJF!5e0!3m2!1sid!2sid!4v1" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <a href="https://maps.app.goo.gl/oecgHqZwfurYxrwK6?g_st=aw" target="_blank" class="inline-block mt-3 text-primary-600 hover:text-primary-700 font-medium text-sm">Buka di Google Maps &rarr;</a>
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h2>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pesan</label>
                        <textarea rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"></textarea>
                    </div>
                    <button class="btn-primary w-full justify-center py-3">Kirim Pesan</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
