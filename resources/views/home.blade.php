@extends('layouts.master')

@section("content")
@include('partials.sidebar')
<div class="container-fluid-lg d-flex">
    <div class="divider-sidebar">
        <a href=""></a>
    </div>
    <div class="main">
        <div class="header">
            EATERY UM
        </div>
        <div class="profile-header">
            <div class="profile-logo">
                <div>
                    Haii... <br>
                    Setiabudi
                </div>
            </div>
            <div class="profile-photo">
                <img src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png" width="50" alt="Profile Photo">
            </div>
        </div>
        <div class="profile-section-container">
            <div class="profile-section-header">
                <div>
                    List Makanan Gratis
                </div>
            </div>
            <div class="container-food-item gap-4">
                @for ($i = 0; $i < 3; $i++)
                <div class="modal fade" id="modal-{{$i}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content" style="background-color: #eee2b1 !important;border:2px solid black">
                            <div class="modal-header" style="background-color: #eee2b1 !important;border:none">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Makanan Gratis</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="background-color: #eee2b1 !important;border:none">
                                <div class="card-body d-grid justify-content-center">
                                    <figure>
                                        <img class="rounded shadow-lg border border-dark" width="300" src="https://asset-2.tstatic.net/suryamalang/foto/bank/images/Dua-Gedung-Kuliah-Bersama-GKB-di-Universitas-Negeri-Malang-UM.jpg" alt="">
                                    </figure>
                                    <div>
                                        <div class="location">
                                            <i class="fa fa-map-marker" aria-hidden="true"></i>
                                            GKB A19 UNIVERSITAS NEGERI MALANG
                                        </div>
                                        <div class="time">
                                            <i class="fa fa-clock-o" aria-hidden="true"></i>
                                            12.00 - 15.00, 12 Juli 2024
                                        </div>
                                        <div class="slot">
                                            <div>
                                                <i class="fa fa-male" aria-hidden="true"></i>
                                                Tersedia untuk <strong>50</strong> orang
                                            </div>
                                            <div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer" style="background-color: #eee2b1 !important;border:none">
                                <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modal-eticket-{{$i}}">Claim E-Ticket</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-eticket-{{$i}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content" style="background-color: #eee2b1 !important;border:2px solid black">
                            <div class="modal-header" style="background-color: #eee2b1 !important;border:none">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Quiz</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="background-color: #eee2b1 !important;border:none">
                                <div class="card-body">
                                    <div>
                                        <div>
                                            <label for=""><strong>1. Ada berapa fakultas di universitas negeri malang?</strong></label>
                                            <br>
                                            <div class="form-group d-grid grid-wrap gap-1">
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group1" id="option1">
                                                    <label class="form-check-label" for="option1">7</label>
                                                </div>
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group1" id="option2">
                                                    <label class="form-check-label" for="option2">10</label>
                                                </div>
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group1" id="option3">
                                                    <label class="form-check-label" for="option3">11</label>
                                                </div>
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group1" id="option4">
                                                    <label class="form-check-label" for="option4">9</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <label for=""><strong>2. Kapan didirikan nya universitas negeri malang?</label>
                                                </strong>
                                                <br>
                                            <div class="form-group d-grid grid-wrap gap-1">
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group2" id="option1">
                                                    <label class="form-check-label" for="option1">Oktober 18, 1954</label>
                                                </div>
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group2" id="option2">
                                                    <label class="form-check-label" for="option2">Juli 19, 1960</label>
                                                </div>
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group2" id="option3">
                                                    <label class="form-check-label" for="option3">Mei 01, 1980</label>
                                                </div>
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group2" id="option4">
                                                    <label class="form-check-label" for="option4">Januari 09, 1940</label>
                                                </div>
                                            </div>
                                        </div>

                                           <div>
                                            <label for=""><strong>3. Gedung tertinggi di universitas negeri malang dibawah ini adalah?</strong></label>
                                            <br>
                                            <div class="form-group d-grid grid-wrap gap-1">
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group3" id="option1">
                                                    <label class="form-check-label" for="option1">GKB A20, A19</label>
                                                </div>
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group3" id="option2">
                                                    <label class="form-check-label" for="option2">B12</label>
                                                </div>
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group3" id="option3">
                                                    <label class="form-check-label" for="option3">B11</label>
                                                </div>
                                                <div class="form-check mr-3">
                                                    <input class="form-check-input" type="radio" name="group3" id="option4">
                                                    <label class="form-check-label" for="option4">Gedung FIK</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer" style="background-color: #eee2b1 !important;border:none">
                                <button class="btn btn-light" >Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card rounded food-item shadow" data-bs-toggle="modal" data-bs-target="#modal-{{$i}}">
                    <div class="card-header">
                        <h6>Berbagi makanan gratis</h6>
                    </div>
                    <div class="card-body">
                        <figure>
                            <img width="300" src="https://asset-2.tstatic.net/suryamalang/foto/bank/images/Dua-Gedung-Kuliah-Bersama-GKB-di-Universitas-Negeri-Malang-UM.jpg" alt="">
                        </figure>
                        <div>
                            <div class="location">
                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                GKB A19 UNIVERSITAS NEGERI MALANG
                            </div>
                            <div class="time">
                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                12.00 - 15.00, 12 Juli 2024
                            </div>
                            <div class="slot">
                                <div>
                                    <i class="fa fa-male" aria-hidden="true"></i>
                                    Tersedia untuk <strong>50</strong> orang
                                </div>
                                <div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
            <div class="pagination mt-3 mb-3">
                <a href="#"><i class="fa fa-arrow-left" aria-hidden="true"></i>
                </a>
                <a href="#" class="active">1</a>
                <a href="#">2</a>
                <a href="#"><i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="profile-section-header">
                <div>
                    Tiket Anda
                </div>
            </div>
            <div class="container-food-item container-tiket">

                @for ($i = 0; $i < 1; $i++)

