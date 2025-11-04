@extends('layouts.master')

@section('content')
@include('mahasiswa.sidebar')

<div class="flex min-h-screen bg-gradient-to-br from-blue-50 to-white">
    <div class="w-20 lg:w-64"></div>

    <div class="flex-1 p-4 lg:p-6">
         <div class="bg-white rounded-3xl shadow-lg p-6 mb-8 border-2 border-blue-100">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-center md:text-left">
                    <p class="text-2xl lg:text-3xl font-semibold text-gray-800">
                        <span class="text-blue-600">{{ Auth::user()->name }}</span>
                    </p>
                </div>
                <div class="w-24 h-24 lg:w-32 lg:h-32 rounded-full border-4 border-blue-400 overflow-hidden shadow-xl">
                    <img class="w-full h-full object-cover" src="{{ asset('uploads/swafoto') . '/' . auth()->user()->swafoto }}" alt="Profile Photo">
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div>
                <h2 class="text-2xl lg:text-3xl font-bold text-blue-700 mb-6 flex items-center gap-3">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                    </svg>
                    List Makanan Gratis
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    @php
                        $donation = App\Models\Donation::where('status', 'Terverifikasi')
                                    ->where('jumlah_konsumsi', '>', 0)
                                    ->whereHas('Tiket', function ($query) {
                                        $query->where('status', 'Terverifikasi');
                                    })
                                    ->get();
                    @endphp

                    @foreach ($donation as $d)
                        @php
                            $donationTime = App\Models\DonationTime::where('donation_id', $d->id)->first();
                        @endphp

                        <div class="modal fade" id="modal-{{ $d->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content rounded-3xl border-2 border-blue-200 overflow-hidden">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                                        <h5 class="text-xl font-bold text-white">Detail Makanan Gratis</h5>
                                        <button type="button" class="absolute top-4 right-4 text-white hover:text-gray-200" data-bs-dismiss="modal">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="bg-white p-6">
                                        <div class="text-center mb-4">
                                            <img class="w-full rounded-2xl shadow-lg mb-4" style="max-height: 250px; object-fit: cover;" src="{{ asset('uploads/gambar_konsumsi') . '/' . $d->gambar_konsumsi }}" alt="">
                                            <div class="space-y-3 text-left">
                                                <div class="flex items-center gap-3 text-gray-700">
                                                    <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>{{ $d->lokasi }}</span>
                                                </div>
                                                <div class="flex items-center gap-3 text-gray-700">
                                                    <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>{{ $donationTime->from_time }} - {{ $donationTime->to_time }}, {{ $donationTime->date }}</span>
                                                </div>
                                                <div class="flex items-center gap-3 text-gray-700">
                                                    <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                                    </svg>
                                                    <span>Tersedia untuk <strong class="text-blue-600">{{ $d->jumlah_konsumsi }}</strong> orang</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                                        <button class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md" data-bs-toggle="modal" data-bs-target="#modal-eticket-{{ $d->id }}">
                                            Claim E-Ticket
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modal-eticket-{{ $d->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content rounded-3xl border-2 border-blue-200 overflow-hidden">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                                        <h5 class="text-xl font-bold text-white">Quiz</h5>
                                        <button type="button" class="absolute top-4 right-4 text-white hover:text-gray-200" data-bs-dismiss="modal">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="bg-white p-6 space-y-6">
                                        <div>
                                            <label class="block font-semibold text-gray-800 mb-3">1. Ada berapa fakultas di universitas negeri malang?</label>
                                            <div class="grid grid-cols-2 gap-3">
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group1-{{ $d->id }}" id="option1-{{ $d->id }}">
                                                    <span>7</span>
                                                </label>
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group1-{{ $d->id }}" id="option2-{{ $d->id }}">
                                                    <span>10</span>
                                                </label>
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group1-{{ $d->id }}" id="option3-{{ $d->id }}">
                                                    <span>11</span>
                                                </label>
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group1-{{ $d->id }}" id="option4-{{ $d->id }}">
                                                    <span>9</span>
                                                </label>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block font-semibold text-gray-800 mb-3">2. Kapan didirikan nya universitas negeri malang?</label>
                                            <div class="grid grid-cols-2 gap-3">
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group2-{{ $d->id }}" id="option5-{{ $d->id }}">
                                                    <span class="text-sm">Oktober 18, 1954</span>
                                                </label>
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group2-{{ $d->id }}" id="option6-{{ $d->id }}">
                                                    <span class="text-sm">Juli 19, 1960</span>
                                                </label>
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group2-{{ $d->id }}" id="option7-{{ $d->id }}">
                                                    <span class="text-sm">Mei 01, 1980</span>
                                                </label>
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group2-{{ $d->id }}" id="option8-{{ $d->id }}">
                                                    <span class="text-sm">Januari 09, 1940</span>
                                                </label>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block font-semibold text-gray-800 mb-3">3. Gedung tertinggi di universitas negeri malang dibawah ini adalah?</label>
                                            <div class="grid grid-cols-2 gap-3">
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group3-{{ $d->id }}" id="option9-{{ $d->id }}">
                                                    <span class="text-sm">GKB A20, A19</span>
                                                </label>
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group3-{{ $d->id }}" id="option10-{{ $d->id }}">
                                                    <span>B12</span>
                                                </label>
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group3-{{ $d->id }}" id="option11-{{ $d->id }}">
                                                    <span>B11</span>
                                                </label>
                                                <label class="flex items-center p-3 border-2 border-blue-200 rounded-lg hover:bg-blue-50 cursor-pointer transition-colors">
                                                    <input class="mr-3 w-4 h-4 text-blue-600" type="radio" name="group3-{{ $d->id }}" id="option12-{{ $d->id }}">
                                                    <span class="text-sm">Gedung FIK</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                                        <form action="{{ Route('claimTiket', $d->id) }}" method="POST">
                                            @csrf
                                            @method('post')
                                            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">
                                                Submit
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-blue-100 hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-pointer" data-bs-toggle="modal" data-bs-target="#modal-{{ $d->id }}">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-3">
                                <h6 class="text-white font-bold text-lg truncate">{{ $d->judul }}</h6>
                            </div>
                            <div class="p-4">
                                <div class="mb-4 rounded-xl overflow-hidden">
                                    <img class="w-full h-48 object-cover" src="{{ asset('uploads/gambar_konsumsi') . '/' . $d->gambar_konsumsi }}" alt="">
                                </div>
                                <div class="space-y-2">
                                    <div class="flex items-start gap-2 text-gray-700">
                                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-sm truncate">{{ $d->lokasi }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-sm">{{ $donationTime->from_time }} - {{ $donationTime->to_time }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                        </svg>
                                        <span class="text-sm">Tersedia <strong class="text-blue-600">{{ $d->jumlah_konsumsi }}</strong> orang</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-center items-center gap-2 mb-8">
                    <a href="#" class="p-3 bg-white border-2 border-blue-300 rounded-lg hover:bg-blue-50 transition-colors">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <a href="#" class="px-5 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-lg shadow-md">1</a>
                    <a href="#" class="p-3 bg-white border-2 border-blue-300 rounded-lg hover:bg-blue-50 transition-colors">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div>
                <h2 class="text-2xl lg:text-3xl font-bold text-blue-700 mb-6 flex items-center gap-3">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 100 4v2a2 2 0 01-2 2H4a2 2 0 01-2-2v-2a2 2 0 100-4V6a2 2 0 00-2-2H5z"/>
                    </svg>
                    Tiket Anda
                </h2>

                @php
                    $ticket_user = App\Models\TiketUser::where('user_id', auth()->user()->id)
                        ->where('claimed_food', 0)->get();
                @endphp

                @if($ticket_user->count() == 0)
                    <div class="bg-white rounded-3xl shadow-lg p-12 mb-8 border-2 border-blue-100 text-center">
                        <div class="max-w-md mx-auto">
                            <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center">
                                <svg class="w-16 h-16 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">Kamu Belum Mengambil Tiket</h3>
                            <p class="text-gray-600 mb-6">
                                Yuk ambil tiket makanan gratis! Pilih makanan yang kamu suka dari daftar di atas dan claim e-ticket nya.
                            </p>
                            <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">
                                Lihat Daftar Makanan
                            </button>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        @foreach ($ticket_user as $d)
                            @php
                                $donation = App\Models\Donation::where('id', $d->donation_id)->first();
                                $donationTime = App\Models\DonationTime::where('donation_id', $d->donation_id)->first();
                            @endphp

                            {{-- ADDED CHECK: Only show ticket if the associated donation and time slot exist --}}
                            @if ($donation && $donationTime)
                                <div class="modal fade" id="modal-ticket-{{ $d->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-3xl border-2 border-blue-200 overflow-hidden bg-gradient-to-br from-blue-50 to-white">
                                            <div class="p-6 text-center">
                                                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-blue-400 bg-clip-text text-transparent mb-6">EATERY UM</h1>
                                                <div class="bg-white p-4 rounded-2xl shadow-lg mb-6">
                                                <center>
 <div id="qr-code" name="qr-{{ $d->id }}"></div>
                                                    <input type="hidden" id="token-qr-ipt" value="{{ $d->token }}">

                                                </center>
                                                                                                   </div>
                                                <div class="space-y-3 text-left">
                                                    <div class="flex items-center gap-3 text-gray-700">
                                                        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                                        </svg>
                                                        <span>{{ $donation->lokasi }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-3 text-gray-700">
                                                        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                        </svg>
                                                        <span>{{ $donationTime->from_time }} - {{ $donationTime->to_time }}, {{ $donationTime->date }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-3 text-gray-700">
                                                        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                                        </svg>
                                                        <span>Tersedia untuk <strong class="text-blue-600">{{ $donation->jumlah_konsumsi }}</strong> orang</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                                                <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors" data-bs-dismiss="modal">Keluar</button>
                                                <button type="button" class="px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md" data-bs-toggle="modal" data-bs-target="#modal-ticket-full-{{ $d->id }}">Full screen</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="modal-ticket-full-{{ $d->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-fullscreen">
                                        <div class="modal-content bg-gradient-to-br from-blue-50 to-white">
                                            <div class="modal-body flex flex-col lg:flex-row justify-around items-center p-6 lg:p-12">
                                                <div class="text-center mb-8 lg:mb-0">
                                                    <h1 class="text-4xl lg:text-5xl font-bold text-gray-800 mb-4">EATERY UM</h1>
                                                    <h3 class="px-8 py-4 mb-6 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-2xl font-bold rounded-2xl shadow-lg">{{ auth()->user()->name }}</h3>
                                                    <div class="bg-white p-6 rounded-3xl shadow-2xl">
                                                        <div id="qr-code-full-{{ $d->id }}"></div>
                                                    </div>
                                                </div>
                                                <div class="text-center lg:w-2/5 p-8 rounded-3xl bg-white shadow-2xl border-2 border-blue-200">
                                                    <div class="w-32 h-32 mx-auto mb-6 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center border-4 border-blue-400">
                                                        <img class="w-24 h-24" src="{{ asset('assets/img/LOGO EATERY.png') }}" alt="">
                                                    </div>
                                                    <h2 class="text-3xl font-bold text-gray-800 mb-6">{{ $donation->judul }}</h2>
                                                    <div class="space-y-3 text-gray-700">
                                                        <h5 class="text-xl font-semibold">{{ $donation->lokasi }}</h5>
                                                        <h5 class="text-xl font-semibold">{{ $donationTime->from_time }} - {{ $donationTime->to_time }}</h5>
                                                        <h5 class="text-xl font-semibold text-blue-600">Tersedia untuk {{ $donation->jumlah_konsumsi }} orang</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-blue-100 hover:shadow-2xl transition-all duration-300">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-3">
                                        <h6 class="text-white font-bold text-lg truncate">{{ $donation->judul }}</h6>
                                    </div>
                                    <div class="p-4">
                                        <div class="mb-4 rounded-xl overflow-hidden">
                                            <img class="w-full h-48 object-cover" src="{{ asset('uploads/gambar_konsumsi') . '/' . $donation->gambar_konsumsi }}" alt="">
                                        </div>
                                        <div class="space-y-2 mb-4">
                                            <div class="flex items-start gap-2 text-gray-700">
                                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                                </svg>
                                                <span class="text-sm truncate">{{ $donation->lokasi }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-gray-700">
                                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                </svg>
                                                <span class="text-sm">{{ $donationTime->from_time }} - {{ $donationTime->to_time }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-gray-700">
                                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                                </svg>
                                                <span class="text-sm">Tersedia <strong class="text-blue-600">{{ $donation->jumlah_konsumsi }}</strong> orang</span>
                                            </div>
                                        </div>
                                        <button class="w-full py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all shadow-md" data-bs-toggle="modal" data-bs-target="#modal-ticket-{{ $d->id }}">
                                            Lihat Tiket
                                        </button>
                                    </div>
                                </div>
                            @endif {{-- END OF ADDED CHECK --}}
                        @endforeach
                    </div>

                    <div class="flex justify-center items-center gap-2 mb-8">
                        <a href="#" class="p-3 bg-white border-2 border-blue-300 rounded-lg hover:bg-blue-50 transition-colors">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <a href="#" class="px-5 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-lg shadow-md">1</a>
                        <a href="#" class="p-3 bg-white border-2 border-blue-300 rounded-lg hover:bg-blue-50 transition-colors">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
// QR Code generation script here
</script>
@endsection
