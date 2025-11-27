<template>
    <div>
        <!-- //// PHẦN HEAD /////// -->
        <div class="head">
            <div class="head-trai">
                <img :src="logo" alt="Logo" class="head-trai-logo" />
                <p class="head-trai-text mt-3">F3-DevTalk</p>
            </div>
            <div class="head-phai">
                <router-link to="/hoc-vien/trang-chu" class="head-phai-text">Trang Chủ</router-link>
                <router-link to="/hoc-vien/khoa-hoc" class="head-phai-text"> Khóa Học</router-link>
                <router-link to="/hoc-vien/khoa-hoc-dang-ki" class="head-phai-text">Khóa Học Đã Đăng Ký</router-link>
                <router-link to="/hoc-vien/thong-tin-tai-khoan" class="head-phai-text">Thông Tin Tài Khoản</router-link>
                <router-link to="/hoc-vien/vi-dien-tu" class="head-phai-text">Ví Điện Tử</router-link>
                <img :src="avata" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <!-- //// PHẦN THANH TOÁN QR /////// -->
        <main class="page-content">
            <div class="checkout-container">

                <section class="card order-summary-card">
                    <h2 class="card__title">Thông tin giao dịch (Chuyển khoản)</h2>

                    <ul class="order-details-list">
                        <li>
                            <span class="detail-key">Mã giao dịch:</span>
                            <span class="detail-value">{{ order.transactionId }}</span>
                        </li>
                        <li>
                            <span class="detail-key">Số tiền thanh toán:</span>
                            <span class="detail-value">{{ order.amount }}</span>
                        </li>
                        <li>
                            <span class="detail-key">Khóa học:</span>
                            <span class="detail-value">{{ order.courseName }}</span>
                        </li>
                    </ul>
                    
                    <!-- NÚT CHUYỂN VỀ XÁC NHẬN VÍ -->
                    <button 
                        type="button" 
                        class="button button--primary" 
                        @click="goToXacNhan" 
                        style="width: 100%; margin-top: 20px; background-color: #ffb347;"
                    >
                        Quay lại Xác nhận (Dùng Ví)
                    </button>
                </section>

                <section class="card qr-card">
                    <h2 class="card__title">
                        <span>Quét mã qua ứng dụng Ngân hàng/</span>
                        <span>Ví điện tử</span>
                    </h2>
                    <img :src="qrCode" alt="Mã QR thanh toán" class="qr-card__image">
                    
                    <p style="font-family: Poppins, sans-serif; font-size: 14px; color: #e53e3e; margin-top: 15px;">
                        *Vui lòng ghi rõ Mã giao dịch: <strong>{{ order.transactionId }}</strong> trong nội dung chuyển khoản.
                    </p>
                </section>
            </div>
        </main>
    </div>
</template>

<script>
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';
import qrCode from '@/assets/images/ANH/qr.png'; // Giả định QR Code

export default {
    data() {
        return {
            logo: logo,
            avata: avata,
            qrCode: qrCode,
            order: {
                amount: '0 VNĐ',
                fee: '0',
                transactionId: 'DTK-XXXXXX',
                courseName: 'Khóa học',
                idDangKy: null,
            },
        };
    },
    mounted() {
        this.loadOrderData();
    },
    methods: {
        loadOrderData() {
            // Lấy dữ liệu tạm thời từ localStorage (được lưu từ trang Xác nhận)
            this.order.amount = localStorage.getItem('checkout_tong_tien');
            this.order.transactionId = localStorage.getItem('checkout_ma_giao_dich');
            this.order.idDangKy = localStorage.getItem('checkout_id_dang_ky');
            this.order.courseName = localStorage.getItem('checkout_ten_khoa_hoc');
            
            if (!this.order.transactionId) {
                this.$router.push('/hoc-vien/khoa-hoc');
                this.$toast.error('Không tìm thấy đơn hàng cần thanh toán.');
            }
        },
        goToXacNhan() {
            // Quay lại trang xác nhận để chọn thanh toán bằng ví
            this.$router.push('/hoc-vien/xac-nhan-thanh-toan');
        }
    }
}
</script>

<style scoped src="@/assets/css/thanhtoan.css"></style>