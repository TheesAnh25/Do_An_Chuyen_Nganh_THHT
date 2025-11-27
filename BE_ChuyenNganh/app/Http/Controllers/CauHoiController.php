<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CauHoiBaiHoc;

class CauHoiController extends Controller
{
    // 1. Lấy danh sách câu hỏi theo bài học
    public function getData(Request $request)
    {
        $query = CauHoiBaiHoc::with('baiHoc');

        if ($request->has('id_bai_hoc')) {
            $query->where('id_bai_hoc', $request->id_bai_hoc);
        }

        $data = $query->get();

        return response()->json([
            'status' => 1,
            'data' => $data
        ]);
    }

    // 2. Lấy 1 câu hỏi để sửa
    public function edit($id)
    {
        $cauHoi = CauHoiBaiHoc::find($id);
        if ($cauHoi) {
            // Giải mã JSON để Frontend dễ hiển thị
            // $cauHoi->lua_chon = json_decode($cauHoi->lua_chon);
            return response()->json(['status' => 1, 'data' => $cauHoi]);
        }
        return response()->json(['status' => 0, 'message' => 'Không tìm thấy câu hỏi'], 404);
    }

    // 3. Thêm câu hỏi
    public function store(Request $request)
    {
        $request->validate([
            'id_bai_hoc'  => 'required|exists:bai_hocs,id',
            'cau_hoi'     => 'required|string',
            'lua_chon'    => 'required', // Frontend gửi lên mảng object hoặc JSON string
            'dap_an_dung' => 'required|string',
        ]);

        // Xử lý lua_chon: Nếu frontend gửi mảng, Laravel tự cast sang JSON nếu model khai báo cast.
        // Nếu chưa khai báo cast, ta encode tay:
        $luaChon = is_array($request->lua_chon) ? json_encode($request->lua_chon, JSON_UNESCAPED_UNICODE) : $request->lua_chon;

        CauHoiBaiHoc::create([
            'id_bai_hoc'  => $request->id_bai_hoc,
            'cau_hoi'     => $request->cau_hoi,
            'lua_chon'    => $luaChon,
            'dap_an_dung' => $request->dap_an_dung,
        ]);

        return response()->json(['status' => 1, 'message' => 'Thêm câu hỏi thành công']);
    }

    // 4. Cập nhật câu hỏi
    public function update(Request $request)
    {
        $request->validate(['id' => 'required|exists:cau_hoi_bai_hocs,id']);

        $cauHoi = CauHoiBaiHoc::find($request->id);

        $luaChon = is_array($request->lua_chon) ? json_encode($request->lua_chon, JSON_UNESCAPED_UNICODE) : $request->lua_chon;

        $cauHoi->update([
            'cau_hoi'     => $request->cau_hoi,
            'lua_chon'    => $luaChon,
            'dap_an_dung' => $request->dap_an_dung,
        ]);

        return response()->json(['status' => 1, 'message' => 'Cập nhật câu hỏi thành công']);
    }

    // 5. Xóa câu hỏi
    public function destroy(Request $request)
    {
        CauHoiBaiHoc::where('id', $request->id)->delete();
        return response()->json(['status' => 1, 'message' => 'Xóa câu hỏi thành công']);
    }
}
