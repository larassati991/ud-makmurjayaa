@extends('layouts.app')

@section('title', 'Beranda - UD Makmur Jaya Daging')

@section('content')
<!-- Hero -->
<section class="relative w-full" style="min-height: 550px;">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://tokodagingkita.com/wp-content/uploads/2025/08/image-10-1.webp');"></div>
    <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(75,13,20,0.75) 0%, rgba(0,0,0,0.35) 60%);"></div>

    <div class="relative container mx-auto px-4 py-28 h-full flex items-center">
        <div class="max-w-2xl text-white">
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">Siap Suplai Daging ke Seluruh Nusantara</h1>
            <p class="mt-4 text-lg opacity-90">3000+ Mitra Aktif dari toko ritel, reseler, restoran, SPPG dll.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4">
                <a href="#products" class="inline-flex items-center gap-2 px-5 py-3 bg-amber-600 text-white rounded shadow">Cek Katalog Produk</a>
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-3 bg-white text-green-700 rounded shadow">Konsultasi Via WA</a>
            </div>
        </div>
    </div>
</section>

<!-- Komitmen -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-[#5a1f24] mb-4">Komitmen Kami untuk Bisnis HORECA</h2>
            <p class="text-lg text-gray-700 max-w-3xl mx-auto">Berkomitmen menjadi supplier daging terbaik bisnis kuliner Indonesia.</p>
            <p class="text-base text-gray-600 mt-2">UD MAKMUR JAYA DAGING menyediakan berbagai pilihan daging lokal dan impor.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-white rounded-lg p-8 shadow-md hover:shadow-lg transition">
                <div class="w-16 h-16 bg-[#5a1f24] rounded-lg flex items-center justify-center mb-6">
                    <span class="text-3xl text-white">✓</span>
                </div>
                <h3 class="text-xl font-bold text-[#5a1f24] mb-3">Halal Bersertifikat</h3>
                <p class="text-gray-600">Diproses sesuai syariat Islam dan telah memiliki sertifikasi halal resmi.</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-lg p-8 shadow-md hover:shadow-lg transition">
                <div class="w-16 h-16 bg-[#5a1f24] rounded-lg flex items-center justify-center mb-6">
                    <span class="text-3xl text-white">✓</span>
                </div>
                <h3 class="text-xl font-bold text-[#5a1f24] mb-3">Standar Higienis</h3>
                <p class="text-gray-600">Menjaga kualitas dan higienitas produk daging hingga sampai ke tangan Mitra.</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-lg p-8 shadow-md hover:shadow-lg transition">
                <div class="w-16 h-16 bg-[#5a1f24] rounded-lg flex items-center justify-center mb-6">
                    <span class="text-3xl text-white">✓</span>
                </div>
                <h3 class="text-xl font-bold text-[#5a1f24] mb-3">Cold Supply Chain</h3>
                <p class="text-gray-600">Solusi dapur skala besar dengan sistem distribusi cold chain yang optimal.</p>
            </div>
        </div>
    </div>
</section>

<!-- Partners -->
<section class="container mx-auto px-4 py-10">
    <h3 class="text-xl font-semibold text-green-800 mb-4">Dipercaya beberapa mitra aktif</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
        @foreach($partners as $p)
            <div class="bg-green-50 border border-green-200 rounded p-4 text-center">
                <div class="text-sm font-medium text-green-700">{{ $p }}</div>
            </div>
        @endforeach
    </div>
</section>

<!-- Categories -->
<section id="categories" class="bg-gray-50 py-8 border-t border-b">
    <div class="container mx-auto px-4">
        <h3 class="text-xl font-semibold text-green-800 mb-4">Kategori Produk</h3>
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $cat)
                <button class="px-4 py-2 bg-white border border-green-300 rounded text-green-700 shadow-sm hover:shadow-md">{{ $cat['name'] }}</button>
            @endforeach
        </div>
    </div>
</section>

<!-- Products -->
<section id="products" class="container mx-auto px-4 py-12">
    <h3 class="text-2xl font-semibold text-green-800 mb-6">Produk UD Makmur Jaya Daging</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $p)
            <div class="bg-white rounded shadow overflow-hidden hover:shadow-lg transition">
                <img src="{{ $p['image'] }}" alt="{{ $p['title'] }}" class="w-full h-48 object-cover">
                <div class="p-4">
                    <div class="font-semibold text-gray-800">{{ $p['title'] }}</div>
                    <div class="text-green-700 font-bold mt-2">{{ $p['price'] }}</div>
                    <div class="mt-4 flex gap-2">
                        <a href="#" class="flex-1 px-3 py-2 bg-green-600 text-white rounded text-center hover:bg-green-700">Beli</a>
                        <a href="#" class="flex-1 px-3 py-2 border border-green-600 text-green-600 rounded text-center hover:bg-green-50">Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Testimonials -->
<section class="bg-white py-12 border-t border-b">
    <div class="container mx-auto px-4">
        <h3 class="text-2xl font-semibold text-green-800">Apa kata klien kami?</h3>
        <p class="text-gray-600 mt-1">Cerita nyata dari pemilik usaha seperti anda</p>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-4 border rounded">
                <div class="font-medium">Restoran Ayam Goreng</div>
                <div class="text-sm text-gray-600 mt-2">"Kualitas daging selalu konsisten, pengiriman tepat waktu, dan layanan support yang responsif."</div>
            </div>
            <div class="p-4 border rounded">
                <div class="font-medium">Catering Nusantara</div>
                <div class="text-sm text-gray-600 mt-2">"Pilihan produk lengkap mulai dari sapi hingga kambing. Harga kompetitif untuk volume besar."</div>
            </div>
            <div class="p-4 border rounded">
                <div class="font-medium">Warung Makan Rakyat</div>
                <div class="text-sm text-gray-600 mt-2">"Membantu skala usaha kuliner kami dengan pasokan stabil dan variasi produk yang luas."</div>
            </div>
        </div>
    </div>
</section>

<!-- Footer / Contact points -->
<footer class="bg-white py-10">
    <div class="container mx-auto px-4 grid md:grid-cols-3 gap-8">
        <div>
            <h4 class="font-semibold text-green-800">Prakata - toko ud makmur jaya daging</h4>
            <p class="text-gray-600 mt-2">Kami siap bantu:</p>
            <ul class="mt-3 space-y-2 text-gray-700">
                @foreach($contactPoints as $c)
                    <li>• {{ $c }}</li>
                @endforeach
            </ul>
        </div>

        <div>
            <h4 class="font-semibold text-green-800">Layanan Customer</h4>
            <p class="mt-2 text-gray-700">Nomor HP: <strong>0812-xxxx-xxxx</strong></p>
            <p class="mt-1 text-gray-700">Nomor HP: <strong>0813-xxxx-xxxx</strong></p>
            <p class="mt-3 text-gray-600 text-sm">Jam operasional: 08:00 - 17:00 (Senin-Sabtu)</p>
        </div>

        <div>
            <h4 class="font-semibold text-green-800">Alamat & Maps</h4>
            <p class="mt-2 text-gray-700">Jalan Contoh No.1</p>
            <p class="text-gray-700">Kota/Kabupaten, Provinsi</p>
            <div class="mt-4">
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Hubungi via WhatsApp</a>
            </div>
        </div>
    </div>

    <div class="bg-green-600 text-white text-center text-sm py-4 mt-8">
        &copy; {{ date('Y') }} UD Makmur Jaya Daging. All rights reserved.
    </div>
</footer>
@endsection
