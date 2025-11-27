<?php

namespace App\Http\Controllers;


use App\Models\LoaiKhoaHoc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BaiHoc;
use App\Models\DangKyKhoaHoc;
use App\Models\TienTrinhHoc;

class BaiHocController extends Controller
{
    // 1. Lấy danh sách bài học (Có thể lọc theo khóa học)
    public function getData(Request $request)
    {
        $query = BaiHoc::with('khoaHoc'); // Kèm thông tin khóa học

        // Nếu có truyền id_khoa_hoc thì lọc
        if ($request->has('id_bai_hoc')) {
            $query->where('id_bai_hoc', $request->id_bai_hoc);
        }

        $data = $query->orderBy('thu_tu', 'asc')->get();

        return response()->json([
            'status' => 1,
            'data' => $data
        ]);
    }

    // 2. Lấy chi tiết 1 bài học để sửa (Edit)
    public function edit($id)
    {
        $baiHoc = BaiHoc::find($id);

        if ($baiHoc) {
            return response()->json([
                'status' => 1,
                'data'   => $baiHoc
            ]);
        } else {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy bài học!'], 404);
        }
    }

    // 3. Thêm mới bài học (Store)
    public function store(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'id_khoa_hoc' => 'required|exists:loai_khoa_hocs,id', // Bắt buộc và phải có trong bảng khóa học
            'ten_bai_hoc' => 'required|string|max:255',
            'thu_tu'      => 'required|integer',
            'video_url'   => 'nullable|string',
        ]);

        $baiHoc = BaiHoc::create([
            'id_khoa_hoc' => $request->id_khoa_hoc,
            'ten_bai_hoc' => $request->ten_bai_hoc,
            'tom_tat'     => $request->tom_tat,
            'noi_dung'    => $request->noi_dung,
            'video_url'   => $request->video_url, 
            'thu_tu'      => $request->thu_tu,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm bài học: ' . $baiHoc->ten_bai_hoc . ' thành công.'
        ]);
    }

    // 4. Cập nhật bài học (Update)
    public function update(Request $request)
    {
        // Validate
        $request->validate([
            'id'          => 'required|exists:bai_hocs,id',
            'ten_bai_hoc' => 'required|string|max:255',
        ]);

        $baiHoc = BaiHoc::find($request->id);

        $baiHoc->update([
            'id_khoa_hoc' => $request->id_khoa_hoc,
            'ten_bai_hoc' => $request->ten_bai_hoc,
            'tom_tat'     => $request->tom_tat,
            'noi_dung'    => $request->noi_dung,
            'video_url'   => $request->video_url,
            'thu_tu'      => $request->thu_tu,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật bài học thành công.'
        ]);
    }

    // 5. Xóa bài học (Destroy)
    public function destroy(Request $request)
    {
        $request->validate(['id' => 'required|exists:bai_hocs,id']);

        $baiHoc = BaiHoc::find($request->id);
        $ten = $baiHoc->ten_bai_hoc;
        $baiHoc->delete();

        return response()->json([
            'status'  => 1,
            'message' => 'Đã xóa bài học: ' . $ten
        ]);
    }


    public function getLessonDetails($id)
    {
        $user = Auth::guard('sanctum')->user();

        // 1. Tìm bài học trong Database
        // with('cauHois'): Eager loading để lấy luôn câu hỏi trắc nghiệm đi kèm
        $baiHoc = BaiHoc::with('cauHois')->find($id);

        if (!$baiHoc) {
            return response()->json(['status' => 0, 'message' => 'Bài học không tồn tại.'], 404);
        }

        // 2. BẢO MẬT: Kiểm tra xem User đã mua khóa học chứa bài học này chưa?
        // Logic: Tìm xem user có đơn đăng ký thành công cho khóa học của bài này không
        $daMua = DangKyKhoaHoc::where('id_khach_hang', $user->id)
                    ->where('id_khoa_hoc', $baiHoc->id_khoa_hoc)
                    ->where('trang_thai_thanh_toan', 1) // 1 = Đã thanh toán
                    ->exists();

        // Mở comment dòng dưới nếu muốn chặn người chưa mua (đối với bài học FREE thì có thể bỏ qua)
        // if (!$daMua) {
        //    return response()->json(['status' => 0, 'message' => 'Bạn chưa mua khóa học này.'], 403);
        // }

        return response()->json([
            'status' => 1,
            'message' => 'Tải bài học thành công.',
            'data' => [
                'id' => $baiHoc->id,
                'id_khoa_hoc' => $baiHoc->id_khoa_hoc,
                'tieu_de' => $baiHoc->ten_bai_hoc,
                'tom_tat' => $baiHoc->tom_tat,
                'video_url' => $baiHoc->video_url,
                // Map dữ liệu câu hỏi cho giống cấu trúc Frontend cần
                'quiz_questions' => $baiHoc->cauHois->map(function($q) {
                    return [
                        'id' => $q->id,
                        'text' => $q->cau_hoi,
                        'options' => json_decode($q->lua_chon), // Giải mã JSON từ DB
                        // Không trả về 'correct_answer' để tránh lộ đáp án ở Frontend (soi code là thấy)
                    ];
                }),
                'bai_tap' => [
                    'noi_dung' => $baiHoc->noi_dung // Nội dung bài tập thực hành
                ]
            ],
        ]);
    }

    /**
     * Nộp bài và chấm điểm (Lấy đáp án từ DB để so sánh)
     */
    public function submitQuiz(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        $lessonId = $request->input('id_bai_hoc');
        $submittedAnswers = $request->input('answers');

        $baiHoc = BaiHoc::with('cauHois')->find($lessonId);

        if (!$baiHoc) {
            return response()->json(['status' => 0, 'message' => 'Bài học không tồn tại.'], 404);
        }

        $correctCount = 0;
        $totalQuestions = $baiHoc->cauHois->count();

        // Duyệt qua từng câu trả lời của user
        foreach ($submittedAnswers as $submitted) {
            // Tìm câu hỏi tương ứng trong DB
            $questionInDb = $baiHoc->cauHois->firstWhere('id', $submitted['id']);

            // So sánh đáp án
            if ($questionInDb && $questionInDb->dap_an_dung === $submitted['answer']) {
                $correctCount++;
            }
        }

        return response()->json([
            'status' => 1,
            'message' => 'Nộp bài thành công.',
            'total_questions' => $totalQuestions,
            'correct_count' => $correctCount,
            'pass' => $correctCount >= ($totalQuestions / 2) // Ví dụ: đúng 50% là qua
        ]);
    }

    /**
     * Lưu tiến trình học
     */
    public function markCompleted(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        $lessonId = $request->input('id_bai_hoc');

        // Sử dụng Model TienTrinhHoc (cần tạo bảng tien_trinh_hocs: id, user_id, lesson_id, created_at)
        // updateOrInsert: Nếu chưa có thì thêm, có rồi thì thôi (hoặc update ngày)
        TienTrinhHoc::updateOrInsert(
            ['id_khach_hang' => $user->id, 'id_bai_hoc' => $lessonId],
            ['updated_at' => now()]
        );

        return response()->json([
            'status' => 1,
            'message' => 'Đã lưu tiến trình học.',
        ]);
    }

    // Giữ nguyên các hàm cũ (getLessonDetails...) của bạn ở dưới nếu cần dùng cho Client
}
