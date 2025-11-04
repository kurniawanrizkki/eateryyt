<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\{Donation, DonationTime, DonationReason};

class MainController extends Controller
{
    public function dashboardIndex()
    {
        $data_user = auth()->user();
       if($data_user->user_type =="Donatur") {
        if($data_user->foto_ktp_ktm == NULL ||$data_user->swafoto == NULL) {
            return redirect()->route('profilIndex');
        }
       }
       if($data_user->user_type =="Mahasiswa") {
        if($data_user->nim_nip == NULL || $data_user->foto_ktp_ktm == NULL || $data_user->swafoto == NULL || $data_user->total_ukt == NULL || $data_user->foto_slip_gaji_orangtua == NULL ) {
            return redirect()->route('profilIndex');
        }
       }

        switch ($data_user->user_type) {
            case 'Donatur':
                return view("donatur.home");
            case 'Mahasiswa':
                return view('mahasiswa.home');
            case 'Admin':
                return view('admin.home');

        }
    }

    public function profilIndex()
    {
        $user = Auth::user();
        switch ($user->user_type) {
            case 'Donatur':
                return view("donatur.profil")->with("data_user", $user);
            case 'Mahasiswa':
                return view('mahasiswa.profil')->with("data_user", $user);
            case 'Admin':
                return view('home');

        }
    }
    public function tiketIndex()
    {
        $data_user = Auth::user();
        if($data_user->nim_nip == NULL || $data_user->foto_ktp_ktm == NULL || $data_user->swafoto == NULL || $data_user->total_ukt == NULL || $data_user->foto_slip_gaji_orangtua == NULL ) {
        return redirect()->route('profilIndex');
        }
        return view("mahasiswa.tiket");
    }

    public function bagikanIndex()
    {
        $data_user = Auth::user();
        if($data_user->foto_ktp_ktm == NULL ||$data_user->swafoto == NULL) {

        return redirect()->route('profilIndex');
        }
        $donation_user =  Donation::where("user_id",$data_user->id)->get();
        return view("donatur.bagikan")->with("data_user", $donation_user);
    }

    public function scanqrIndex()
    {
        $data_user = Auth::user();
        if($data_user->foto_ktp_ktm == NULL ||$data_user->swafoto == NULL) {
        return redirect()->route('profilIndex');
        }
        return view("donatur.scanqr");
    }
}
