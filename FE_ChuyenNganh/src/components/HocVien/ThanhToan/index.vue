<template>
    <div>
        <!-- Component Header -->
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

        <!-- MAIN CONTENT -->
        <main class="page-content">
            <section class="checkout-card">
                <h2 class="checkout-card__title">Xác nhận đơn hàng và Thanh toán</h2>

                <table class="checkout-summary">
                    <thead>
                        <tr>
                            <th>Tên khóa học</th>
                            <th>Giá</th>
                            <th>Mã đơn hàng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ course.name }}</td>
                            <td>{{ formatCurrency(course.price) }}</td>
                            <td>{{ course.ma_giao_dich }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- SỐ DƯ VÀ CHỌN THANH TOÁN -->
                <div class="payment-selection">
                    <h3 class="payment-title">Chọn phương thức thanh toán:</h3>

                    <div class="balance-info">
                        <strong>Số dư ví của bạn:</strong>
                        <span :class="{ 'text-danger': loadingBalance }">
                            {{ loadingBalance ? 'Đang tải...' : formattedBalance }}
                        </span>
                    </div>

                    <div class="xacNhanThanhToan">
                        <div class="form-field form-field--checkbox">
                            <input type="checkbox" id="terms-agree" class="form-field__checkbox" v-model="agreed" />
                            <label for="terms-agree" class="form-field__label">
                                Tôi đồng ý với các điều khoản
                            </label>
                        </div>

                        <!-- NÚT THANH TOÁN BẰNG VÍ -->
                        <button type="button" class="button button--primary"
                            :disabled="!agreed || loading || loadingBalance || balance < course.price"
                            @click="thanhToanBangVi">
                            Thanh toán bằng Ví
                        </button>
                    </div>

                    <!-- NÚT THANH TOÁN QR CODE CŨ -->
                    <div class="text-center mt-4">
                        <button class="button button--primary" @click="goToQR">
                            Thanh toán bằng QR Code
                        </button>
                    </div>
                </div>
                <!-- END PAYMENT SELECTION -->

                <div class="terms-content">

                    <h3 class="terms-content__title">Nội dung các điều khoản</h3>



                    <h4>1. Đồng ý với Điều khoản</h4>

                    <p>

                        Bằng cách hoàn tất việc mua khóa học này, bạn xác nhận đã đọc, hiểu và đồng ý tuân thủ toàn

                        bộ các điều khoản và điều kiện của F3-DevTalk.

                    </p>



                    <h4>2. Quyền Truy cập Khóa học</h4>

                    <p>

                        Cấp phép: Sau khi thanh toán thành công, bạn được cấp một giấy phép cá nhân, không độc

                        quyền, không thể chuyển nhượng để truy cập và sử dụng nội dung khóa học cho mục đích học tập

                        cá nhân.

                    </p>

                    <p>Thời hạn: Quyền truy cập của bạn vào khóa học là [Trọn đời / Có thời hạn 1 năm].</p>



                    <h4>3. Sở hữu Trí tuệ và Sử dụng Tài khoản</h4>

                    <p>Bản quyền: Tất cả nội dung khóa học (video, tài liệu, mã nguồn) là tài sản trí tuệ của

                        F3-DevTalk.</p>

                    <p>Cấm chia sẻ: Bạn không được phép chia sẻ tài khoản đăng nhập của mình cho bất kỳ ai khác.</p>

                    <p>

                        Cấm phân phối: Nghiêm cấm mọi hành vi tải về, sao chép, quay màn hình, hoặc phân phối lại

                        nội dung khóa học dưới bất kỳ hình thức nào.

                    </p>

                    <p>

                        Vi phạm: Chúng tôi có quyền khóa tài khoản vĩnh viễn (không hoàn tiền) nếu phát hiện bất kỳ

                        hành vi vi phạm nào.

                    </p>



                    <h4>4. Từ chối Trách nhiệm</h4>

                    <p>

                        F3-DevTalk không đảm bảo rằng việc hoàn thành khóa học sẽ mang lại cho bạn một công việc hay

                        một cơ hội thăng tiến cụ thể. Thành công phụ thuộc hoàn toàn vào nỗ lực và khả năng áp dụng

                        kiến thức của cá nhân bạn.

                    </p>

                </div>
            </section>
        </main>
    </div>
</template>

<script>
import axios from 'axios';
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';

export default {
    data() {
        return {
            loading: false,
            loadingBalance: true,
            agreed: false,
            logo: logo,
            avata: avata,
            formattedBalance: '0 VNĐ',
            balance: 0, // Số dư dạng số
            course: {
                name: 'Đang tải...',
                price: 0,
                ma_giao_dich: null,
                id_dang_ky: null,
            },
        };
    },
    mounted() {
        this.loadCheckoutData();
        this.fetchBalance();
    },
    methods: {
        formatCurrency(amount) {
            const numericAmount = parseFloat(amount);
            if (isNaN(numericAmount) || numericAmount <= 0) return 'FREE';
            // Định dạng VNĐ
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(numericAmount);
        },
        loadCheckoutData() {
            // Lấy dữ liệu tạm thời từ localStorage
            const tenKhoaHoc = localStorage.getItem('checkout_ten_khoa_hoc');
            const tongTien = localStorage.getItem('checkout_tong_tien');
            const maGiaoDich = localStorage.getItem('checkout_ma_giao_dich');
            const idDangKy = localStorage.getItem('checkout_id_dang_ky');

            if (!maGiaoDich) {
                this.$router.push('/hoc-vien/khoa-hoc');
                this.$toast.error('Không tìm thấy đơn hàng, vui lòng đăng ký lại.');
                return;
            }

            this.course.name = tenKhoaHoc || 'Khóa học không xác định';
            this.course.price = parseFloat(tongTien) || 0;
            this.course.ma_giao_dich = maGiaoDich;
            this.course.id_dang_ky = idDangKy;
        },
        async fetchBalance() {
            const token = localStorage.getItem("key_khach_hang");
            if (!token) return;
            this.loadingBalance = true;
            try {
                // Gọi API lấy số dư ví
                // LƯU Ý: ĐÃ SỬA URL API THÀNH DẠNG HỌC VIÊN
                const res = await axios.get("http://127.0.0.1:8000/api/hoc-vien/wallet/balance", {
                    headers: { Authorization: 'Bearer ' + token }
                });
                if (res.data) {
                    this.formattedBalance = res.data.formatted_balance;
                    this.balance = res.data.balance;
                }
            } catch (error) {
                this.$toast.error('Không thể tải số dư ví.');
            } finally {
                this.loadingBalance = false;
            }
        },
        thanhToanBangVi() {
            if (!this.agreed) {
                this.$toast.warning('Vui lòng đồng ý với các điều khoản trước khi mua.');
                return;
            }
            // Kiểm tra số dư lần cuối
            if (this.balance < this.course.price) {
                this.$toast.error('Số dư ví không đủ. Vui lòng nạp thêm tiền.');
                this.$router.push('/hoc-vien/vi-dien-tu'); // Chuyển đến trang nạp tiền
                return;
            }

           this.loading = true;
    const token = localStorage.getItem("key_khach_hang");
    const payload = { id_dang_ky: this.course.id_dang_ky };

    axios.post("http://127.0.0.1:8000/api/hoc-vien/thanh-toan-bang-vi", payload, {
        headers: { Authorization: 'Bearer ' + token }
    })
    .then((res) => {
        if (res.data.status === 1) {
            this.$toast.success(res.data.message);

            // --- ĐOẠN CẦN THÊM MỚI Ở ĐÂY --- //
            
            // 1. Tạo dữ liệu hóa đơn
            const receiptInfo = {
                ma_giao_dich: this.course.ma_giao_dich,
                ten_khoa_hoc: this.course.name,
                tong_tien: this.formatCurrency(this.course.price),
                ngay_giao_dich: new Date().toLocaleString('vi-VN'), // Lấy giờ hiện tại
                // Lấy tên user từ localStorage (nếu bạn đã lưu lúc login) hoặc để mặc định
                ten_tai_khoan: localStorage.getItem('user_name') || 'Học viên', 
            };

            // 2. Lưu vào localStorage để trang Success đọc được
            localStorage.setItem('receipt_data', JSON.stringify(receiptInfo));

            // 3. Xóa dữ liệu checkout tạm (để dọn dẹp)
            localStorage.removeItem('checkout_ma_giao_dich');
            localStorage.removeItem('checkout_tong_tien');
            localStorage.removeItem('checkout_ten_khoa_hoc');
            localStorage.removeItem('checkout_id_dang_ky');

            // 4. Chuyển hướng sang trang THÀNH CÔNG
            this.$router.push('/hoc-vien/thanh-toan-thanh-cong');
            
            // --- KẾT THÚC ĐOẠN MỚI --- //

        } else {
            this.$toast.error(res.data.message || 'Thanh toán thất bại.');
        }
    })
    .catch((error) => {
        // ... giữ nguyên
    })
    .finally(() => {
        this.loading = false;
    });
},
        goToQR() {
            // Chuyển hướng đến trang Thanh toán QR
            this.$router.push('/hoc-vien/thanh-toan');
        }
    }
}
</script>

<style scoped src="@/assets/css/xacNhanThanhToan.css"></style>