
@extends('layouts.app')

@section('content')
    <!-- HERO SECTION -->
    <section class="relative h-[600px] flex items-center justify-center" style="background-image: url('https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?q=80&w=2071&auto=format&fit=crop'); background-size: cover; background-position: center;">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto mt-10">
            <span class="inline-block bg-white/20 text-white px-4 py-1.5 rounded-full text-sm font-medium mb-6 backdrop-blur-sm">
                <i class="fa-solid fa-mountain mr-2"></i>Taman Nasional Gunung Rinjani
            </span>
            <h1 class="text-4xl md:text-6xl font-serif font-bold text-white mb-6 leading-tight">
                Jelajahi Puncak Rinjani dengan <br> Aman & Nyaman
            </h1>
            <p class="text-lg text-gray-200 mb-8 max-w-2xl mx-auto">
                Pesan pemandu lokal & sewa alat outdoor di pos Sembalun, Senaru, dan Torean.
            </p>
        </div>

        <!-- FORM PENCARIAN -->
        <div class="absolute -bottom-24 left-1/2 transform -translate-x-1/2 w-[90%] max-w-5xl bg-white rounded-2xl shadow-xl p-6 z-20">
            <form action="{{ route('guide') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Pos Keberangkatan</label>
                        <div class="relative">
                            <i class="fa-solid fa-location-dot absolute left-3 top-3 text-gray-400"></i>
                            <select class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white">
                                <option>Sembalun (Padang Savana & Puncak)</option>
                                <option>Senaru (Hutan Tropis & Danau)</option>
                                <option>Torean (Danau & Savana)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Tanggal Mulai</label>
                        <input type="date" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Tanggal Selesai</label>
                        <input type="date" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm">
                    </div>
                </div>
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mt-6">
                    <div class="flex items-center gap-6 text-sm text-gray-700">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" checked class="w-4 h-4 text-brand-green rounded">
                            Cari Pemandu
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" checked class="w-4 h-4 text-brand-green rounded">
                            Sewa Alat
                        </label>
                    </div>
                    <button type="submit" class="bg-brand-orange text-white px-8 py-3 rounded-lg font-semibold hover:bg-orange-600 transition w-full md:w-auto flex items-center justify-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i> Cari Sekarang
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- JALUR PENDAKIAN -->
    <section class="pt-40 pb-20 px-4 max-w-7xl mx-auto">
        <div class="mt-12 text-center">
            <a href="{{ route('jalur-pendakian') }}" class="inline-block border border-gray-300 text-brand-dark px-8 py-3 rounded-lg font-semibold hover:bg-gray-50 transition">
                Lihat Semua Jalur <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>

    <!-- PEMANDU TERVERIFIKASI -->
    <section class="bg-white py-20 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-end mb-10">
                <div>
                    <h2 class="text-3xl font-serif font-bold text-brand-dark mb-2">Pemandu Terverifikasi</h2>
                    <p class="text-gray-500">Pemandu berlisensi resmi APGDI Lingkar Rinjani.</p>
                </div>
                <a href="{{ route('guide') }}" class="text-brand-orange font-semibold hover:underline hidden md:block">
                    Lihat Semua Pemandu <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($pemanduUnggulan as $pemandu)
                    <article class="bg-white rounded-2xl border border-gray-200 p-6 flex flex-col kartu-modern">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-xl font-bold flex-shrink-0">
                                {{ $pemandu->inisial() }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-lg text-brand-dark truncate">
                                    {{ $pemandu->user->nama ?? 'Pemandu' }}
                                    <i class="fa-solid fa-circle-check text-blue-500 text-sm"></i>
                                </h3>
                                <p class="text-xs text-gray-500 truncate">
                                    {{ $pemandu->nomor_lisensi ? 'Lisensi '.$pemandu->nomor_lisensi : 'Pemandu lokal' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-1 mb-3">
                            @foreach ($pemandu->ruteList() as $rute)
                                <span class="bg-green-50 text-green-700 text-[11px] font-semibold px-2 py-1 rounded">
                                    {{ $rute }}
                                </span>
                            @endforeach
                        </div>

                        <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                            {{ $pemandu->bio ?: 'Pemandu lokal berpengalaman di kawasan Taman Nasional Gunung Rinjani.' }}
                        </p>

                        <div class="mt-auto border-t border-gray-100 pt-4 flex justify-between items-center">
                            <div>
                                <p class="text-xs text-gray-500">Mulai dari</p>
                                <p class="font-bold text-brand-orange">
                                    {{ \Modules\Guide\Support\Formatter::rupiah($pemandu->tarif_harian) }}
                                    <span class="text-sm text-gray-500 font-normal">/hari</span>
                                </p>
                            </div>
                            <a href="{{ route('guide.detail', $pemandu) }}" class="bg-brand-orange text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-orange-600 transition">
                                Lihat Detail
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 bg-white border border-gray-200 rounded-2xl p-10 text-center">
                        <i class="fa-solid fa-person-hiking text-4xl text-gray-300 mb-3"></i>
                        <h3 class="font-bold text-brand-dark mb-2">Belum Ada Pemandu</h3>
                        <p class="text-sm text-gray-500">Pemandu terverifikasi akan ditampilkan di sini.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8 md:hidden text-center">
                <a href="{{ route('guide') }}" class="text-brand-orange font-semibold hover:underline">
                    Lihat Semua Pemandu <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ALAT OUTDOOR POPULER -->
    <section class="py-20 px-4 max-w-7xl mx-auto">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-3xl font-serif font-bold text-brand-dark mb-2">Alat Outdoor Populer</h2>
                <p class="text-gray-500">Alat berkualitas dari toko rental terpercaya.</p>
            </div>
            <a href="{{ route('rental') }}" class="text-brand-orange font-semibold hover:underline hidden md:block">
                Lihat Semua Alat <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($alatUnggulan as $item)
                @php
                    $detailUrl = route('rental.detail', $item);
                @endphp

                <article class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
                    <a href="{{ $detailUrl }}" class="relative block h-52 overflow-hidden">
                        <img src="{{ $item->fotoUtama() }}" alt="{{ $item->nama }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">

                        <span class="absolute top-3 left-3 bg-white/95 text-brand-dark text-[11px] font-bold px-2.5 py-1 rounded-full">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ $item->pos ?? $item->toko?->nama_toko }}
                        </span>
                    </a>

                    <div class="p-5 flex flex-col flex-grow">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-semibold text-brand-dark">
                                {{ $item->toko?->nama_toko ?? 'Mitra Rental' }}
                            </span>
                            <span class="text-green-700 font-semibold bg-green-50 px-2 py-0.5 rounded-full">
                                <i class="fa-solid fa-circle-check"></i> Terverifikasi
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-brand-dark mt-2">
                            <a href="{{ $detailUrl }}" class="hover:text-brand-orange transition">
                                {{ $item->nama }}
                            </a>
                        </h3>

                        <p class="text-sm text-gray-500 mt-1 flex-grow line-clamp-2">
                            {{ $item->deskripsi }}
                        </p>

                        <div class="flex items-end justify-between gap-2 mt-5 pt-4 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold tracking-wider text-gray-400">TARIF SEWA</p>
                                <p class="font-bold text-brand-orange">
                                    {{ \Modules\Rental\Support\Rupiah::format($item->tarif_harian) }}
                                    <span class="text-xs text-gray-500 font-normal">/hari</span>
                                </p>
                            </div>
                            <a href="{{ $detailUrl }}" class="bg-brand-orange text-white px-3 py-2 rounded-lg text-xs font-semibold hover:bg-orange-600 transition">
                                <i class="fa-solid fa-tent mr-1"></i> Sewa Alat
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="md:col-span-2 lg:col-span-4 bg-white border border-gray-200 rounded-2xl p-10 text-center">
                    <i class="fa-solid fa-tent text-4xl text-gray-300 mb-3"></i>
                    <h3 class="font-bold text-brand-dark mb-2">Belum Ada Alat Tersedia</h3>
                    <p class="text-sm text-gray-500">Perlengkapan dari mitra rental akan ditampilkan di sini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8 text-center md:hidden">
            <a href="{{ route('rental') }}" class="text-brand-orange font-semibold hover:underline">
                Lihat Semua Alat <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-20 px-4 max-w-3xl mx-auto" x-data="{ activeFaq: null }">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-serif font-bold text-brand-dark mb-4">Pertanyaan Umum</h2>
            <p class="text-gray-500">Jawaban cepat untuk pertanyaan yang sering diajukan seputar pemesanan & layanan.</p>
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full px-6 py-4 text-left font-semibold text-brand-dark flex justify-between items-center focus:outline-none">
                    Berapa komisi platform?
                    <i class="fa-solid fa-chevron-down text-gray-400 transition-transform" :class="activeFaq === 1 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="activeFaq === 1" x-collapse class="px-6 pb-4 text-gray-600 text-sm border-t pt-4" style="display: none;">
                    Komisi 10% per transaksi berhasil. Tidak ada biaya pendaftaran.
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full px-6 py-4 text-left font-semibold text-brand-dark flex justify-between items-center focus:outline-none">
                    Bagaimana cara membayar?
                    <i class="fa-solid fa-chevron-down text-gray-400 transition-transform" :class="activeFaq === 2 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="activeFaq === 2" x-collapse class="px-6 pb-4 text-gray-600 text-sm border-t pt-4" style="display: none;">
                    Pembayaran melalui transfer bank, e-wallet, atau QRIS.
                </div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('faq') }}" class="inline-block border border-gray-300 text-brand-dark px-6 py-2.5 rounded-lg font-semibold hover:bg-gray-50 transition">
                Lihat Semua FAQ
            </a>
        </div>
    </section>

    <!-- CTA BAWAH -->
    <section class="px-4 pb-20">
        <div class="max-w-5xl mx-auto bg-brand-dark rounded-3xl p-12 text-center relative overflow-hidden">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-white mb-4 relative z-10">Siap Mendaki Rinjani?</h2>
            <p class="text-gray-300 mb-8 relative z-10 max-w-xl mx-auto">
                Pesan pemandu lokal bersertifikat dan sewa alat selengkapnya untuk memastikan kelancaran dan keselamatan ekspedisimu.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4 relative z-10">
                <a href="{{ route('guide') }}" class="bg-brand-orange text-white px-8 py-3 rounded-lg font-semibold hover:bg-orange-600 transition">Cari Pemandu</a>
                <a href="{{ route('rental') }}" class="bg-white text-brand-dark px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">Sewa Alat</a>
            </div>
        </div>
    </section>
@endsection
