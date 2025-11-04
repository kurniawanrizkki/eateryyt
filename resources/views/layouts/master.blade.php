<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Arimo:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
  <meta name="author" content="Eatry">
      <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Eatry UM | Website</title>
  @include('partials.styles')
</head>
<body>

<main>
    @if(\Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" style="position:fixed;right:0;z-index:2;" role="alert">
    <div class="alert-body">
        {{ \Session::get('success') }}
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(\Session::get('error'))
<div class="alert alert-danger alert-dismissible fade show" style="position:fixed;right:0;z-index:2;" role="alert">
<div class="alert-body">
{{ \Session::get('error') }}
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
    @php
        $data_user = auth()->user();
    @endphp
    @if ($data_user->user_type == "Donatur" )
        @if ($data_user->foto_ktp_ktm == NULL ||$data_user->swafoto == NULL)
                <div class="alert alert-dismissible fade show m-4 border shadow" style="z-index:1;position: fixed; right:0px;background-color:#FF9800" role="alert">
                <strong>Halo {{$data_user->name}}</strong> Silahkan lengkapi profil anda agar bisa menggunakan fitur eatery lebih lanjut
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @elseif ($data_user->user_type = "Mahasiswa")
        @if ($data_user->nim_nip == NULL || $data_user->foto_ktp_ktm == NULL || $data_user->swafoto == NULL || $data_user->total_ukt == NULL || $data_user->foto_slip_gaji_orangtua == NULL )
        <div class="alert alert-dismissible fade show m-4 border shadow" style="position: fixed; right:0px;background-color:#FF9800" role="alert">
            <strong>Halo {{$data_user->name}}</strong> Silahkan lengkapi profil anda agar bisa menggunakan fitur eatery lebih lanjut
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
    @endif
    @yield('content')
</main>

@include('partials.footer')

@include('partials.scripts')

</body>
</html>
