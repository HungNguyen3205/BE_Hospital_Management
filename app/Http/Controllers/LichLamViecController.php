<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use App\Models\LichLamViec;
use App\Models\ChiTietDatLich;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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

    public function getDataLichLamViec(Request $request)
    {
        $data = LichLamViec::join('bac_sis', 'lich_lam_viecs.id_bac_si', '=', 'bac_sis.id')
            ->select(
                'lich_lam_viecs.*',
                'bac_sis.ho_ten',
                'bac_sis.chuc_danh',
            )
            ->orderBy('lich_lam_viecs.ngay_lam_viec', 'desc')
            ->orderBy('lich_lam_viecs.thoi_gian_bat_dau')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu lịch làm việc của tất cả bác sĩ thành công',
            'data' => $data,
        ]);
    }
    public function timKiemLichLamViec(Request $request)
    {
        $noi_dung = $request->noi_dung;
        $tu_ngay = $request->tu_ngay;
        $den_ngay = $request->den_ngay;

        $query = LichLamViec::join('bac_sis', 'lich_lam_viecs.id_bac_si', '=', 'bac_sis.id')
            ->select(
                'lich_lam_viecs.*',
                'bac_sis.ho_ten',
                'bac_sis.chuc_danh'
            );
        if ($tu_ngay) {
            $query->whereDate('lich_lam_viecs.ngay_lam_viec', '>=', $tu_ngay);
        }

        if ($den_ngay) {
            $query->whereDate('lich_lam_viecs.ngay_lam_viec', '<=', $den_ngay);
        }

        if ($noi_dung) {
            $query->where('bac_sis.ho_ten', 'like', '%' . $noi_dung . '%');
        }

        $data = $query->orderBy('lich_lam_viecs.ngay_lam_viec', 'desc')
            ->orderBy('lich_lam_viecs.thoi_gian_bat_dau')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Tìm kiếm lịch làm việc thành công',
            'data' => $data,
        ]);
    }
    public function createLichLamViec(Request $request)
    {
        // Kiểm tra dữ liệu đầu vào
        if (empty($request->id_bac_si) || empty($request->ngay_lam_viec) ||
            empty($request->thoi_gian_bat_dau) || empty($request->thoi_gian_ket_thuc)) {
            return response()->json([
                'status' => false,
                'message' => 'Thiếu thông tin bắt buộc'
            ]);
        }

        // Kiểm tra bác sĩ tồn tại
        if (!BacSi::where('id', $request->id_bac_si)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Bác sĩ không tồn tại'
            ]);
        }

        $ngayLamViec = $request->ngay_lam_viec;
        $thoiGianBatDau = $request->thoi_gian_bat_dau;
        $thoiGianKetThuc = $request->thoi_gian_ket_thuc;
        $tuDongChiaCa = $request->tu_dong_chia_ca ?? false;
        $thoiGianMoiCa = $request->thoi_gian_moi_ca ?? 30; // phút

        // Kiểm tra ngày không được trong quá khứ
        if (Carbon::parse($ngayLamViec)->isPast()) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể tạo lịch làm việc trong quá khứ'
            ]);
        }

        // Kiểm tra thời gian hợp lệ
        if (Carbon::parse($thoiGianBatDau)->gte(Carbon::parse($thoiGianKetThuc))) {
            return response()->json([
                'status' => false,
                'message' => 'Thời gian bắt đầu phải nhỏ hơn thời gian kết thúc'
            ]);
        }

        try {
            DB::beginTransaction();

            if ($tuDongChiaCa) {
                // Tự động chia ca theo thời gian chỉ định
                $batDau = Carbon::parse($thoiGianBatDau);
                $ketThuc = Carbon::parse($thoiGianKetThuc);

                while ($batDau->lt($ketThuc)) {
                    $caKetThuc = $batDau->copy()->addMinutes($thoiGianMoiCa);

                    if ($caKetThuc->gt($ketThuc)) {
                        $caKetThuc = $ketThuc;
                    }

                    // Kiểm tra trùng lịch
                    $trungLich = $this->kiemTraTrungLich(
                        $request->id_bac_si,
                        $ngayLamViec,
                        $batDau->format('H:i:s'),
                        $caKetThuc->format('H:i:s')
                    );

                    if (!$trungLich) {
                        LichLamViec::create([
                            'id_bac_si' => $request->id_bac_si,
                            'ngay_lam_viec' => $ngayLamViec,
                            'thoi_gian_bat_dau' => $batDau->format('H:i:s'),
                            'thoi_gian_ket_thuc' => $caKetThuc->format('H:i:s')
                        ]);
                    }

                    $batDau = $caKetThuc;
                }
            } else {
                // Tạo một ca làm việc duy nhất
                $trungLich = $this->kiemTraTrungLich(
                    $request->id_bac_si,
                    $ngayLamViec,
                    $thoiGianBatDau,
                    $thoiGianKetThuc
                );

                if ($trungLich) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Thời gian này đã có lịch làm việc hoặc lịch hẹn'
                    ]);
                }

                LichLamViec::create([
                    'id_bac_si' => $request->id_bac_si,
                    'ngay_lam_viec' => $ngayLamViec,
                    'thoi_gian_bat_dau' => $thoiGianBatDau,
                    'thoi_gian_ket_thuc' => $thoiGianKetThuc
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Tạo lịch làm việc thành công'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }
    public function updateLichLamViec(Request $request)
    {
        if (empty($request->id) || empty($request->thoi_gian_bat_dau) || empty($request->thoi_gian_ket_thuc)) {
            return response()->json([
                'status' => false,
                'message' => 'Thiếu thông tin bắt buộc'
            ]);
        }

        $lichLamViec = LichLamViec::find($request->id);
        if (!$lichLamViec) {
            return response()->json([
                'status' => false,
                'message' => 'Lịch làm việc không tồn tại'
            ]);
        }

        // Kiểm tra trùng lịch (loại trừ chính nó)
        $trungLich = $this->kiemTraTrungLich(
            $lichLamViec->id_bac_si,
            $lichLamViec->ngay_lam_viec,
            $request->thoi_gian_bat_dau,
            $request->thoi_gian_ket_thuc,
            $request->id
        );

        if ($trungLich) {
            return response()->json([
                'status' => false,
                'message' => 'Thời gian này đã có lịch làm việc hoặc lịch hẹn'
            ]);
        }

        try {
            $lichLamViec->update([
                'thoi_gian_bat_dau' => $request->thoi_gian_bat_dau,
                'thoi_gian_ket_thuc' => $request->thoi_gian_ket_thuc
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Cập nhật lịch làm việc thành công'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }
    public function deleteLichLamViec(Request $request)
    {
        if (empty($request->id)) {
            return response()->json([
                'status' => false,
                'message' => 'Thiếu ID lịch làm việc'
            ]);
        }

        $lichLamViec = LichLamViec::find($request->id);
        if (!$lichLamViec) {
            return response()->json([
                'status' => false,
                'message' => 'Lịch làm việc không tồn tại'
            ]);
        }

        // Kiểm tra xem có lịch hẹn nào đã đặt vào thời gian này không
        $coLichHen = ChiTietDatLich::where('id_bac_si', $lichLamViec->id_bac_si)
            ->whereDate('thoi_gian_bat_dau', $lichLamViec->ngay_lam_viec)
            ->whereTime('thoi_gian_bat_dau', '>=', $lichLamViec->thoi_gian_bat_dau)
            ->whereTime('thoi_gian_bat_dau', '<', $lichLamViec->thoi_gian_ket_thuc)
            ->exists();

        if ($coLichHen) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể xóa lịch làm việc đã có bệnh nhân đặt hẹn'
            ]);
        }

        try {
            $lichLamViec->delete();

            return response()->json([
                'status' => true,
                'message' => 'Xóa lịch làm việc thành công'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }
    public function kiemTraTrungLich($idBacSi, $ngayLamViec, $thoiGianBatDau, $thoiGianKetThuc, $excludeId = null)
    {
        $query = LichLamViec::where('id_bac_si', $idBacSi)
            ->where('ngay_lam_viec', $ngayLamViec)
            ->where(function($q) use ($thoiGianBatDau, $thoiGianKetThuc) {
                $q->where(function($subQ) use ($thoiGianBatDau, $thoiGianKetThuc) {
                    $subQ->where('thoi_gian_bat_dau', '<', $thoiGianKetThuc)
                          ->where('thoi_gian_ket_thuc', '>', $thoiGianBatDau);
                });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $trungLichHen = ChiTietDatLich::where('id_bac_si', $idBacSi)
            ->whereDate('thoi_gian_bat_dau', $ngayLamViec)
            ->where(function($q) use ($thoiGianBatDau, $thoiGianKetThuc) {
                $q->where(function($subQ) use ($thoiGianBatDau, $thoiGianKetThuc) {
                    $subQ->where('thoi_gian_bat_dau', '<', $thoiGianKetThuc)
                          ->where('thoi_gian_ket_thuc', '>', $thoiGianBatDau);
                });
            })
            ->exists();

        return $query->exists() || $trungLichHen;
    }
}
