<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log; // Thêm Log facade

class ViienController extends Controller
{
    /**
     * Lấy số dư hiện tại của người dùng đã xác thực.
     */
    public function getBalance()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Lỗi xác thực.'], 401);
        }

        return response()->json([
            'balance' => $user->balance,
            // SỬ DỤNG CÚ PHÁP number_format CHUẨN
            'formatted_balance' => number_format($user->balance, 0, '.', ',') . ' VNĐ',
        ]);
    }

    /**
     * Giả lập chức năng nạp tiền (deposit).
     */
    public function deposit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|integer|min:10000',
        ], [
            'amount.required' => 'Vui lòng nhập số tiền nạp.',
            'amount.integer' => 'Số tiền nạp phải là số nguyên.',
            'amount.min' => 'Số tiền nạp tối thiểu là 10,000 VNĐ.',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Dữ liệu không hợp lệ.', 'errors' => $validator->errors()], 422);
        }

        // Định nghĩa rõ ràng $user là Model KhachHang (khắc phục lỗi Type Hinting)
        /** @var KhachHang $user */
        $user = Auth::user();

        // Kiểm tra xác thực một lần nữa (dù đã có middleware)
        if (!$user) {
            return response()->json(['message' => 'Lỗi xác thực.'], 401);
        }

        $amount = $request->amount;

        DB::beginTransaction();
        try {
            // 1. Cập nhật số dư (Dòng A)
            $user->balance += $amount;

            // 2. LƯU THAY ĐỔI VÀO DATABASE (Dòng C)
            // DÒNG LỖI CŨ ĐÃ BỊ XÓA BỎ
            $user->save();

            DB::commit();

            return response()->json([
                'message' => 'Nạp tiền thành công! Số tiền đã được cộng vào ví của bạn.',
                'new_balance' => $user->balance,
                'formatted_balance' => number_format($user->balance, 0, '.', ',') . ' VNĐ',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Deposit failed: " . $e->getMessage());
            return response()->json(['message' => 'Nạp tiền thất bại. Lỗi hệ thống.'], 500);
        }
    }
}
