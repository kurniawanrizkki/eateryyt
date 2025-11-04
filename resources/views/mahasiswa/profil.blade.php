@extends('layouts.master')

@section("content")
@include('mahasiswa.sidebar')

<div class="flex min-h-screen bg-gradient-to-br from-blue-50 to-white">
    <!-- Sidebar Spacer -->
    <div class="w-20 lg:w-64"></div>

    <!-- Main Content -->
    <div class="flex-1 p-4 lg:p-6">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl lg:text-5xl font-bold bg-gradient-to-r from-blue-600 to-blue-400 bg-clip-text text-transparent">
                EATERY UM
            </h1>
        </div>

        <!-- Profile Header Card -->
        <div class="bg-white rounded-3xl shadow-lg p-6 mb-8 border-2 border-blue-100">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="relative">
                    <div class="w-32 h-32 lg:w-40 lg:h-40 rounded-full border-4 border-blue-400 overflow-hidden shadow-xl">
                        @if ($data_user->swafoto == NULL)
                            <div class="w-full h-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                                <svg class="w-16 h-16 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        @else
                            <img class="w-full h-full object-cover" src="{{asset("uploads/swafoto/$data_user->swafoto")}}" alt="Profile Photo">
                        @endif
                    </div>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">{{$data_user->name}}</h2>
                    <p class="text-gray-600 mb-4">{{$data_user->email}}</p>
                    @if ($data_user->swafoto == NULL)
                        <p class="text-red-500 text-sm mb-4"><i>Upload swafoto formal Anda</i></p>
                    @endif
                    <button class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md" data-bs-toggle="modal" data-bs-target="#upload-ubah-swafoto">
                        @if ($data_user->swafoto == NULL)
                            Upload Swafoto <span class="text-yellow-300">*</span>
                        @else
                            Ubah Swafoto
                        @endif
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Upload Swafoto -->
        <div class="modal fade" id="upload-ubah-swafoto" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-3xl border-2 border-blue-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                        <h5 class="text-xl font-bold text-white">Upload Swafoto</h5>
                        <button type="button" class="absolute top-4 right-4 text-white hover:text-gray-200" data-bs-dismiss="modal">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form action="{{Route("uploadSwafoto")}}" enctype="multipart/form-data" method="post">
                        @csrf
                        @method('post')
                        <div class="bg-white p-6">
                            <label class="block text-gray-700 font-semibold mb-2">Swafoto</label>
                            <input type="file" name="swafoto" class="w-full px-4 py-2 border-2 border-blue-200 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                            <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Profile Information Section -->
        <div class="mb-8">
            <h2 class="text-2xl lg:text-3xl font-bold text-blue-700 mb-6 flex items-center gap-3">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
                Profil
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column - Text Fields -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-blue-100 space-y-4">
                    <!-- Email -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-gray-700 font-semibold">Email</label>
                            <button class="text-sm text-blue-600 hover:text-blue-700 font-medium">Ubah</button>
                        </div>
                        <input type="text" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" disabled value="{{$data_user->email}}">
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-gray-700 font-semibold">Nama Lengkap</label>
                            <button class="text-sm text-blue-600 hover:text-blue-700 font-medium">Ubah</button>
                        </div>
                        <input type="text" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" disabled value="{{$data_user->name}}">
                    </div>

                    <!-- Nomor Telepon -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-gray-700 font-semibold">Nomor Telpon / Whatsapp</label>
                            <button class="text-sm text-blue-600 hover:text-blue-700 font-medium">Ubah</button>
                        </div>
                        <input type="text" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" disabled value="{{$data_user->nomor_telp}}">
                    </div>

                    <!-- NIM -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-gray-700 font-semibold">NIM</label>
                            <button class="text-sm text-blue-600 hover:text-blue-700 font-medium" data-bs-toggle="modal" data-bs-target="#upload-ubah-nim">
                                @if ($data_user['nim_nip'] == null)
                                    Tambahkan <span class="text-red-500">*</span>
                                @else
                                    Ubah
                                @endif
                            </button>
                        </div>
                        <input type="text" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" disabled value="{{$data_user['nim_nip']}}">
                    </div>

                    <!-- Total UKT -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-gray-700 font-semibold">Total UKT</label>
                            <button class="text-sm text-blue-600 hover:text-blue-700 font-medium" data-bs-toggle="modal" data-bs-target="#upload-ubah-ukt">
                                @if ($data_user['total_ukt'] == null)
                                    Tambahkan <span class="text-red-500">*</span>
                                @else
                                    Ubah
                                @endif
                            </button>
                        </div>
                        <input type="text" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" disabled value="{{$data_user['total_ukt']}}">
                    </div>
                </div>

                <!-- Right Column - Images -->
                <div class="space-y-6">
                    <!-- KTM Card -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-blue-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Foto Kartu Tanda Mahasiswa <span class="text-red-500">*</span></h3>
                            <button class="px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md" data-bs-toggle="modal" data-bs-target="#upload-ubah-ktp">
                                @if ($data_user->foto_ktp_ktm == NULL)
                                    Upload
                                @else
                                    Ubah
                                @endif
                            </button>
                        </div>
                        @if ($data_user->foto_ktp_ktm == NULL)
                            <div class="bg-gray-50 rounded-xl p-8 text-center border-2 border-dashed border-gray-300">
                                <svg class="w-16 h-16 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-red-500 text-sm"><i>Upload Foto KTM Anda</i></p>
                            </div>
                        @else
                            <div class="rounded-xl overflow-hidden shadow-md">
                                <img class="w-full object-cover" src="{{asset("uploads/ktp_ktm/$data_user->foto_ktp_ktm")}}" alt="KTM">
                            </div>
                        @endif
                    </div>

                    <!-- Slip Gaji Card -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-blue-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Foto Slip Gaji Orang Tua <span class="text-red-500">*</span></h3>
                            <button class="px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md" data-bs-toggle="modal" data-bs-target="#upload-ubah-slip-gaji">
                                @if ($data_user->foto_slip_gaji_orangtua == NULL)
                                    Upload
                                @else
                                    Ubah
                                @endif
                            </button>
                        </div>
                        @if ($data_user->foto_slip_gaji_orangtua == NULL)
                            <div class="bg-gray-50 rounded-xl p-8 text-center border-2 border-dashed border-gray-300">
                                <svg class="w-16 h-16 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-red-500 text-sm"><i>Upload Foto Slip Gaji</i></p>
                            </div>
                        @else
                            <div class="rounded-xl overflow-hidden shadow-md">
                                <img class="w-full object-cover" src="{{asset("uploads/foto_slip_gaji_orangtua/$data_user->foto_slip_gaji_orangtua")}}" alt="Slip Gaji">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Upload NIM -->
        <div class="modal fade" id="upload-ubah-nim" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-3xl border-2 border-blue-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                        <h5 class="text-xl font-bold text-white">Tambahkan NIM</h5>
                        <button type="button" class="absolute top-4 right-4 text-white hover:text-gray-200" data-bs-dismiss="modal">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form action="{{Route("tambahkanNim")}}" method="post">
                        @csrf
                        @method('post')
                        <div class="bg-white p-6">
                            <label class="block text-gray-700 font-semibold mb-2">NIM</label>
                            <input type="number" value="{{$data_user['nim_nip']}}" name="nim_nip" class="w-full px-4 py-2 border-2 border-blue-200 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                            <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">Tambahkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Upload UKT -->
        <div class="modal fade" id="upload-ubah-ukt" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-3xl border-2 border-blue-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                        <h5 class="text-xl font-bold text-white">Upload Total UKT</h5>
                        <button type="button" class="absolute top-4 right-4 text-white hover:text-gray-200" data-bs-dismiss="modal">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form action="{{Route("tambahkanUkt")}}" method="post">
                        @csrf
                        @method('post')
                        <div class="bg-white p-6">
                            <label class="block text-gray-700 font-semibold mb-2">Total UKT</label>
                            <input type="number" value="{{$data_user['total_ukt']}}" name="total_ukt" class="w-full px-4 py-2 border-2 border-blue-200 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                            <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">Tambahkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Upload KTM -->
        <div class="modal fade" id="upload-ubah-ktp" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-3xl border-2 border-blue-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                        <h5 class="text-xl font-bold text-white">Upload Foto KTM</h5>
                        <button type="button" class="absolute top-4 right-4 text-white hover:text-gray-200" data-bs-dismiss="modal">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form action="{{Route("uploadKtpKtm")}}" enctype="multipart/form-data" method="post">
                        @csrf
                        @method('post')
                        <div class="bg-white p-6">
                            <label class="block text-gray-700 font-semibold mb-2">Foto KTM</label>
                            <input type="file" name="foto_ktp_ktm" class="w-full px-4 py-2 border-2 border-blue-200 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                            <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Upload Slip Gaji -->
        <div class="modal fade" id="upload-ubah-slip-gaji" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-3xl border-2 border-blue-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                        <h5 class="text-xl font-bold text-white">Upload Slip Gaji</h5>
                        <button type="button" class="absolute top-4 right-4 text-white hover:text-gray-200" data-bs-dismiss="modal">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <form action="{{Route("uploadSlipGaji")}}" enctype="multipart/form-data" method="post">
                        @csrf
                        @method('post')
                        <div class="bg-white p-6">
                            <label class="block text-gray-700 font-semibold mb-2">Foto Slip Gaji Orangtua</label>
                            <input type="file" name="foto_slip_gaji_orangtua" class="w-full px-4 py-2 border-2 border-blue-200 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                            <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Settings Section -->
        <div class="mb-8">
            <h2 class="text-2xl lg:text-3xl font-bold text-blue-700 mb-6 flex items-center gap-3">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                </svg>
                Pengaturan
            </h2>

            <div class="bg-white rounded-2xl shadow-lg border-2 border-blue-100 overflow-hidden">
                <button onclick="openPopup1()" class="w-full px-6 py-4 flex items-center justify-between hover:bg-blue-50 transition-colors border-b-2 border-gray-100">
                    <div class="flex items-center gap-3 text-gray-700">
                        <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                        </svg>
                        <span class="font-semibold">Notifikasi</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <button onclick="openPopup2()" class="w-full px-6 py-4 flex items-center justify-between hover:bg-blue-50 transition-colors border-b-2 border-gray-100">
                    <div class="flex items-center gap-3 text-gray-700">
                        <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-semibold">Privasi</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <button onclick="openPopup3()" class="w-full px-6 py-4 flex items-center justify-between hover:bg-blue-50 transition-colors">
                    <div class="flex items-center gap-3 text-gray-700">
                        <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 004 0 2 2 0 011.523-1.943A5.977 5.977 0 0116 10c0 .34-.028.675-.083 1H15a2 2 0 00-2 2v2.197A5.973 5.973 0 0110 16v-2a2 2 0 00-2-2 2 2 0 01-2-2 2 2 0 012-2h.09a5.99 5.99 0 010-1.962 6.01 6.01 0 01-1.426-.011z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-semibold">Bahasa</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Popup Modals for Settings -->
        <!-- Popup Notifikasi -->
        <div class="popup1 fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 opacity-0 invisible transition-all duration-300" id="popup1">
            <div class="bg-white rounded-3xl shadow-2xl border-2 border-blue-200 max-w-md w-full mx-4 transform scale-95 transition-transform duration-300">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 rounded-t-3xl">
                    <h5 class="text-xl font-bold text-white">Notifikasi</h5>
                </div>
                <div class="p-6 space-y-4">
                    <p class="text-gray-600">
                        Anda akan diberitahu jika ada perubahan material, tetapi Anda dapat memutuskan informasi apa yang ingin Anda terima.
                    </p>
                    <div class="space-y-4">
                        <div class="bg-blue-50 p-4 rounded-xl">
                            <label class="block text-gray-700 font-semibold mb-3">Di Eatery</label>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="eatery" value="yes" class="w-4 h-4 text-blue-600">
                                    <span>Ya</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="eatery" value="no" class="w-4 h-4 text-blue-600">
                                    <span>Tidak</span>
                                </label>
                            </div>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-xl">
                            <label class="block text-gray-700 font-semibold mb-3">Di Email</label>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="email" value="yes" class="w-4 h-4 text-blue-600">
                                    <span>Ya</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="email" value="no" class="w-4 h-4 text-blue-600">
                                    <span>Tidak</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-end rounded-b-3xl">
                    <button onclick="closePopup1()" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">
                        OK
                    </button>
                </div>
            </div>
        </div>

        <!-- Popup Privasi -->
        <div class="popup2 fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 opacity-0 invisible transition-all duration-300" id="popup2">
            <div class="bg-white rounded-3xl shadow-2xl border-2 border-blue-200 max-w-md w-full mx-4 transform scale-95 transition-transform duration-300">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 rounded-t-3xl">
                    <h5 class="text-xl font-bold text-white">Privasi</h5>
                </div>
                <div class="p-6 space-y-4">
                    <p class="text-gray-600">
                        Fitur keamanan tambahan bawaan untuk melindungi akun Anda, seperti mengaktifkan autentikasi dua faktor dan memeriksa daftar perangkat yang terhubung.
                    </p>
                    <div class="bg-blue-50 p-4 rounded-xl">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" id="code-login" class="w-5 h-5 text-blue-600 rounded">
                            <span class="text-gray-700 font-medium">Gunakan kode untuk login</span>
                        </label>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-end rounded-b-3xl">
                    <button onclick="closePopup2()" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">
                        OK
                    </button>
                </div>
            </div>
        </div>

        <!-- Popup Bahasa -->
        <div class="popup3 fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 opacity-0 invisible transition-all duration-300" id="popup3">
            <div class="bg-white rounded-3xl shadow-2xl border-2 border-blue-200 max-w-md w-full mx-4 transform scale-95 transition-transform duration-300">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 rounded-t-3xl">
                    <h5 class="text-xl font-bold text-white">Bahasa</h5>
                </div>
                <div class="p-6 space-y-4">
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 p-3 bg-blue-50 rounded-xl cursor-pointer hover:bg-blue-100 transition-colors">
                            <input type="radio" name="language" value="indonesia" class="w-4 h-4 text-blue-600">
                            <span class="text-gray-700 font-medium">Indonesia</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 bg-blue-50 rounded-xl cursor-pointer hover:bg-blue-100 transition-colors">
                            <input type="radio" name="language" value="english" class="w-4 h-4 text-blue-600">
                            <span class="text-gray-700 font-medium">English</span>
                        </label>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-end rounded-b-3xl">
                    <button onclick="closePopup3()" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">
                        OK
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .popup1.open-popup,
    .popup2.open-popup,
    .popup3.open-popup {
        opacity: 1;
        visibility: visible;
    }

    .popup1.open-popup > div,
    .popup2.open-popup > div,
    .popup3.open-popup > div {
        transform: scale(1);
    }
</style>

<script>
    let popup1 = document.getElementById("popup1");
    let popup2 = document.getElementById("popup2");
    let popup3 = document.getElementById("popup3");

    function openPopup1() {
        popup1.classList.add("open-popup");
    }
    function closePopup1() {
        popup1.classList.remove("open-popup");
    }
    function openPopup2() {
        popup2.classList.add("open-popup");
    }
    function closePopup2() {
        popup2.classList.remove("open-popup");
    }
    function openPopup3() {
        popup3.classList.add("open-popup");
    }
    function closePopup3() {
        popup3.classList.remove("open-popup");
    }

    // Close popup when clicking outside
    popup1.addEventListener('click', function(e) {
        if (e.target === popup1) closePopup1();
    });
    popup2.addEventListener('click', function(e) {
        if (e.target === popup2) closePopup2();
    });
    popup3.addEventListener('click', function(e) {
        if (e.target === popup3) closePopup3();
    });
</script>
@endsection