<!-- Modal -->
<div class="modal fade" id="modal-ticket-{{$i}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md"  style="background-color: #f8f5eb !important;border:none">
    <div class="modal-content"  style="background-color: #f8f5eb !important;border:none">

      <div class="modal-body" style="background-color: #f8f5eb !important;border:none">
        <div id="tiket" class="d-grid justify-content-center">
                <div>
                    <div class="header">
                        EATERY UM
                    </div>
                </div>
                <div>
                    <center>
                        <div id="qr-code"></div>

                    </center>
                </div>
                <div >
                    <div class="location">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        GKB A19 UNIVERSITAS NEGERI MALANG
                    </div>
                    <div class="time">
                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                        12.00 - 15.00, 12 Juli 2024
                    </div>
                    <div class="slot">
                        <div>
                            <i class="fa fa-male" aria-hidden="true"></i>
                            Tersedia untuk <strong>50</strong> orang
                        </div>
                        <div>
                        </div>
                    </div>
                </div>
            <div>

            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keluar</button>
        <button type="button" id="downloadBtn" class="btn btn-primary">Unduh</button>
      </div>
    </div>
  </div>
</div>
                <div class="card rounded food-item shadow">
                    <div class="card-header">
                        <h6>Berbagi makanan gratis</h6>
                    </div>
                    <div class="card-body">
                        <figure>
                            <img width="300" src="https://asset-2.tstatic.net/suryamalang/foto/bank/images/Dua-Gedung-Kuliah-Bersama-GKB-di-Universitas-Negeri-Malang-UM.jpg" alt="">
                        </figure>
                        <div>
                            <div class="location">
                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                GKB A19 UNIVERSITAS NEGERI MALANG
                            </div>
                            <div class="time">
                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                12.00 - 15.00, 12 Juli 2024
                            </div>
                            <div class="slot">
                                <div>
                                    <i class="fa fa-male" aria-hidden="true"></i>
                                    Tersedia untuk <strong>50</strong> orang
                                </div>
                                <div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-light"  data-bs-toggle="modal" data-bs-target="#modal-ticket-{{$i}}">Unduh Tiket</button>
                    </div>
                </div>
                @endfor
            </div>
            <div class="pagination mt-5">
                <a href="#"><i class="fa fa-arrow-left" aria-hidden="true"></i>
                </a>
                <a href="#" class="active">1</a>
                <a href="#">2</a>
                <a href="#"><i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script>

</script>
@endsection
