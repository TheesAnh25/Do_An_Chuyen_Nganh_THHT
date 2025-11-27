<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DangKyKhoaHoc;
use App\Models\KhoaHoc;
use App\Models\KhachHang;
use App\Models\LoaiKhoaHoc;
use Carbon\Carbon;

class ThongKeController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', 'all'); // Mặc định lấy tất cả tháng
        $courseId = $request->input('course_id', 'all'); // Mặc định lấy tổng quát

        // 1. Khởi tạo Query cơ bản (đã thanh toán)
        $query = DangKyKhoaHoc::where('trang_thai_thanh_toan', 1);

        // 2. Lọc theo KHÓA HỌC
        if ($courseId !== 'all' && $courseId != 0) {
            $query->where('id_khoa_hoc', $courseId);
        }

        // 3. Lọc theo THÁNG (trong năm hiện tại)
        if ($month !== 'all') {
            $query->whereMonth('created_at', $month)
                  ->whereYear('created_at', Carbon::now()->year);
        }

        // 4. Tính toán số liệu thống kê (Stats Cards)
        // clone() dùng để sao chép query để không ảnh hưởng query gốc
        $tongTien = (clone $query)->sum('gia_thanh_toan');
        $donHangMoi = (clone $query)->count();
        $nguoiDungMoi = (clone $query)->distinct('id_khach_hang')->count('id_khach_hang');

        // 5. Dữ liệu biểu đồ (Doanh thu theo ngày trong khoảng thời gian đã lọc)
        // Nếu chọn 'all' tháng -> Hiển thị 12 tháng. Nếu chọn tháng cụ thể -> Hiển thị các ngày trong tháng.
        $chartLabels = [];
        $chartData = [];

        if ($month === 'all') {
            // Thống kê theo 12 tháng
            for ($m = 1; $m <= 12; $m++) {
                $revenue = (clone $query)->whereMonth('created_at', $m)->sum('gia_thanh_toan');
                $chartLabels[] = "T$m";
                $chartData[] = $revenue;
            }
        } else {
            // Thống kê theo ngày trong tháng đã chọn
            $daysInMonth = Carbon::createFromDate(null, $month, 1)->daysInMonth;
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $revenue = (clone $query)->whereDay('created_at', $d)->sum('gia_thanh_toan');
                $chartLabels[] = "$d/$month";
                $chartData[] = $revenue;
            }
        }

        // 6. Lấy danh sách khóa học để hiển thị Sidebar
        $coursesList = LoaiKhoaHoc::select('id', 'ten_khoa_hoc as name')->get();

        return response()->json([
            'status' => 1,
            'stats' => [
                'newOrders' => $donHangMoi,
                'totalAmount' => $tongTien,
                'newUsers' => $nguoiDungMoi
            ],
            'chart' => [
                'labels' => $chartLabels,
                'data' => $chartData
            ],
            'courses' => $coursesList
        ]);
    }
}
