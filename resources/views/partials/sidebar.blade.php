<div class="sidebar d-flex flex-column flex-shrink-0 p-3 shadow" style="width: 190px;">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
      <svg class="bi me-2" width="40" height="32"><use xlink:href="#bootstrap"/></svg>
      <span class="fs-4 ">
        <div style="background-color:#faf2d2" class="rounded p-2 me-4">
            <img width="49" src="{{asset('assets/img/Screenshot_2024-05-24_092823-removebg-preview 2.png')}}" alt="">
        </div>
    </span>
    </a>
    <hr>
    <!-- Navigasi Utama -->
    <h6 style="color:rgb(55, 55, 42)" class="mb-3">Navigasi Utama</h6>
    <ul class="nav nav-pills flex-column mb-auto">
      <li class="nav-item">
        <a href="{{Route('dashboardIndex')}}" class="nav-link {{ request()->is('/') ? 'active' : '' }}" style="color:rgb(55, 55, 42)" aria-current="page">
            <i class="fa fa-home me-2" aria-hidden="true"></i> Beranda
        </a>
      </li>
      <li class="nav-item">
        <a href="{{Route('profilIndex')}}" class="nav-link {{ request()->is('profil') ? 'active' : '' }}" style="color:rgb(55, 55, 42)">
        <i class="fa fa-user me-2" aria-hidden="true"></i> <span class="ms-1">Profil</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="#" class="nav-link" style="color:rgb(55, 55, 42)">
        <i class="fa fa-ticket me-2" aria-hidden="true"></i> Tiket
        </a>
      </li>
      <li class="nav-item">
        <a href="{{Route("bagikanIndex")}}" class="nav-link {{ request()->is('bagikan') ? 'active' : '' }}" style="color:rgb(55, 55, 42)">
        <i class="fa fa-share me-2" aria-hidden="true"></i> Bagikan
        </a>
      </li>
      <li class="nav-item">
        <a href="{{Route("scanqrIndex")}}" class="nav-link {{ request()->is('scanqr') ? 'active' : '' }}" style="color:rgb(55, 55, 42)">
            <i class="fa fa-qrcode me-2" aria-hidden="true"></i> <span class="ms-1">Scan QR</span>
        </a>
      </li>
    </ul>
    <hr>
    <!-- Aksi dan Informasi -->
    <h6 style="color:rgb(55, 55, 42)" class="mb-3">Aksi dan Informasi</h6>
    <ul class="nav nav-pills flex-column mb-auto">
      <li class="nav-item" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <a href="#" class="nav-link" style="color:rgb(55, 55, 42)">
        <i class="fa fa-bell me-2" aria-hidden="true"></i> Notifikasi
        </a>
      </li>

    </ul>
    <hr>
    <!-- Keluar -->
    <h6 style="color:rgb(55, 55, 42)" class="mb-3">Keluar</h6>
    <div class="logout">
        <div class="d-grid">
            <button class="btn btn-light"><i class="fa fa-sign-out" aria-hidden="true"></i> Logout</button>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content" style="background-color: #eee2b1 !important;border:2px solid black">
        <div class="modal-header" style="background-color: #eee2b1 !important;border:none">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Notifikasi</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="background-color: #eee2b1 !important;border:none">
            ...
        </div>
        <div class="modal-footer" style="background-color: #eee2b1 !important;border:none">
        </div>
      </div>
    </div>
</div>
