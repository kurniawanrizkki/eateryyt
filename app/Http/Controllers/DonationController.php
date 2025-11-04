<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Donation, DonationReason, DonationTime};
use Illuminate\Support\Facades\{Auth};

class DonationController extends Controller
{
    public function ajukanDonasi(Request $request)
    {

        $user = Auth::user();
        $hash = md5($user->name . $user->email . $request->judul);
        if ($request->hasFile('gambar_konsumsi')) {
            $img = $request->file('gambar_konsumsi');
            $img->move(public_path("uploads/gambar_konsumsi/"), "gambar_konsumsi_".$hash.'.'.$img->getClientOriginalExtension());
            $donation = Donation::create([
                "judul" => $request->judul,
                "nama_konsumsi" => $request->nama_konsumsi,
                "deskripsi_konsumsi" =>$request->deskripsi_konsumsi,
                "jumlah_konsumsi" => $request->jumlah_konsumsi,
                "gambar_konsumsi" => "gambar_konsumsi_".$hash.'.'.$img->getClientOriginalExtension(),
                "user_id" => Auth::user()->id
            ]);

        }

        $data_donation_reason = [
            "donation_id" => $donation->id,
            "reason" => $request->reason,
            "reason_description" => $request->reason_description,
            "sponsor_name" => $request->sponsor_name,
            "sponsor_description" => $request->sponsor_description,
        ];


        $donation_reason = DonationReason::create($data_donation_reason);
        var_dump($donation_reason);

        $data_donation_time = [
            "donation_id" => $donation->id,
            "date" => $request->date,
            "from_time" => $request->from_time,
            "to_time" => $request->to_time
        ];
        $donation_time = DonationTime::create($data_donation_time);

        return redirect()->back();




    }
}
