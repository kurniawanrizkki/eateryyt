<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Tiket, TiketUser, Donation};

class TiketController extends Controller
{
    public function claim_tiket(Request $request, $donation_id) {
        if(TiketUser::where("donation_id", $donation_id)->where("user_id", auth()->user()->id)->exists()){
            return redirect()->back()->with('error', "Anda sudah mengclaim ticket ini");
        }
        $tiketUser = TiketUser::create([
            "user_id" => auth()->user()->id,
            "token" => Tiket::where("donation_id", $donation_id)
            ->where("claimed", 0)->first()->token,
            'donation_id' => $donation_id
        ]);

        if($tiketUser) {
            $tiket = Tiket::where('token', $tiketUser->token)
            ->update([
                "claimed" => 1
            ]);
            $donation = Donation::find($donation_id)->update([
                "jumlah_konsumsi" =>  (int)Donation::find($donation_id)->jumlah_konsumsi - 1
            ]);
            return redirect()->back()->with('success', "Berhasil mengclaim e-ticket");

        }
    }

    public function scan_qr(Request $request)
    {
        $token_user = TiketUser::where("token", $request->token);
        if($token_user->exists()) {
            $token = TiketUser::where("token", $token_user->first()->token)->update([
                "claimed_food" => 1
            ]);
            return redirect()->back()->with('success', auth()->user()->name . " Telah Scan QR, Konsumsi bisa diambil");
        }
        return redirect()->back()->with('error', "QR sudah tidak berlaku atau salah!");

    }
}
