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
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a8 8 0 100 16 8 8 0 000-16zM8.5 7a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zm1 10a1 1 0 01-1-1v-4a1 1 0 112 0v4a1 1 0 01-1 1z" clip-rule="evenodd" fill-rule="evenodd"/>
                    </svg>
                    Daftar Donasi Anda
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">

                    {{-- 1. CARD TAMBAH DONASI (Warna Biru) --}}
                    <div class="bg-blue-500 text-white rounded-2xl shadow-lg overflow-hidden border-2 border-blue-700 hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-pointer flex items-center justify-center p-8 min-h-[300px]"
                         data-bs-toggle="modal"
                         data-bs-target="#tambah-bagikan">
                        <div class="text-center">
                            <svg class="w-32 h-32 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <h6 class="text-3xl font-bold mt-4">TAMBAH DONASI</h6>
                        </div>
                    </div>

                    {{-- 2. LOOPING DATA DONASI --}}
                    @foreach ($data_user as $data)
                    @php
                        $time = App\Models\DonationTime::where("donation_id", $data['id'])->first();
                        $reason = App\Models\DonationReason::where("donation_id", $data['id'])->first();
                    @endphp

                        {{-- Food Card (Tailwind Style) --}}
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-blue-100 hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-pointer"
                             data-bs-toggle="modal"
                             data-bs-target="#modal-{{ $data['id'] }}"
                             >
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-3">
                                <h6 class="text-white font-bold text-lg truncate">{{ $data['judul'] }}</h6>
                            </div>
                            <div class="p-4">
                                <div class="mb-4 rounded-xl overflow-hidden">
                                    <img class="w-full h-48 object-cover" src="{{asset("uploads/gambar_konsumsi/".$data['gambar_konsumsi'])}}" alt="">
                                </div>
                                <div class="space-y-2 mb-4">
                                    <div class="flex items-start gap-2 text-gray-700">
                                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="text-sm truncate">
                                            <strong>{{$data['lokasi'] == NULL ? "Belum di tentukan admin" : $data['lokasi'] }}</strong>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="text-sm">
                                            {{$time['from_time']}} - {{$time['to_time']}}, {{$time['date']}}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                                        </svg>
                                        <span class="text-sm">Tersedia <strong class="text-blue-600">{{$data['jumlah_konsumsi']}}</strong> orang</span>
                                    </div>
                                </div>

                                {{-- Status Verifikasi (Tailwind Style) --}}
                                @if ($data['status'] == 'Terverifikasi')
                                    <div class="w-full py-2 bg-green-500 text-white font-semibold rounded-xl text-center shadow-md">
                                        <i class="fa fa-check" aria-hidden="true"></i> Terverifikasi
                                    </div>
                                @elseif ($data['status'] == "pending")
                                    <div class="w-full py-2 bg-yellow-500 text-white font-semibold rounded-xl text-center shadow-md">
                                        <i class="fa fa-spinner" aria-hidden="true"></i> Proses
                                    </div>
                                @else
                                    <div class="w-full py-2 bg-red-600 text-white font-semibold rounded-xl text-center shadow-md">
                                        <i class="fa fa-times" aria-hidden="true"></i> Ditolak
                                    </div>
                                @endif
                            </div>
                        </div>

                    {{-- 3. MODAL DETAIL DONASI (ENHANCED) --}}
                    <div class="modal fade" id="modal-{{$data['id']}}" tabindex="-1" aria-labelledby="detailModalLabel{{$data['id']}}" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content rounded-3xl shadow-2xl border-4 border-blue-200 bg-white">
                                <div class="modal-header bg-blue-500 text-white border-b-0 rounded-t-3xl p-4">
                                    <h5 class="modal-title font-bold text-xl" id="detailModalLabel{{$data['id']}}">Detail Donasi: {{ $data['judul'] }}</h5>
                                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                                </div>
                                <div class="modal-body p-6">
                                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                        {{-- Kolom Kiri: Gambar dan Info Singkat --}}
                                        <div class="lg:col-span-1">
                                            <figure class="rounded-xl shadow-lg overflow-hidden border-2 border-gray-200 mb-4">
                                                <img class="w-full h-64 object-cover" src="{{asset("uploads/gambar_konsumsi/".$data['gambar_konsumsi'])}}" alt="Gambar Konsumsi">
                                            </figure>
                                            <div class="space-y-3 p-3 bg-blue-50 rounded-xl border border-blue-200">
                                                <div class="flex items-center text-gray-700">
                                                    <i class="fa fa-map-marker text-blue-500 mr-2" aria-hidden="true"></i>
                                                    <strong class="text-sm">{{$data['lokasi'] == NULL ? "Belum di tentukan admin" : $data['lokasi'] }}</strong>
                                                </div>
                                                <div class="flex items-center text-gray-700">
                                                    <i class="fa fa-clock-o text-blue-500 mr-2" aria-hidden="true"></i>
                                                    <span class="text-sm">{{$time['from_time']}} - {{$time['to_time']}}, {{$time['date']}}</span>
                                                </div>
                                                <div class="flex items-center text-gray-700">
                                                    <i class="fa fa-male text-blue-500 mr-2" aria-hidden="true"></i>
                                                    <span class="text-sm">Tersedia untuk <strong class="text-blue-600">{{$data['jumlah_konsumsi']}}</strong> orang</span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Kolom Kanan: Detail Lengkap --}}
                                        <div class="lg:col-span-2 space-y-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                {{-- Kiri Form Group --}}
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label class="font-semibold text-gray-700 block">Judul</label>
                                                        <input disabled value="{{$data['judul']}}" type="text" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full bg-gray-50">
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label class="font-semibold text-gray-700 block">Jenis Konsumsi</label>
                                                        <input type="text" disabled class="form-control shadow-sm border border-gray-300 p-2 rounded w-full bg-gray-50" value="{{$data['nama_konsumsi']}}">
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label class="font-semibold text-gray-700 block">Deskripsi Konsumsi</label>
                                                        <textarea disabled class="form-control shadow-sm border border-gray-300 p-2 rounded w-full bg-gray-50 min-h-[80px]">{{trim($data['deskripsi_konsumsi'])}}</textarea>
                                                    </div>
                                                </div>
                                                {{-- Kanan Form Group --}}
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label class="font-semibold text-gray-700 block">Alasan Membagi</label>
                                                        <input type="text" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full bg-gray-50" disabled value="{{$reason['reason']}}">
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label class="font-semibold text-gray-700 block">Deskripsi Alasan</label>
                                                        <textarea disabled class="form-control shadow-sm border border-gray-300 p-2 rounded w-full bg-gray-50 min-h-[80px]">{{trim($reason["reason_description"])}}</textarea>
                                                    </div>
                                                    @if ($reason['reason'] == 'Sponsor/Iklan')
                                                        <div class="form-group mb-3">
                                                            <label class="font-semibold text-gray-700 block">Nama Instansi/Sponsor</label>
                                                            <input type="text" disabled class="form-control shadow-sm border border-gray-300 p-2 rounded w-full bg-gray-50" value="{{$reason['sponsor_name']}}">
                                                        </div>
                                                        <div class="form-group mb-3">
                                                            <label class="font-semibold text-gray-700 block">Jelaskan Sponsor/Iklan</label>
                                                            <textarea disabled class="form-control shadow-sm border border-gray-300 p-2 rounded w-full bg-gray-50 min-h-[80px]">{{$reason["sponsor_description"]}}</textarea>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- Status & Footer --}}
                                            <div class="mt-6 border-t pt-4">
                                                <label class="font-semibold text-gray-700 block mb-2">Status Donasi</label>
                                                @if ($data['status'] == "pending")
                                                <span class="inline-block py-2 px-4 bg-yellow-500 text-white font-semibold rounded-lg shadow-md">
                                                    <i class="fa fa-spinner" aria-hidden="true"></i> Proses
                                                </span>
                                                @elseif ($data['status'] == "ditolak")
                                                <span class="inline-block py-2 px-4 bg-red-600 text-white font-semibold rounded-lg shadow-md">
                                                    <i class="fa fa-times" aria-hidden="true"></i> Ditolak
                                                </span>
                                                @else
                                                <span class="inline-block py-2 px-4 bg-green-500 text-white font-semibold rounded-lg shadow-md">
                                                    <i class="fa fa-check" aria-hidden="true"></i> Terverifikasi sejak {{$data["terverifikasi_waktu"]}}
                                                </span>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-gray-50 border-t-0 rounded-b-3xl p-4 flex justify-end">
                                    <button type="button" class="btn btn-secondary bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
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

