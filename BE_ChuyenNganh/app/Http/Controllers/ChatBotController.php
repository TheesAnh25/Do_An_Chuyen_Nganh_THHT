<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
// QUAN TRỌNG: Import đúng Model bạn vừa gửi
use App\Models\LoaiKhoaHoc;

class ChatBotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string']);
        $userMessage = $request->message;
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) return response()->json(['status' => 0, 'message' => 'Thiếu API Key'], 500);

        // --- BƯỚC 1: LẤY DỮ LIỆU CHI TIẾT TỪ DB ---
        // Lấy tất cả các trường quan trọng để AI có tư liệu trả lời
        $courses = LoaiKhoaHoc::select(
            'ten_khoa_hoc',
            'gia',
            'trinh_do',     // Mới thêm
            'thoi_gian',    // Mới thêm
            'hoc_duoc_gi',  // Mới thêm
            'mo_ta_ngan'
        )->get();

        // --- BƯỚC 2: TẠO NGỮ CẢNH (CONTEXT) CHI TIẾT ---
        $contextData = "Dưới đây là thông tin chi tiết các khóa học tại F3-DevTalk:\n\n";

        foreach ($courses as $c) {
            $price = number_format($c->gia, 0, ',', '.');

            // Format dữ liệu thành đoạn văn dễ đọc cho AI
            $contextData .= "=== KHÓA HỌC: $c->ten_khoa_hoc ===\n";
            $contextData .= "- Giá học phí: $price VNĐ\n";
            $contextData .= "- Trình độ: $c->trinh_do\n";
            $contextData .= "- Thời gian hoàn thành: $c->thoi_gian\n";
            $contextData .= "- Lợi ích sau khóa học: $c->hoc_duoc_gi\n";
            $contextData .= "- Giới thiệu: $c->mo_ta_ngan\n\n";
        }

        // Thêm thông tin chung của trung tâm
        $contextData .= "LƯU Ý CHUNG: Nếu khách hỏi về khuyến mãi hoặc lỗi kỹ thuật, hãy hướng dẫn gọi Hotline: 0999.888.777.";

        // --- BƯỚC 3: CẤU HÌNH PROMPT ---
        // Prompt này giúp AI đóng vai nhân viên tư vấn chuyên nghiệp
        $prompt = "Bạn là chuyên viên tư vấn của F3-DevTalk. Hãy trả lời câu hỏi của khách hàng dựa trên 'Dữ liệu khóa học' dưới đây.\n" .
                  "Nguyên tắc:\n" .
                  "1. Chỉ dùng thông tin trong dữ liệu được cung cấp. Không bịa đặt.\n" .
                  "2. Trả lời ngắn gọn, súc tích, thân thiện.\n" .
                  "3. Nếu khách hỏi thông tin không có trong dữ liệu (ví dụ: địa chỉ nhà riêng giảng viên), hãy khéo léo từ chối.\n\n" .
                  "--- DỮ LIỆU KHÓA HỌC ---\n" .
                  $contextData .
                  "\n------------------------\n" .
                  "Câu hỏi của khách: $userMessage";

        // --- BƯỚC 4: GỬI SANG GOOGLE GEMINI ---
        // Sử dụng model gemini-2.0-flash (theo key của bạn)
        $model = 'gemini-2.0-flash';
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        try {
            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->post($url, [
                    "contents" => [
                        [
                            "parts" => [
                                ["text" => $prompt]
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'AI đang bận, vui lòng thử lại.';
                return response()->json(['status' => 1, 'reply' => $reply]);
            } else {
                Log::error('Gemini Error: ' . $response->body());
                return response()->json(['status' => 0, 'message' => 'Lỗi xử lý AI.'], 500);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 0, 'message' => 'Lỗi hệ thống.'], 500);
        }
    }
}
