<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietDatLichSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chi_tiet_dat_lichs')->truncate();

        DB::table('chi_tiet_dat_lichs')->insert([
            // 1) Tim mạch - Bác sĩ 1
            ['id_phieu_dat_lich' => 1,  'id_bac_si' => 1,  'thoi_gian_bat_dau' => '2025-01-15 08:00:00', 'thoi_gian_ket_thuc' => '2025-01-15 08:30:00', 'so_sao_danh_gia' => 5, 'don_thuoc' => 'Amlodipine 5mg, Aspirin 81mg', 'chuan_doan' => 'Tăng huyết áp độ 1', 'ghi_chu' => 'Theo dõi huyết áp tại nhà', 'thoi_gian_ket_thuc_kham' => '2025-01-15 08:30:00', 'nhan_xet' => 'Bác sĩ rất tận tình', 'ngay_danh_gia' => '2025-01-15'],
            // 2) Da liễu - Bác sĩ 2
            ['id_phieu_dat_lich' => 2,  'id_bac_si' => 2,  'thoi_gian_bat_dau' => '2025-01-15 09:00:00', 'thoi_gian_ket_thuc' => '2025-01-15 09:30:00', 'so_sao_danh_gia' => 4, 'don_thuoc' => 'Hydrocortisone kem, Cetirizine 10mg', 'chuan_doan' => 'Viêm da tiếp xúc dị ứng', 'ghi_chu' => 'Tránh tiếp xúc chất gây dị ứng', 'thoi_gian_ket_thuc_kham' => '2025-01-15 09:30:00', 'nhan_xet' => 'Phục vụ chuyên nghiệp', 'ngay_danh_gia' => '2025-01-15'],
            // 3) Nội tổng quát - Bác sĩ 3
            ['id_phieu_dat_lich' => 3,  'id_bac_si' => 3,  'thoi_gian_bat_dau' => '2025-01-16 10:00:00', 'thoi_gian_ket_thuc' => '2025-01-16 10:30:00', 'so_sao_danh_gia' => 5, 'don_thuoc' => 'Paracetamol 500mg, Vitamin C', 'chuan_doan' => 'Nhiễm virus đường hô hấp', 'ghi_chu' => 'Uống nhiều nước, nghỉ ngơi', 'thoi_gian_ket_thuc_kham' => '2025-01-16 10:30:00', 'nhan_xet' => 'Hài lòng với dịch vụ', 'ngay_danh_gia' => '2025-01-16'],
            // 4) Nhi - Bác sĩ 4
            ['id_phieu_dat_lich' => 4,  'id_bac_si' => 4,  'thoi_gian_bat_dau' => '2025-01-16 11:00:00', 'thoi_gian_ket_thuc' => '2025-01-16 11:30:00', 'so_sao_danh_gia' => 4, 'don_thuoc' => 'Thuốc ho thảo dược, hạ sốt', 'chuan_doan' => 'Viêm đường hô hấp trên ở trẻ', 'ghi_chu' => 'Uống ấm, theo dõi nhiệt độ', 'thoi_gian_ket_thuc_kham' => '2025-01-16 11:30:00', 'nhan_xet' => 'Rất tốt', 'ngay_danh_gia' => '2025-01-16'],
            // 5) Mắt - Bác sĩ 5
            ['id_phieu_dat_lich' => 5,  'id_bac_si' => 5,  'thoi_gian_bat_dau' => '2025-01-17 13:00:00', 'thoi_gian_ket_thuc' => '2025-01-17 13:30:00', 'so_sao_danh_gia' => 5, 'don_thuoc' => 'Nhỏ mắt Chloramphenicol', 'chuan_doan' => 'Viêm kết mạc cấp', 'ghi_chu' => 'Giữ vệ sinh mắt, tránh dụi mắt', 'thoi_gian_ket_thuc_kham' => '2025-01-17 13:30:00', 'nhan_xet' => 'Bác sĩ tận tình', 'ngay_danh_gia' => '2025-01-17'],
            // 6) Sản phụ khoa - Bác sĩ 6
            ['id_phieu_dat_lich' => 6,  'id_bac_si' => 6,  'thoi_gian_bat_dau' => '2025-01-17 14:00:00', 'thoi_gian_ket_thuc' => '2025-01-17 14:30:00', 'so_sao_danh_gia' => 4, 'don_thuoc' => 'Fluconazole 150mg, Clotrimazole kem', 'chuan_doan' => 'Viêm âm đạo do nấm', 'ghi_chu' => 'Giữ vệ sinh, tránh đồ bó sát', 'thoi_gian_ket_thuc_kham' => '2025-01-17 14:30:00', 'nhan_xet' => 'Tư vấn rõ ràng', 'ngay_danh_gia' => '2025-01-17'],
            // 7) Thần kinh - Bác sĩ 7
            ['id_phieu_dat_lich' => 7,  'id_bac_si' => 7,  'thoi_gian_bat_dau' => '2025-01-17 15:00:00', 'thoi_gian_ket_thuc' => '2025-01-17 15:30:00', 'so_sao_danh_gia' => 5, 'don_thuoc' => 'Eperisone 50mg, Paracetamol 500mg', 'chuan_doan' => 'Đau đầu căng cơ', 'ghi_chu' => 'Nghỉ ngơi, giảm căng thẳng', 'thoi_gian_ket_thuc_kham' => '2025-01-17 15:30:00', 'nhan_xet' => 'Bác sĩ nhẹ nhàng', 'ngay_danh_gia' => '2025-01-17'],
            // 8) Răng Hàm Mặt - Bác sĩ 8
            ['id_phieu_dat_lich' => 8,  'id_bac_si' => 8,  'thoi_gian_bat_dau' => '2025-01-17 16:00:00', 'thoi_gian_ket_thuc' => '2025-01-17 16:30:00', 'so_sao_danh_gia' => 4, 'don_thuoc' => 'Amoxicillin 500mg, súc miệng Chlorhexidine', 'chuan_doan' => 'Viêm nha chu', 'ghi_chu' => 'Lấy cao răng, vệ sinh răng miệng', 'thoi_gian_ket_thuc_kham' => '2025-01-17 16:30:00', 'nhan_xet' => 'Khá hài lòng', 'ngay_danh_gia' => '2025-01-17'],
            // 9) Chấn thương chỉnh hình - Bác sĩ 9
            ['id_phieu_dat_lich' => 9,  'id_bac_si' => 9,  'thoi_gian_bat_dau' => '2025-01-17 17:00:00', 'thoi_gian_ket_thuc' => '2025-01-17 17:30:00', 'so_sao_danh_gia' => 3, 'don_thuoc' => 'Meloxicam 7.5mg, Glucosamine', 'chuan_doan' => 'Thoái hóa khớp gối', 'ghi_chu' => 'Vật lý trị liệu, giảm cân', 'thoi_gian_ket_thuc_kham' => '2025-01-17 17:30:00', 'nhan_xet' => 'Cần theo dõi thêm', 'ngay_danh_gia' => '2025-01-17'],
            // 10) Tâm thần - Bác sĩ 10
            ['id_phieu_dat_lich' => 10, 'id_bac_si' => 10, 'thoi_gian_bat_dau' => '2025-01-17 18:00:00', 'thoi_gian_ket_thuc' => '2025-01-17 18:30:00', 'so_sao_danh_gia' => 5, 'don_thuoc' => 'Sertraline 50mg', 'chuan_doan' => 'Rối loạn lo âu lan tỏa', 'ghi_chu' => 'Tập thở, CBT', 'thoi_gian_ket_thuc_kham' => '2025-01-17 18:30:00', 'nhan_xet' => 'Rất hài lòng', 'ngay_danh_gia' => '2025-01-17'],
            // 11) Ung bướu - Bác sĩ 11
            ['id_phieu_dat_lich' => 11, 'id_bac_si' => 11, 'thoi_gian_bat_dau' => '2025-01-17 19:00:00', 'thoi_gian_ket_thuc' => '2025-01-17 19:30:00', 'so_sao_danh_gia' => 4, 'don_thuoc' => 'Hẹn tầm soát thêm', 'chuan_doan' => 'U vú nghi lành tính (theo dõi)', 'ghi_chu' => 'Chụp nhũ ảnh, siêu âm vú', 'thoi_gian_ket_thuc_kham' => '2025-01-17 19:30:00', 'nhan_xet' => 'Ổn', 'ngay_danh_gia' => '2025-01-17'],
        ]);

        // Bổ sung 50 chi tiết tương ứng phiếu 21 -> 70 (gọi insert riêng để tránh mismatch cột)
        DB::table('chi_tiet_dat_lichs')->insert([
            ['id_phieu_dat_lich' => 21, 'id_bac_si' => 1,  'thoi_gian_bat_dau' => '2025-09-01 08:00:00', 'thoi_gian_ket_thuc' => '2025-09-01 08:30:00', 'chuan_doan' => 'Tăng huyết áp độ 1', 'don_thuoc' => 'Amlodipine 5mg, Aspirin 81mg', 'ghi_chu' => 'Theo dõi huyết áp tại nhà'],
            ['id_phieu_dat_lich' => 22, 'id_bac_si' => 2,  'thoi_gian_bat_dau' => '2025-09-01 08:30:00', 'thoi_gian_ket_thuc' => '2025-09-01 09:00:00', 'chuan_doan' => 'Viêm da cơ địa', 'don_thuoc' => 'Cetirizine 10mg, Hydrocortisone kem', 'ghi_chu' => 'Tránh dị nguyên, dưỡng ẩm'],
            ['id_phieu_dat_lich' => 23, 'id_bac_si' => 3,  'thoi_gian_bat_dau' => '2025-09-01 09:00:00', 'thoi_gian_ket_thuc' => '2025-09-01 09:30:00', 'chuan_doan' => 'Rối loạn tiêu hoá', 'don_thuoc' => 'Domperidone, Oresol', 'ghi_chu' => 'Ăn mềm, uống đủ nước'],
            ['id_phieu_dat_lich' => 24, 'id_bac_si' => 4,  'thoi_gian_bat_dau' => '2025-09-01 09:30:00', 'thoi_gian_ket_thuc' => '2025-09-01 10:00:00', 'chuan_doan' => 'Khám tổng quát', 'don_thuoc' => 'Vitamin tổng hợp', 'ghi_chu' => 'Theo dõi kết quả xét nghiệm'],
            ['id_phieu_dat_lich' => 25, 'id_bac_si' => 5,  'thoi_gian_bat_dau' => '2025-09-01 10:00:00', 'thoi_gian_ket_thuc' => '2025-09-01 10:30:00', 'chuan_doan' => 'Khô mắt/viêm kết mạc', 'don_thuoc' => 'Nước mắt nhân tạo, Chloramphenicol', 'ghi_chu' => 'Giữ vệ sinh mắt'],
            ['id_phieu_dat_lich' => 26, 'id_bac_si' => 6,  'thoi_gian_bat_dau' => '2025-09-01 10:30:00', 'thoi_gian_ket_thuc' => '2025-09-01 11:00:00', 'chuan_doan' => 'Theo dõi thai', 'don_thuoc' => 'Sắt, acid folic', 'ghi_chu' => 'Khám định kỳ theo hẹn'],
            ['id_phieu_dat_lich' => 27, 'id_bac_si' => 7,  'thoi_gian_bat_dau' => '2025-09-01 11:00:00', 'thoi_gian_ket_thuc' => '2025-09-01 11:30:00', 'chuan_doan' => 'Đau đầu căng cơ', 'don_thuoc' => 'Paracetamol, Eperisone', 'ghi_chu' => 'Nghỉ ngơi, giảm stress'],
            ['id_phieu_dat_lich' => 28, 'id_bac_si' => 8,  'thoi_gian_bat_dau' => '2025-09-01 11:30:00', 'thoi_gian_ket_thuc' => '2025-09-01 12:00:00', 'chuan_doan' => 'Viêm nha chu', 'don_thuoc' => 'Amoxicillin, Chlorhexidine', 'ghi_chu' => 'Vệ sinh răng miệng đúng cách'],
            ['id_phieu_dat_lich' => 29, 'id_bac_si' => 9,  'thoi_gian_bat_dau' => '2025-09-01 12:00:00', 'thoi_gian_ket_thuc' => '2025-09-01 12:30:00', 'chuan_doan' => 'Đau khớp gối', 'don_thuoc' => 'Meloxicam, Glucosamine', 'ghi_chu' => 'Tập VLTL, kiểm soát cân nặng'],
            ['id_phieu_dat_lich' => 30, 'id_bac_si' => 10, 'thoi_gian_bat_dau' => '2025-09-01 12:30:00', 'thoi_gian_ket_thuc' => '2025-09-01 13:00:00', 'chuan_doan' => 'Rối loạn lo âu', 'don_thuoc' => 'Sertraline 50mg', 'ghi_chu' => 'Liệu pháp CBT, ngủ đúng giờ'],
            ['id_phieu_dat_lich' => 31, 'id_bac_si' => 11, 'thoi_gian_bat_dau' => '2025-09-02 08:00:00', 'thoi_gian_ket_thuc' => '2025-09-02 08:30:00', 'chuan_doan' => 'Theo dõi u lành', 'don_thuoc' => 'Hẹn tầm soát', 'ghi_chu' => 'Siêu âm/nhũ ảnh định kỳ'],
            ['id_phieu_dat_lich' => 32, 'id_bac_si' => 12, 'thoi_gian_bat_dau' => '2025-09-02 08:30:00', 'thoi_gian_ket_thuc' => '2025-09-02 09:00:00', 'chuan_doan' => 'Hen nhẹ', 'don_thuoc' => 'Salbutamol xịt', 'ghi_chu' => 'Tránh dị nguyên hô hấp'],
            ['id_phieu_dat_lich' => 33, 'id_bac_si' => 13, 'thoi_gian_bat_dau' => '2025-09-02 09:00:00', 'thoi_gian_ket_thuc' => '2025-09-02 09:30:00', 'chuan_doan' => 'Căng cơ cổ', 'don_thuoc' => 'NSAIDs liều thấp', 'ghi_chu' => 'Giãn cơ, tư thế đúng'],
            ['id_phieu_dat_lich' => 34, 'id_bac_si' => 14, 'thoi_gian_bat_dau' => '2025-09-02 09:30:00', 'thoi_gian_ket_thuc' => '2025-09-02 10:00:00', 'chuan_doan' => 'Rối loạn nội tiết', 'don_thuoc' => 'Bổ sung hormon', 'ghi_chu' => 'Theo dõi chu kỳ'],
            ['id_phieu_dat_lich' => 35, 'id_bac_si' => 15, 'thoi_gian_bat_dau' => '2025-09-02 10:00:00', 'thoi_gian_ket_thuc' => '2025-09-02 10:30:00', 'chuan_doan' => 'Viêm mũi dị ứng', 'don_thuoc' => 'Loratadine, Mometasone xịt', 'ghi_chu' => 'Tránh bụi phấn'],
            ['id_phieu_dat_lich' => 36, 'id_bac_si' => 1,  'thoi_gian_bat_dau' => '2025-09-02 10:30:00', 'thoi_gian_ket_thuc' => '2025-09-02 11:00:00', 'chuan_doan' => 'Tăng huyết áp độ 1', 'don_thuoc' => 'Amlodipine 5mg, Aspirin 81mg', 'ghi_chu' => 'Theo dõi huyết áp tại nhà'],
            ['id_phieu_dat_lich' => 37, 'id_bac_si' => 2,  'thoi_gian_bat_dau' => '2025-02-02 11:00:00', 'thoi_gian_ket_thuc' => '2025-02-02 11:30:00', 'chuan_doan' => 'Viêm da cơ địa', 'don_thuoc' => 'Cetirizine 10mg, Hydrocortisone kem', 'ghi_chu' => 'Tránh dị nguyên, dưỡng ẩm'],
            ['id_phieu_dat_lich' => 38, 'id_bac_si' => 3,  'thoi_gian_bat_dau' => '2025-02-02 11:30:00', 'thoi_gian_ket_thuc' => '2025-02-02 12:00:00', 'chuan_doan' => 'Rối loạn tiêu hoá', 'don_thuoc' => 'Domperidone, Oresol', 'ghi_chu' => 'Ăn mềm, uống đủ nước'],
            ['id_phieu_dat_lich' => 39, 'id_bac_si' => 4,  'thoi_gian_bat_dau' => '2025-09-02 12:00:00', 'thoi_gian_ket_thuc' => '2025-09-02 12:30:00', 'chuan_doan' => 'Khám tổng quát', 'don_thuoc' => 'Vitamin tổng hợp', 'ghi_chu' => 'Theo dõi kết quả xét nghiệm'],
            ['id_phieu_dat_lich' => 40, 'id_bac_si' => 5,  'thoi_gian_bat_dau' => '2025-09-02 12:30:00', 'thoi_gian_ket_thuc' => '2025-09-02 13:00:00', 'chuan_doan' => 'Khô mắt/viêm kết mạc', 'don_thuoc' => 'Nước mắt nhân tạo, Chloramphenicol', 'ghi_chu' => 'Giữ vệ sinh mắt'],
            ['id_phieu_dat_lich' => 41, 'id_bac_si' => 6,  'thoi_gian_bat_dau' => '2025-09-03 08:00:00', 'thoi_gian_ket_thuc' => '2025-09-03 08:30:00', 'chuan_doan' => 'Theo dõi thai', 'don_thuoc' => 'Sắt, acid folic', 'ghi_chu' => 'Khám định kỳ theo hẹn'],
            ['id_phieu_dat_lich' => 42, 'id_bac_si' => 7,  'thoi_gian_bat_dau' => '2025-09-03 08:30:00', 'thoi_gian_ket_thuc' => '2025-09-03 09:00:00', 'chuan_doan' => 'Đau đầu căng cơ', 'don_thuoc' => 'Paracetamol, Eperisone', 'ghi_chu' => 'Nghỉ ngơi, giảm stress'],
            ['id_phieu_dat_lich' => 43, 'id_bac_si' => 8,  'thoi_gian_bat_dau' => '2025-09-03 09:00:00', 'thoi_gian_ket_thuc' => '2025-09-03 09:30:00', 'chuan_doan' => 'Viêm nha chu', 'don_thuoc' => 'Amoxicillin, Chlorhexidine', 'ghi_chu' => 'Vệ sinh răng miệng đúng cách'],
            ['id_phieu_dat_lich' => 44, 'id_bac_si' => 9,  'thoi_gian_bat_dau' => '2025-09-03 09:30:00', 'thoi_gian_ket_thuc' => '2025-09-03 10:00:00', 'chuan_doan' => 'Đau khớp gối', 'don_thuoc' => 'Meloxicam, Glucosamine', 'ghi_chu' => 'Tập VLTL, kiểm soát cân nặng'],
            ['id_phieu_dat_lich' => 45, 'id_bac_si' => 10, 'thoi_gian_bat_dau' => '2025-09-03 10:00:00', 'thoi_gian_ket_thuc' => '2025-09-03 10:30:00', 'chuan_doan' => 'Rối loạn lo âu', 'don_thuoc' => 'Sertraline 50mg', 'ghi_chu' => 'Liệu pháp CBT, ngủ đúng giờ'],
            ['id_phieu_dat_lich' => 46, 'id_bac_si' => 11, 'thoi_gian_bat_dau' => '2025-09-03 10:30:00', 'thoi_gian_ket_thuc' => '2025-09-03 11:00:00', 'chuan_doan' => 'Theo dõi u lành', 'don_thuoc' => 'Hẹn tầm soát', 'ghi_chu' => 'Siêu âm/nhũ ảnh định kỳ'],
            ['id_phieu_dat_lich' => 47, 'id_bac_si' => 12, 'thoi_gian_bat_dau' => '2025-09-03 11:00:00', 'thoi_gian_ket_thuc' => '2025-09-03 11:30:00', 'chuan_doan' => 'Hen nhẹ', 'don_thuoc' => 'Salbutamol xịt', 'ghi_chu' => 'Tránh dị nguyên hô hấp'],
            ['id_phieu_dat_lich' => 48, 'id_bac_si' => 13, 'thoi_gian_bat_dau' => '2025-09-03 11:30:00', 'thoi_gian_ket_thuc' => '2025-09-03 12:00:00', 'chuan_doan' => 'Căng cơ cổ', 'don_thuoc' => 'NSAIDs liều thấp', 'ghi_chu' => 'Giãn cơ, tư thế đúng'],
            ['id_phieu_dat_lich' => 49, 'id_bac_si' => 14, 'thoi_gian_bat_dau' => '2025-09-03 12:00:00', 'thoi_gian_ket_thuc' => '2025-09-03 12:30:00', 'chuan_doan' => 'Rối loạn nội tiết', 'don_thuoc' => 'Bổ sung hormon', 'ghi_chu' => 'Theo dõi chu kỳ'],
            ['id_phieu_dat_lich' => 50, 'id_bac_si' => 15, 'thoi_gian_bat_dau' => '2025-09-03 12:30:00', 'thoi_gian_ket_thuc' => '2025-09-03 13:00:00', 'chuan_doan' => 'Viêm mũi dị ứng', 'don_thuoc' => 'Loratadine, Mometasone xịt', 'ghi_chu' => 'Tránh bụi phấn'],
            ['id_phieu_dat_lich' => 51, 'id_bac_si' => 1,  'thoi_gian_bat_dau' => '2025-09-04 08:00:00', 'thoi_gian_ket_thuc' => '2025-09-04 08:30:00', 'chuan_doan' => 'Tăng huyết áp độ 1', 'don_thuoc' => 'Amlodipine 5mg, Aspirin 81mg', 'ghi_chu' => 'Theo dõi huyết áp tại nhà'],
            ['id_phieu_dat_lich' => 52, 'id_bac_si' => 2,  'thoi_gian_bat_dau' => '2025-09-04 08:30:00', 'thoi_gian_ket_thuc' => '2025-09-04 09:00:00', 'chuan_doan' => 'Viêm da cơ địa', 'don_thuoc' => 'Cetirizine 10mg, Hydrocortisone kem', 'ghi_chu' => 'Tránh dị nguyên, dưỡng ẩm'],
            ['id_phieu_dat_lich' => 53, 'id_bac_si' => 3,  'thoi_gian_bat_dau' => '2025-09-04 09:00:00', 'thoi_gian_ket_thuc' => '2025-09-04 09:30:00', 'chuan_doan' => 'Rối loạn tiêu hoá', 'don_thuoc' => 'Domperidone, Oresol', 'ghi_chu' => 'Ăn mềm, uống đủ nước'],
            ['id_phieu_dat_lich' => 54, 'id_bac_si' => 4,  'thoi_gian_bat_dau' => '2025-09-04 09:30:00', 'thoi_gian_ket_thuc' => '2025-09-04 10:00:00', 'chuan_doan' => 'Khám tổng quát', 'don_thuoc' => 'Vitamin tổng hợp', 'ghi_chu' => 'Theo dõi kết quả xét nghiệm'],
            ['id_phieu_dat_lich' => 55, 'id_bac_si' => 5,  'thoi_gian_bat_dau' => '2025-09-04 10:00:00', 'thoi_gian_ket_thuc' => '2025-09-04 10:30:00', 'chuan_doan' => 'Khô mắt/viêm kết mạc', 'don_thuoc' => 'Nước mắt nhân tạo, Chloramphenicol', 'ghi_chu' => 'Giữ vệ sinh mắt'],
            ['id_phieu_dat_lich' => 56, 'id_bac_si' => 6,  'thoi_gian_bat_dau' => '2025-09-04 10:30:00', 'thoi_gian_ket_thuc' => '2025-09-04 11:00:00', 'chuan_doan' => 'Theo dõi thai', 'don_thuoc' => 'Sắt, acid folic', 'ghi_chu' => 'Khám định kỳ theo hẹn'],
            ['id_phieu_dat_lich' => 57, 'id_bac_si' => 7,  'thoi_gian_bat_dau' => '2025-09-04 11:00:00', 'thoi_gian_ket_thuc' => '2025-09-04 11:30:00', 'chuan_doan' => 'Đau đầu căng cơ', 'don_thuoc' => 'Paracetamol, Eperisone', 'ghi_chu' => 'Nghỉ ngơi, giảm stress'],
            ['id_phieu_dat_lich' => 58, 'id_bac_si' => 8,  'thoi_gian_bat_dau' => '2025-09-04 11:30:00', 'thoi_gian_ket_thuc' => '2025-09-04 12:00:00', 'chuan_doan' => 'Viêm nha chu', 'don_thuoc' => 'Amoxicillin, Chlorhexidine', 'ghi_chu' => 'Vệ sinh răng miệng đúng cách'],
            ['id_phieu_dat_lich' => 59, 'id_bac_si' => 9,  'thoi_gian_bat_dau' => '2025-09-04 12:00:00', 'thoi_gian_ket_thuc' => '2025-09-04 12:30:00', 'chuan_doan' => 'Đau khớp gối', 'don_thuoc' => 'Meloxicam, Glucosamine', 'ghi_chu' => 'Tập VLTL, kiểm soát cân nặng'],
            ['id_phieu_dat_lich' => 60, 'id_bac_si' => 10, 'thoi_gian_bat_dau' => '2025-09-04 12:30:00', 'thoi_gian_ket_thuc' => '2025-09-04 13:00:00', 'chuan_doan' => 'Rối loạn lo âu', 'don_thuoc' => 'Sertraline 50mg', 'ghi_chu' => 'Liệu pháp CBT, ngủ đúng giờ'],
            ['id_phieu_dat_lich' => 61, 'id_bac_si' => 11, 'thoi_gian_bat_dau' => '2025-09-05 08:00:00', 'thoi_gian_ket_thuc' => '2025-09-05 08:30:00', 'chuan_doan' => 'Theo dõi u lành', 'don_thuoc' => 'Hẹn tầm soát', 'ghi_chu' => 'Siêu âm/nhũ ảnh định kỳ'],
            ['id_phieu_dat_lich' => 62, 'id_bac_si' => 12, 'thoi_gian_bat_dau' => '2025-10-14 08:30:00', 'thoi_gian_ket_thuc' => '2025-10-14 09:00:00', 'chuan_doan' => 'Hen nhẹ', 'don_thuoc' => 'Salbutamol xịt', 'ghi_chu' => 'Tránh dị nguyên hô hấp'],
            ['id_phieu_dat_lich' => 63, 'id_bac_si' => 13, 'thoi_gian_bat_dau' => '2025-10-15 09:00:00', 'thoi_gian_ket_thuc' => '2025-10-15 09:30:00', 'chuan_doan' => 'Căng cơ cổ', 'don_thuoc' => 'NSAIDs liều thấp', 'ghi_chu' => 'Giãn cơ, tư thế đúng'],
            ['id_phieu_dat_lich' => 64, 'id_bac_si' => 14, 'thoi_gian_bat_dau' => '2025-10-15 09:30:00', 'thoi_gian_ket_thuc' => '2025-10-15 10:00:00', 'chuan_doan' => 'Rối loạn nội tiết', 'don_thuoc' => 'Bổ sung hormon', 'ghi_chu' => 'Theo dõi chu kỳ'],
            ['id_phieu_dat_lich' => 65, 'id_bac_si' => 15, 'thoi_gian_bat_dau' => '2025-10-16 10:00:00', 'thoi_gian_ket_thuc' => '2025-10-16 10:30:00', 'chuan_doan' => 'Viêm mũi dị ứng', 'don_thuoc' => 'Loratadine, Mometasone xịt', 'ghi_chu' => 'Tránh bụi phấn'],
            ['id_phieu_dat_lich' => 66, 'id_bac_si' => 1,  'thoi_gian_bat_dau' => '2025-10-16 10:30:00', 'thoi_gian_ket_thuc' => '2025-10-16 11:00:00', 'chuan_doan' => 'Tăng huyết áp độ 1', 'don_thuoc' => 'Amlodipine 5mg, Aspirin 81mg', 'ghi_chu' => 'Theo dõi huyết áp tại nhà'],
            ['id_phieu_dat_lich' => 67, 'id_bac_si' => 2,  'thoi_gian_bat_dau' => '2025-10-17 11:00:00', 'thoi_gian_ket_thuc' => '2025-10-17 11:30:00', 'chuan_doan' => 'Viêm da cơ địa', 'don_thuoc' => 'Cetirizine 10mg, Hydrocortisone kem', 'ghi_chu' => 'Tránh dị nguyên, dưỡng ẩm'],
            ['id_phieu_dat_lich' => 68, 'id_bac_si' => 3,  'thoi_gian_bat_dau' => '2025-10-17 11:30:00', 'thoi_gian_ket_thuc' => '2025-10-17 12:00:00', 'chuan_doan' => 'Rối loạn tiêu hoá', 'don_thuoc' => 'Domperidone, Oresol', 'ghi_chu' => 'Ăn mềm, uống đủ nước'],
            ['id_phieu_dat_lich' => 69, 'id_bac_si' => 4,  'thoi_gian_bat_dau' => '2025-10-18 12:00:00', 'thoi_gian_ket_thuc' => '2025-10-18 12:30:00', 'chuan_doan' => 'Khám tổng quát', 'don_thuoc' => 'Vitamin tổng hợp', 'ghi_chu' => 'Theo dõi kết quả xét nghiệm'],
            ['id_phieu_dat_lich' => 70, 'id_bac_si' => 5,  'thoi_gian_bat_dau' => '2025-09-05 12:30:00', 'thoi_gian_ket_thuc' => '2025-09-05 13:00:00', 'chuan_doan' => 'Khô mắt/viêm kết mạc', 'don_thuoc' => 'Nước mắt nhân tạo, Chloramphenicol', 'ghi_chu' => 'Giữ vệ sinh mắt'],
        ]);
    }
}