{{-- MODAL TAMBAH DONASI (ENHANCED) --}}
<div class="modal fade" id="tambah-bagikan" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg modal-dialog-centered">
        <div class="modal-content rounded-3xl shadow-2xl border-4 border-blue-200 bg-white">
            <div class="modal-header bg-blue-500 text-white border-b-0 rounded-t-3xl p-4">
                <h5 class="modal-title font-bold text-xl" id="tambahModalLabel">Ajukan Donasi Baru</h5>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body p-6">
                <form enctype="multipart/form-data" action="{{Route("ajukanDonasi")}}" method="post" >
                    @csrf
                    @method("post")
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Kolom Kiri Form --}}
                        <div>
                            <div class="form-group mb-3">
                                <label for="judul" class="font-semibold text-gray-700 block">Judul</label>
                                <input name="judul" id="judul" placeholder="Masukkan judul..." type="text" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full">
                            </div>
                            <div class="form-group mb-3">
                                <label for="nama_konsumsi" class="font-semibold text-gray-700 block">Jenis Konsumsi</label>
                                <select name="nama_konsumsi" id="nama_konsumsi" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full">
                                    <option value="Nasi + Ayam/Ikan/Tempe (Lauk lainnya)">Nasi + Ayam/Ikan/Tempe (Lauk lainnya)</option>
                                    <option value="Mie goreng,gorengan">Mie goreng,gorengan</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="deskripsi_konsumsi" class="font-semibold text-gray-700 block">Deskripsi Detail Konsumsi</label>
                                <textarea name="deskripsi_konsumsi" id="deskripsi_konsumsi" placeholder="Jelaskan dengan detail" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full"></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label for="date" class="font-semibold text-gray-700 block">Tanggal Donasi</label>
                                <input name="date" id="date" type="date" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full">
                            </div>
                            <div class="form-group mb-3">
                                <label for="from_time" class="font-semibold text-gray-700 block">Waktu Mulai</label>
                                <input name="from_time" id="from_time" type="time" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full">
                                <label for="to_time" class="font-semibold text-gray-700 block mt-2">Waktu Selesai</label>
                                <input name="to_time" id="to_time" type="time" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full">
                            </div>
                        </div>

                        {{-- Kolom Kanan Form --}}
                        <div>
                            <div class="form-group mb-3">
                                <label for="jumlah_konsumsi" class="font-semibold text-gray-700 block">Jumlah Konsumsi</label>
                                <input name="jumlah_konsumsi" id="jumlah_konsumsi" placeholder="Jumlah porsi untuk berapa orang" type="number" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full">
                            </div>
                            <div class="form-group mb-3">
                                <label for="gambar_konsumsi" class="font-semibold text-gray-700 block">Gambar Konsumsi</label>
                                <input name="gambar_konsumsi" id="gambar_konsumsi" type="file" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full">
                            </div>
                            <div class="form-group mb-3">
                                <label for="alasan_membagi" class="font-semibold text-gray-700 block">Alasan Membagi Konsumsi</label>
                                <select name="reason" id="alasan_membagi" onchange="penjelasanSponsorIklan(this)" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full">
                                    <option value="Hanya ingin berbagi/personal">Hanya ingin berbagi / personal</option>
                                    <option value="Sponsor/Iklan">Sponsor / Iklan</option>
                                </select>
                            </div>
                            <div id="form-group-alasan-deskripsi" class="form-group mb-3" >
                                <label for="reason_description" class="font-semibold text-gray-700 block">Deskripsikan Alasan</label>
                                <textarea name="reason_description" id="reason_description" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full"></textarea>
                            </div>
                            <div id="form-group-nama-sponsor" class="form-group mb-3" style="display: none">
                                <label for="sponsor_name" class="font-semibold text-gray-700 block">Nama Instansi/Organisasi</label>
                                <input name="sponsor_name" id="sponsor_name" type="text" placeholder="nama sponsor/instansi" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full">
                            </div>
                            <div id="form-group-jelaskan-sponsor" class="form-group mb-3" style="display: none">
                                <label for="sponsor_description" class="font-semibold text-gray-700 block">Jelaskan Sponsor/Iklan</label>
                                <textarea name="sponsor_description" id="sponsor_description" class="form-control shadow-sm border border-gray-300 p-2 rounded w-full"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Disclaimer & Checkbox --}}
                    <div class="form-group mt-4 p-4 bg-red-50 border border-red-300 rounded-lg">
                        <label class="text-sm italic text-gray-800 block">
                            <strong>Pernyataan Tanggung Jawab:</strong> Tanggung jawab atas kesalahan terkait makanan dan acara akan ditanggung oleh pihak Personal/Instansi. Personal/Instansi juga telah membaca dan memahami kebijakan dari Eatery.
                        </label>
                        <div class="flex items-center mt-3">
                            <input id="check" class="form-check-input h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" type="checkbox">
                            <span class="ml-2 text-gray-700 font-semibold">Saya berjanji akan bertanggung jawab</span>
                        </div>
                        <strong class="text-sm mt-2 block">Jika belum, silahkan baca </strong><a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">kebijakan Aturan Selaku Penyumbang</a>
                    </div>

            </div>
            <div class="modal-footer bg-gray-50 border-t-0 rounded-b-3xl p-4 flex justify-end">
                <button type="button" class="btn btn-secondary bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition" data-bs-dismiss="modal">Batal</button>
                <button id="btn-submit" class="btn btn-secondary bg-blue-500 font-semibold py-2 px-4 ml-3 rounded-lg transition" type="submit" disabled="true" >Ajukan</button>
            </div>
            </form>

            {{-- JavaScript Modal Logic --}}
            <script>
                function penjelasanSponsorIklan(ipt) {
                    const formGroupAlasanDeskripsi = document.getElementById("form-group-alasan-deskripsi");
                    const jelaskanSponsor = document.getElementById("form-group-jelaskan-sponsor");
                    const namaSponsor = document.getElementById("form-group-nama-sponsor");

                    if(ipt.value === 'Sponsor/Iklan') {
                        jelaskanSponsor.style.display = "block";
                        namaSponsor.style.display = "block";
                        // Sembunyikan deskripsi alasan umum jika ada formulir terpisah untuk sponsor
                        // formGroupAlasanDeskripsi.style.display = "none";
                    } else {
                        jelaskanSponsor.style.display = "none";
                        namaSponsor.style.display = "none";
                        // Tampilkan kembali deskripsi alasan umum
                        // formGroupAlasanDeskripsi.style.display = "block";
                    }
                }

                // Checkbox enable/disable submit button
                document.getElementById("check").onchange = function() {
                    if(document.getElementById("check").checked) {
                        document.getElementById("btn-submit").disabled = false;
                        document.getElementById("btn-submit").classList.add('bg-blue-500', 'hover:bg-blue-600');
                        document.getElementById("btn-submit").classList.remove('bg-gray-400');
                    } else {
                        document.getElementById("btn-submit").disabled = true;
                        document.getElementById("btn-submit").classList.remove('bg-blue-500', 'hover:bg-blue-600');
                        document.getElementById("btn-submit").classList.add('bg-gray-400');
                    }
                };
            </script>
        </div>
    </div>
</div>

@endsection
