<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DanhGia;

class DanhGiaController extends Controller
{
    public function index() {
    // Lấy tất cả đánh giá, kèm tên khóa học và tên khách hàng
    $data = DanhGia::with(['khach_hang', 'khoa_hoc'])->orderBy('id', 'desc')->get();
    return response()->json(['status' => 1, 'data' => $data]);
}

public function destroy($id) {
    $danhGia = DanhGia::find($id);
    if ($danhGia) {
        $danhGia->delete();
        return response()->json(['status' => 1, 'message' => 'Đã xóa đánh giá']);
    }
    return response()->json(['status' => 0, 'message' => 'Không tìm thấy']);
}
}
