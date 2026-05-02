@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800">Tentang Arfa Tenongan</h1>
        <p class="text-gray-500 mt-4 max-w-2xl mx-auto">Menghidupkan kembali jajanan tradisional khas Solo yang autentik dan penuh cita rasa</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Cerita Kami</h2>
            <p class="text-gray-600 mb-4">Arfa Tenongan adalah usaha jajanan tradisional yang berlokasi di Jl. Merapi No.31, Pondang, Banaran, Kec. Grogol, Kabupaten Sukoharjo, Jawa Tengah. Kami menyediakan berbagai macam jajanan pasar tradisional yang dibuat dengan resep turun-temurun.</p>
            <p class="text-gray-600 mb-4">Dengan rating 4.9 di Google Maps, kami telah mendapat kepercayaan dari banyak pelanggan setia. Kini kami hadir secara online untuk mempermudah Anda menikmati jajanan tradisional favorit.</p>
            <p class="text-gray-600">Kami juga membuka kesempatan bagi para mitra penitip untuk menitipkan jajanan tradisional mereka. Dengan sistem yang transparan, setiap penitip dapat memantau penjualan dan mengambil hasil penjualan dengan mudah.</p>
        </div>
        <div class="bg-primary-50 rounded-lg p-8">
            <div class="text-center">
                <span class="text-6xl block mb-4">🍡</span>
                <h3 class="text-xl font-bold text-primary-700">Arfa Tenongan</h3>
                <p class="text-primary-600 mt-2">Jajanan Tradisional Khas Solo</p>
                <div class="mt-6 space-y-2 text-sm text-gray-600">
                    <p>Jl. Merapi No.31, Pondang, Banaran</p>
                    <p>Kec. Grogol, Kab. Sukoharjo</p>
                    <p>Jawa Tengah 57552</p>
                </div>
                <a href="https://maps.app.goo.gl/oecgHqZwfurYxrwK6?g_st=aw" target="_blank" class="inline-block mt-4 text-primary-600 hover:text-primary-700 font-medium">Lihat di Google Maps &rarr;</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white rounded-lg shadow-sm p-6 text-center">
            <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl">🤝</span>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Sistem Titip Jual</h3>
            <p class="text-sm text-gray-500">Para mitra penitip dapat menitipkan jajanan mereka untuk dijual melalui Arfa Tenongan</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-6 text-center">
            <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl">📊</span>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Monitoring Transparan</h3>
            <p class="text-sm text-gray-500">Penitip dapat memantau stok, penjualan, dan pendapatan secara real-time</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-6 text-center">
            <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl">💰</span>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Penarikan Mudah</h3>
            <p class="text-sm text-gray-500">Sistem perhitungan komisi otomatis dan penarikan hasil penjualan yang mudah</p>
        </div>
    </div>
</div>
@endsection
