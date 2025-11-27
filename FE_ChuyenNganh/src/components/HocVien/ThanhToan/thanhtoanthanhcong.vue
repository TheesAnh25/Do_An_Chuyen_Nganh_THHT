<template>
    <div>
        <div class="head">
            <div class="head-trai">
                <img :src="logo" alt="Logo" class="head-trai-logo" />
                <p class="head-trai-text mt-3">F3-DevTalk</p>
            </div>
            <div class="head-phai">
                <router-link to="/hoc-vien/trang-chu" class="head-phai-text">Trang Chủ</router-link>
                <router-link to="/hoc-vien/khoa-hoc" class="head-phai-text"> Khóa Học</router-link>
                <img :src="avata" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <main class="page-content">
            <div class="success-container">
                <div class="success-card">
                    <div class="icon-circle">
                        <svg viewBox="0 0 24 24" class="icon-check">
                            <path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                    </div>
                    
                    <h2 class="success-title">Thanh toán thành công!</h2>
                    <p class="success-desc">Cảm ơn bạn đã đăng ký khóa học. Dưới đây là chi tiết giao dịch của bạn.</p>

                    <div class="receipt-box">
                        <div class="receipt-row">
                            <span class="label">Mã giao dịch:</span>
                            <span class="value highlight">{{ receipt.ma_giao_dich }}</span>
                        </div>
                        <div class="receipt-row">
                            <span class="label">Khóa học:</span>
                            <span class="value">{{ receipt.ten_khoa_hoc }}</span>
                        </div>
                         <div class="receipt-row">
                            <span class="label">Tài khoản:</span>
                            <span class="value">{{ receipt.ten_tai_khoan }}</span>
                        </div>
                        <div class="receipt-row">
                            <span class="label">Ngày giao dịch:</span>
                            <span class="value">{{ receipt.ngay_giao_dich }}</span>
                        </div>
                        <div class="receipt-row">
                            <span class="label">Trạng thái:</span>
                            <span class="value status-success">Thành công</span>
                        </div>
                        <div class="receipt-divider"></div>
                        <div class="receipt-row total-row">
                            <span class="label">Tổng tiền:</span>
                            <span class="value total-price">{{ receipt.tong_tien }}</span>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <router-link to="/hoc-vien/khoa-hoc-dang-ki" class="button button--primary">
                            Vào học ngay
                        </router-link>
                        <router-link to="/hoc-vien/trang-chu" class="button button--secondary">
                            Về trang chủ
                        </router-link>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script>
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';

export default {
    data() {
        return {
            logo: logo,
            avata: avata,
            receipt: {
                ma_giao_dich: '...',
                ten_khoa_hoc: '...',
                ten_tai_khoan: '...',
                ngay_giao_dich: '...',
                tong_tien: '0 đ'
            }
        }
    },
    mounted() {
        this.loadReceiptData();
    },
    methods: {
        loadReceiptData() {
            // Lấy dữ liệu từ localStorage được lưu ở bước trước
            const data = localStorage.getItem('receipt_data');
            if (data) {
                this.receipt = JSON.parse(data);
            } else {
                // Nếu không có dữ liệu (người dùng f5 hoặc vào link trực tiếp) -> Đá về trang chủ
                this.$toast.error("Không tìm thấy thông tin giao dịch");
                this.$router.push('/hoc-vien/trang-chu');
            }
        }
    }
}
</script>

<style scoped>
/* CSS NHANH CHO TRANG SUCCESS */
.page-content { display: flex; justify-content: center; padding-top: 50px; background-color: #f5f7fa; min-height: 100vh; }
.success-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 500px; text-align: center; }
.icon-circle { width: 80px; height: 80px; background: #4CAF50; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
.icon-check { width: 50px; height: 50px; color: white; }
.success-title { font-size: 24px; color: #333; margin-bottom: 10px; font-weight: bold; }
.success-desc { color: #666; margin-bottom: 30px; }

.receipt-box { background: #f9f9f9; padding: 20px; border-radius: 10px; text-align: left; margin-bottom: 30px; border: 1px dashed #ccc; }
.receipt-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 15px; color: #555; }
.receipt-row .value { font-weight: 600; color: #333; }
.receipt-row .highlight { color: #2196F3; }
.receipt-row .status-success { color: #4CAF50; }
.receipt-divider { height: 1px; background: #ddd; margin: 15px 0; }
.total-row { font-size: 18px; font-weight: bold; color: #000; }
.total-price { color: #e53e3e; }

.action-buttons { display: flex; gap: 10px; justify-content: center; }
.button { padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.3s; cursor: pointer; border: none;}
.button--primary { background: #2196F3; color: white; }
.button--primary:hover { background: #1976D2; }
.button--secondary { background: #e0e0e0; color: #333; }
.button--secondary:hover { background: #bdbdbd; }
body{
    margin: 0;
    padding: 0;
}
 
 /* ////////phần đầu trang////////// */
 html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100%;
    overflow-x: hidden; /* Ngăn cuộn ngang */
}

/* ------------------------------------------- */
/* --- CẤU HÌNH HEADER (.head) --- */
/* ------------------------------------------- */

.head {
    /* Đảm bảo dính sát mép trên */
    position: sticky; /* Hoặc fixed, tùy vào yêu cầu cuộn */
    top: 0;
    left: 0;
    
    /* Đảm bảo rộng full màn hình */
    width: 100%; 
    
    height: 57px;
    background-color: #ffffff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    
    /* Đảm bảo nội dung không bị trôi dưới header */
    z-index: 100; 
}

/* .head{
    width: 100%;
    height: 57px;
    background-color: #FFFFFF;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;

} */
.head-trai{
    display: flex;
    align-items: center;
    margin-left: 20px;
    gap: 10px;
}
.head-trai-logo{
    height: 45px;
    width: 45px;
    display: flex;
    align-items: center;

}
.head-trai-text{
    font-family: 'Righteous', sans-serif;
    font-size: 25px;
    color:#1C3C92 ;
    opacity: 0.8;
}
.head-phai{
    margin-left: auto;
    margin-right: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    
}
.head-phai-text{
     font-family: 'Poppins', sans-serif;
    color: #1C3C92;
    opacity: 0.75;
    font-size: 15px;
    text-decoration: none;
    font-weight: bold;
}
.head-phai-avata{
    width: 35px;
    height: 35px;
}
</style>