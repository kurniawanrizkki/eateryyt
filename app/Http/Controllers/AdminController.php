<?php

namespace App\Http\Controllers;
use App\Models\{Donation, Tiket};
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function verifikasi_ajuan($id, Request $request) {
        $donation = Donation::find($id);
        $donation->update([
            "status" => $request->status_verfikasi,
            "terverifikasi_waktu" => date('Y-m-d H:i:s')
        ]);
        return redirect()->back();
    }

    public function distribusi_tiket($id,Request $request)
    {
        $donation = Donation::find($id);
        for($i = 0; $i < (int)$donation->jumlah_konsumsi; $i++) {
            $tiket = Tiket::create([
                "donation_id" => $donation->id,
                "token" =>  md5($this->token() . date("Ymd").time())
            ]);
        }
        if($tiket) {
            return redirect()->back();
        }

    }

    function token($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    function tambah_lokasi(Request $request, $id)
    {
        $donation = Donation::find($id);
        $donation->update([
            "lokasi" => $request->lokasi
        ]);
        return redirect()->back();
    }
}
