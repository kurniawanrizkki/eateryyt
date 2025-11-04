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

    <div class="profile-header shadow">
        <div class="profile-photo">
          <img src="img/profile.jpg" alt="Profile Photo">
        </div>
        <div class="profile-info">
          <button class="profile-button">Ubah Foto Profil</button>
        </div>
      </div>
      <div class="profile-section-container">
          <div class="profile-section-header">
              <div>
                  PROFIL
              </div>
          </div>
          <div class="container-profile-ktm">
          <div class="profile-section">
              <div class="profile-section-item">
                  <div class="profile-section-content">
                      <div class="profile-section-label">
                          <div>
                              Email
                          </div>
                      <div>
                          <button class="profile-section-button">Ubah</button>
                      </div>
                      </div>
                      <input type="text" class="profile-section-input "  value="setiabudi.students.um.ac.id">
                  </div>
                  <div class="profile-section-content">
                      <div class="profile-section-label">
                          <div>
                              Nama
                          </div>
                      <div>
                          <button class="profile-section-button">Ubah</button>
                      </div>
                      </div>
                      <input type="text" class="profile-section-input "  value="Setiabudi">
                  </div>
                  <div class="profile-section-content">
                      <div class="profile-section-label">
                          <div>
                              NIM
                          </div>
                          <div>
                          <button class="profile-section-button">Ubah</button>
                      </div>
                      </div>
                      <input type="text" class="profile-section-input "  value="setiabudi.students.um.ac.id">
                  </div>
              </div>
          </div>
              <div class="profile-section">
                  <div class="profile-section-item">
                      <div class="profile-section-content-ktm">
                          <div>
                              <div>
                                  Foto Kartu Tanda Mahasiswa
                              </div>
                              <div>
                                  <button class="profile-image-button">Ubah</button>
                              </div>
                              <div class="profile-image">
                                  <img src="" alt="">
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <div class="profile-section-container">
        <div class="profile-section-header">
            <div>
                PENGATURAN
                </div>
                </div>
            <div class="profile-section">

              <div class="profile-section-content p-2">
                <div class="profile-section-text" >
                  <div>
                    <i class="fa fa-bell" aria-hidden="true"></i>
                     Notifikasi
                  </div>
                </div>
              </div>
              <div class="profile-section-content p-2">
                <div class="profile-section-text">
                  <div onclick="openPopup2()">
                    <i class="fa fa-shield" aria-hidden="true"></i>
                    Privasi
                  </div>
                </div>
              </div>
              <div class="profile-section-content p-2">
                <div class="profile-section-text">
                  <div onclick="openPopup3()">
                    <i class="fa fa-globe" aria-hidden="true"></i>
                    Bahasa
                  </div>
                </div>
              </div>
        </div>
        <div class="popup1"  id="popup1">
          <div class="notification">
            Notifikasi
            <div class="notification-item">
              <div class="notifiaction-item-text">
                Anda akan diberitahu jika <br>
                ada perubahan material, <br>
                tetapi Anda dapat <br>
                memutuskan informasi apa <br>
                yang ingin Anda terima. <br>
              </div>
              <div class="notification-item-check">
                <div>
                  Di Eatery
                  <br>
                  <input type="radio" name="eatery" value="yes"> Ya
                  <input type="radio" name="eatery" value="no"> Tidak
                </div>
                <br>
                <div>
                  Di Email
                  <br>
                  <input type="radio" name="email" value="yes"> Ya
                  <input type="radio" name="email" value="no"> Tidak
                </div>
                <div>
                  <button class="profile-section-button" type="button" onclick="closePopup1()">OK</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="popup2"  id="popup2">
          <div class="notification">
            Privasi
            <div class="notification-item">
              <div class="notifiaction-item-text">
                Fitur keamanan tambahan bawaan untuk <br>
                melindungi akun Anda, seperti mengaktifkan <br>
                autentikasi dua faktor dan memeriksa daftar <br>
                perangkat yang terhubung. <br>
              </div>
              <div class="notification-item-check">
                <input type="checkbox" id="code-login">
                  <label for="code-login">Gunakan kode untuk login</label>
                  <button class="profile-section-button" type="button" onclick="closePopup2()">OK</button>
              </div>
            </div>
          </div>
        </div>
        <div class="popup3"  id="popup3">
          <div class="notification">
            Bahasa
            <div class="notification-item">
              <div class="notification-item-check">
                Bahasa
                <br>
                <div>
                  <input type="radio" name="eatery" value="indonesia"> Indonesia
                </div>
                <div>
                  <input type="radio" name="eatery" value="English"> English
                </div>
                <br>
                  <button class="profile-section-button" type="button" onclick="closePopup3()">OK</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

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
  </script>
@endsection
