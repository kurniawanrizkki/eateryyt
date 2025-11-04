<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Admin Dashboard - Eatery UM</title>
    <style>
        :root {
            --primary-green: #8BC34A;
            --dark-green: #689F38;
            --primary-yellow: #FFC107;
            --dark-yellow: #FFA000;
            --brown-border: #8B4513;
            --cream-bg: #eee2b1;
            --light-bg: #f8f5eb;
        }

        body {
            background: linear-gradient(135deg, #f8f5eb 0%, #e8dfc5 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%) !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 1rem 2rem;
        }

        .navbar-brand {
            color: white !important;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
        }

        .nav-link:hover, .nav-link.active {
            color: white !important;
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .navbar-toggler {
            border: 2px solid white !important;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 255, 255, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .container-ajuan-konsumsi {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 2px solid var(--cream-bg);
            overflow-x: auto;
        }

        .container-ajuan-konsumsi h3 {
            color: var(--dark-green);
            font-weight: bold;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--primary-yellow);
        }

        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
        }

        .table thead th {
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .table img {
            border-radius: 8px;
            border: 2px solid var(--cream-bg);
            object-fit: cover;
        }

        .btn {
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            border: none;
        }

        .btn-danger {
            background: linear-gradient(135deg, #f44336 0%, #c62828 100%);
            border: none;
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--primary-yellow) 0%, var(--dark-yellow) 100%);
            border: none;
            color: #333;
        }

        .btn[style*="background-color:#4b682a"] {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%) !important;
            border-radius: 20px;
            padding: 0.5rem 1.2rem;
            font-size: 0.85rem;
            border: none;
        }

        .btn[style*="background-color:#682a2a"] {
            background: linear-gradient(135deg, #f44336 0%, #c62828 100%) !important;
            border-radius: 20px;
            padding: 0.5rem 1.2rem;
            font-size: 0.85rem;
            border: none;
        }

        .modal-content {
            border-radius: 15px;
            border: 2px solid var(--cream-bg);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            border-radius: 13px 13px 0 0;
            padding: 1.5rem;
        }

        .modal-title {
            font-weight: bold;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            border-top: 2px solid var(--cream-bg);
            padding: 1.5rem;
            gap: 0.5rem;
        }

        .form-control:disabled {
            background-color: #f8f9fa;
            border: 2px solid #e9ecef;
        }

        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(139, 195, 74, 0.25);
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        @media (max-width: 768px) {
            .container-ajuan-konsumsi {
                padding: 1rem;
            }

            .table {
                font-size: 0.85rem;
            }

            .modal-body {
                flex-direction: column !important;
            }

            .modal-body > div {
                width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <i class="fas fa-utensils"></i> EATERY UM - Admin
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav ms-auto">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                        <a class="nav-link" href="#">Features</a>
                        <a class="nav-link" href="#">Pricing</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <div class="container-fluid mt-4 px-3 px-md-4">
        <div class="container-ajuan-konsumsi">
            <h3><i class="fas fa-clipboard-list me-2"></i>Data Terbaru Ajuan Sumbangan</h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Nama konsumsi</th>
                            <th>Deskripsi Konsumsi</th>
                            <th>Jumlah Konsumsi</th>
                            <th>Gambar Konsumsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    @php
                        $donation = App\Models\Donation::get();
                    @endphp
                    <tbody>
                        @foreach($donation as $data)
                        @php
                            $time = App\Models\DonationTime::where("donation_id", $data["id"])->first();
                            $reason = App\Models\DonationReason::where("donation_id", $data["id"])->first();
                            $user = App\Models\User::where("id", $data['user_id'])->first();
                        @endphp

                        <!-- Modal Tambah Lokasi -->
                        <div class="modal fade" id="tambah_lokasi-{{$data['id']}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Tambah Lokasi</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ Route("tambahLokasi", $data['id']) }}" method="Post">
                                        <div class="modal-body">
                                            @csrf
                                            @method("post")
                                            <div>
                                                <label for="">Lokasi</label>
                                                <input name="lokasi" type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="detail-{{$data['id']}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Detail Ajuan Sumbangan</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body d-flex flex-column flex-md-row justify-content-around gap-3">
                                        <div class="flex-fill">
                                            <label for=""><strong>Judul</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$data['judul']}}">
                                            <label for=""><strong>Nama Konsumsi</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$data['nama_konsumsi']}}">
                                            <label for=""><strong>Deskripsi Konsumsi</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$data['deskripsi_konsumsi']}}">
                                            <label for=""><strong>Jumlah Konsumsi</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$data['jumlah_konsumsi']}}">
                                            <label for=""><strong>Gambar Konsumsi</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$data['gambar_konsumsi']}}">
                                            <p>Status:
                                                @if ($data['status'] == "pending")
                                                <button class="btn" style="background-color:#4b682a;color:rgb(255, 255, 255)"><i class="fa fa-spinner" aria-hidden="true"></i> Proses</button>
                                                @elseif ($data['status'] == "ditolak")
                                                <button class="btn" style="background-color:#682a2a;color:rgb(255, 255, 255)"><i class="fa fa-times" aria-hidden="true"></i> Ditolak</button>
                                                @else
                                                <button class="btn" style="background-color:#4b682a;color:white"><i class="fa fa-check" aria-hidden="true"></i> Terverifikasi sejak {{$data["terverifikasi_waktu"]}}</button>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="flex-fill">
                                            <label for=""><strong>Date</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$time['date']}}">
                                            <label for=""><strong>From time</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$time['from_time']}}">
                                            <label for=""><strong>To time</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$time['to_time']}}">
                                            <label for=""><strong>Reason</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$reason['reason']}}">
                                            <label for=""><strong>Alasan lebih lanjut</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$reason['reason_description']}}">
                                            <label for=""><strong>Nama sponsor</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$reason['sponsor_name']}}">
                                            <label for=""><strong>Penjelasan sponsor</strong></label>
                                            <input type="text" class="form-control mb-3" disabled value="{{$reason['sponsor_description']}}">
                                            <form action="{{Route("distribusiTiket", $data['id'])}}" method="post">
                                                @csrf
                                                @method("post")
                                                <button type="submit" class="btn btn-success w-100">Distribusi Tiket</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#tambah_lokasi-{{$data['id']}}" class="btn btn-warning">Tambah Lokasi</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <form action="{{Route("verifikasiAjuan", $data['id'])}}" method="post" class="d-inline">
                                            @csrf
                                            @method("post")
                                            <button type="submit" value="Terverifikasi" name="status_verfikasi" class="btn btn-primary">Setujui</button>
                                        </form>
                                        <form action="{{Route("verifikasiAjuan", $data['id'])}}" method="post" class="d-inline">
                                            @csrf
                                            @method("post")
                                            <button type="submit" value="ditolak" name="status_verfikasi" class="btn btn-danger">Ditolak</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <tr>
                            <td>{{$data['judul']}}</td>
                            <td>{{ $data['nama_konsumsi'] }}</td>
                            <td>{{ $data['deskripsi_konsumsi'] }}</td>
                            <td>{{ $data['jumlah_konsumsi'] }}</td>
                            <td><img width="100" height="100" src="{{asset("uploads/gambar_konsumsi/".$data['gambar_konsumsi'] )}}" alt=""></td>
                            <td>
                                @if ($data['status'] == "pending")
                                <button class="btn" style="background-color:#4b682a;color:rgb(255, 255, 255)"><i class="fa fa-spinner" aria-hidden="true"></i> Proses</button>
                                @elseif ($data['status'] == "ditolak")
                                <button class="btn" style="background-color:#682a2a;color:rgb(255, 255, 255)"><i class="fa fa-times" aria-hidden="true"></i> Ditolak</button>
                                @else
                                <button class="btn" style="background-color:#4b682a;color:white"><i class="fa fa-check" aria-hidden="true"></i> Terverifikasi sejak {{$data["terverifikasi_waktu"]}}</button>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#detail-{{$data['id']}}">Detail</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="container-ajuan-konsumsi">
            <h3><i class="fas fa-users me-2"></i>User Terbaru</h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Nomor Telpon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    @php
                        $users = App\Models\User::get();
                    @endphp
                    <tbody>
                        @foreach($users as $data)
                        @php
                            $user = App\Models\User::where("id", $data['id'])->first();
                        @endphp

                        <div class="modal fade" id="detail-user-{{$data['id']}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Detail User</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for=""><strong>Email</strong></label>
                                                <input type="text" class="form-control mb-3" disabled value="{{$user['email']}}">
                                                <label for=""><strong>Name</strong></label>
                                                <input type="text" class="form-control mb-3" disabled value="{{$user['name']}}">
                                                <label for=""><strong>Nomor Telepon</strong></label>
                                                <input type="text" class="form-control mb-3" disabled value="{{$user['nomor_telp']}}">
                                                <label for=""><strong>Status</strong></label>
                                                <input type="text" class="form-control mb-3" disabled value="{{$user['user_type']}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <tr>
                            <td>{{$data['name']}}</td>
                            <td>{{ $data['email'] }}</td>
                            <td>{{ $data['nomor_telp'] }}</td>
                            <td>
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#detail-user-{{$data['id']}}">Detail</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
