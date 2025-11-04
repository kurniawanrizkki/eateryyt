@extends('layouts.master')

@section('content')
{{-- Pastikan ini mengarah ke sidebar yang benar untuk donatur --}}
@include('donatur.sidebar')

{{-- Container Utama --}}
<div class="flex min-h-screen bg-gradient-to-br from-blue-50 to-white">
    <div class="w-20 lg:w-64"></div>

    <div class="flex-1 p-4 lg:p-6">

        {{-- Profile Header (Tailwind Style) --}}
        <div class="bg-white rounded-3xl shadow-xl p-6 mb-8 border-2 border-blue-100">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-center md:text-left">
                    <h1 class="text-3xl lg:text-4xl font-bold text-gray-800">
                      <span class="text-blue-600">{{Auth::user()->name}}</span>
                    </h1>
                    <p class="text-xl text-gray-500 mt-1">Scan QR Code</p>
                </div>
                {{-- Foto Profil --}}
                <div class="w-20 h-20 lg:w-24 lg:h-24 rounded-full border-4 border-blue-400 overflow-hidden shadow-xl">
                    <img class="w-full h-full object-cover" src="{{asset("uploads/swafoto"). '/' . auth()->user()->swafoto}}" alt="Profile Photo">
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div>
                <h2 class="text-2xl lg:text-3xl font-bold text-blue-700 mb-6 flex items-center gap-3">
                    <i class="fa fa-qrcode w-8 h-8" aria-hidden="true"></i>
                    Pilih Donasi yang Akan Di-Scan
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">

                    @php
                        $donation = App\Models\Donation::where("user_id", auth()->user()->id)->where("status", "Terverifikasi")->get();
                    @endphp

                    @foreach ($donation as $d)
                    @php
                        $donationTime = App\Models\DonationTime::where("donation_id", $d->id)->first();
                    @endphp

                        {{-- MODAL SCAN QR (ENHANCED) --}}
                        {{-- Menggunakan ID Modal Unik: modal-scan-qr-{{$d['id']}} --}}
                        <div class="modal fade" id="modal-scan-qr-{{$d['id']}}" tabindex="-1" aria-labelledby="scanQrModalLabel{{$d['id']}}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
                                <div class="modal-content rounded-3xl shadow-2xl border-4 border-blue-200 bg-white">
                                    <div class="modal-header bg-blue-500 text-white border-b-0 rounded-t-3xl p-4">
                                        <h5 class="modal-title font-bold text-xl" id="scanQrModalLabel{{$d['id']}}">Scan QR Code / Tiket: {{ $d['judul'] }}</h5>
                                        {{-- Melewatkan ID Donasi ke closeCamera() --}}
                                        <button onclick="closeCamera({{$d['id']}})" type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                                    </div>
                                    <div class="modal-body p-6">
                                        <div class="space-y-4">
                                            <p class="text-gray-700 font-semibold text-lg">Arahkan kamera ke QR Code Tiket Mahasiswa:</p>
                                            <div class="qr-video-container border-4 border-gray-300 rounded-xl overflow-hidden shadow-lg">
                                                {{-- ID Video Unik: qr-video-{{$d['id']}} --}}
                                                <video class="w-full h-72 object-cover" id="qr-video-{{$d['id']}}"></video>
                                            </div>

                                            <form id="after-scan-qr-{{$d['id']}}" action="{{Route("scanQR")}}" method="POST">
                                                @csrf
                                                @method("post")
                                                {{-- ID Input Unik: token-qr-ipt-{{$d['id']}} --}}
                                                <input type="hidden" name="token" id="token-qr-ipt-{{$d['id']}}" value="">
                                                <input type="hidden" name="donation_id" value="{{$d['id']}}">
                                            </form>

                                            <div class="alert alert-info bg-blue-100 text-blue-800 p-3 rounded-lg border border-blue-300 text-sm" role="alert">
                                                <i class="fa fa-info-circle mr-2" aria-hidden="true"></i>Pastikan pencahayaan cukup dan izinkan akses kamera untuk hasil scan terbaik.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-gray-50 border-t-0 rounded-b-3xl p-4 flex justify-end">
                                        {{-- Melewatkan ID Donasi ke closeCamera() --}}
                                        <button onclick="closeCamera({{$d['id']}})" type="button" class="btn btn-secondary bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition" data-bs-dismiss="modal">Tutup Kamera</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Food Card (Tailwind Style) --}}
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-blue-100 hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-pointer flex flex-col"
                             data-bs-toggle="modal"
                             {{-- Melewatkan ID Donasi ke clickScanQrModal() --}}
                             onclick="clickScanQrModal({{$d['id']}})"
                             data-bs-target="#modal-scan-qr-{{$d['id']}}">

                            {{-- Card Header --}}
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-3">
                                <h6 class="text-white font-bold text-lg truncate">{{ $d['judul'] }}</h6>
                            </div>

                            {{-- Card Body --}}
                            <div class="p-4 flex-1">
                                <div class="mb-4 rounded-xl overflow-hidden">
                                    <img class="w-full h-48 object-cover" src="{{asset("uploads/gambar_konsumsi"). '/' . $d['gambar_konsumsi']}}" alt="">
                                </div>
                                <div class="space-y-2 mb-4 text-gray-700">
                                    {{-- Location --}}
                                    <div class="flex items-start gap-2">
                                        <i class="fa fa-map-marker text-blue-500 flex-shrink-0 mt-1" aria-hidden="true"></i>
                                        <span class="text-sm truncate">{{$d['lokasi']}}</span>
                                    </div>
                                    {{-- Time --}}
                                    <div class="flex items-center gap-2">
                                        <i class="fa fa-clock-o text-blue-500 flex-shrink-0" aria-hidden="true"></i>
                                        <span class="text-sm">{{$donationTime->from_time}} - {{$donationTime->to_time}}, {{$donationTime->date}}</span>
                                    </div>
                                    {{-- Slot --}}
                                    <div class="flex items-center gap-2">
                                        <i class="fa fa-male text-blue-500 flex-shrink-0" aria-hidden="true"></i>
                                        <span class="text-sm">Tersedia untuk <strong class="text-blue-600">{{$d['jumlah_konsumsi']}}</strong> orang</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Card Footer (Button) --}}
                            <div class="p-4 pt-0">
                                <button class="w-full py-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-xl text-center shadow-md transition-colors">
                                    <i class="fa fa-qrcode" aria-hidden="true"></i> Scan QR Code Mahasiswa
                                </button>
                            </div>
                        </div>

                    @endforeach
                </div>

                {{-- Pagination (Tailwind Style) --}}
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
        </div>
    </div>
</div>
@endsection
