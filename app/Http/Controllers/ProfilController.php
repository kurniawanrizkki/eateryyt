<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Storage,Auth};
use Illuminate\Validation\Rule; // Import Rule untuk validasi unique

class ProfilController extends Controller
{
    public function upload_swafoto(Request $request)
    {

        $request->validate([
            'swafoto' => 'image|mimes:jpg|max:2048',
        ]);
        $user = Auth::user();
        $hash = md5($user->name . $user->email);

        try {
            if ($request->hasFile('swafoto')) {
                $img = $request->file('swafoto');
                if ($user->swafoto) {
                    $oldKtpPath = public_path("uploads/swafoto/") . $user->swafoto;
                    if (file_exists($oldKtpPath)) {
                        unlink($oldKtpPath);
                    }
                }
                $img->move(public_path("uploads/swafoto/"), "swafoto_".$hash.'.'.$img->getClientOriginalExtension());
                $user->swafoto = "swafoto_".$hash.'.'.$img->getClientOriginalExtension();
            }

            $user->save();

            return redirect()->back()->with('success', 'Swafoto berhasil diunggah!');

        } catch (\Throwable $th) {
            return $th;
        }

    }

    public function upload_bukti_gaji(Request $request)
    {

        $request->validate([
            'foto_slip_gaji_orangtua' => 'image|mimes:jpg|max:2048',
        ]);
        $user = Auth::user();
        $hash = md5($user->name . $user->email);

        try {
            if ($request->hasFile('foto_slip_gaji_orangtua')) {
                $img = $request->file('foto_slip_gaji_orangtua');
                if ($user->foto_slip_gaji_orangtua) {
                    $oldKtpPath = public_path("uploads/foto_slip_gaji_orangtua/") . $user->foto_slip_gaji_orangtua;
                    if (file_exists($oldKtpPath)) {
                        unlink($oldKtpPath);
                    }
                }
                $img->move(public_path("uploads/foto_slip_gaji_orangtua/"), "foto_slip_gaji_orangtua_".$hash.'.'.$img->getClientOriginalExtension());
                $user->foto_slip_gaji_orangtua = "foto_slip_gaji_orangtua_".$hash.'.'.$img->getClientOriginalExtension();
            }

            $user->save();

            return redirect()->back()->with('success', 'Bukti gaji berhasil diunggah!');

        } catch (\Throwable $th) {
            dd($th);
        }

    }

    public function tambahkan_ukt(Request $request)
    {
        $user = Auth::user();
        $user->update([
            "total_ukt" => $request->total_ukt
        ]);
        return redirect()->back()->with('success', 'UKT berhasil diperbarui!');
    }

    public function tambahkan_nim(Request $request)
    {
        $user = Auth::user();
        $user->update([
            "nim_nip" => $request->nim_nip
        ]);
        return redirect()->back()->with('success', 'NIM/NIP berhasil diperbarui!');
    }

    public function upload_ktp(Request $request)
    {

        $request->validate([
            'foto_ktp_ktm' => 'image|mimes:jpg|max:2048',
        ]);
        $user = Auth::user();
        $hash = md5($user->name . $user->email);

        try {
            if ($request->hasFile('foto_ktp_ktm')) {
                $img = $request->file('foto_ktp_ktm');
                if ($user->foto_ktp_ktm) {
                    $oldKtpPath = public_path("uploads/ktp_ktm/") . $user->foto_ktp_ktm;
                    if (file_exists($oldKtpPath)) {
                        unlink($oldKtpPath);
                    }
                }
                $img->move(public_path("uploads/ktp_ktm/"), "ktp_ktm_".$hash.'.'.$img->getClientOriginalExtension());
                $user->foto_ktp_ktm = "ktp_ktm_".$hash.'.'.$img->getClientOriginalExtension();
            }

            $user->save();

            return redirect()->back()->with('success', 'Foto KTP/KTM berhasil diunggah!');

        } catch (\Throwable $th) {
            return $th;
        }
    }

    // --- METODE BARU UNTUK UPDATE PROFIL ---

    /**
     * Memperbarui Email Pengguna.
     */
    public function updateEmail(Request $request)
    {
        $user = Auth::user();

        // Validasi, pastikan email baru adalah unik (kecuali untuk email user saat ini)
        $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        $user->email = $request->email;
        $user->save();

        return redirect()->back()->with('success', 'Email berhasil diperbarui!');
    }

    /**
     * Memperbarui Nama Pengguna.
     */
    public function updateName(Request $request)
    {
        $user = Auth::user();

        // Validasi
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user->name = $request->name;
        $user->save();

        return redirect()->back()->with('success', 'Nama berhasil diperbarui!');
    }

    /**
     * Memperbarui Nomor Telepon Pengguna.
     */
    public function updatePhone(Request $request)
    {
        $user = Auth::user();

        // Validasi, pastikan format nomor telepon sesuai kebutuhan
        $request->validate([
            'nomor_telp' => 'required|string|max:15',
        ]);

        $user->nomor_telp = $request->nomor_telp;
        $user->save();

        return redirect()->back()->with('success', 'Nomor Telepon berhasil diperbarui!');
    }
}

