<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use App\Models\LichLamViec;
use Illuminate\Http\Request;

class LichLamViecController extends Controller
{
    public function getNgayLamViecBacSi(Request $request)
    {
        $idBacSi = $request->id_bac_si;
        if (empty($idBacSi)) {
            return response()->json([
                'status' => false,
                'message' => 'Thiếu thông tin bác sĩ'
            ]);
        }

        if (!BacSi::where('id', $idBacSi)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Bác sĩ không tồn tại'
            ]);
        }

        $today = now()->toDateString();
        $data = LichLamViec::where('id_bac_si', $idBacSi)
            ->whereDate('ngay_lam_viec', '>=', $today)
            ->orderBy('ngay_lam_viec')
            ->orderBy('thoi_gian_bat_dau')
            ->select('ngay_lam_viec', 'thoi_gian_bat_dau', 'thoi_gian_ket_thuc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $data,
        ]);
    }
}
