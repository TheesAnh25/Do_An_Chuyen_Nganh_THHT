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
                <img :src="avata" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <!-- //// PHẦN CÁC KHÓA HỌC /////// -->
        <div class="cacKhoaHoc">
            <p class="cacKhoaHoc-td">Các khóa học đã đăng ký</p>

            <div v-if="loading" class="loading-state">
                Đang tải danh sách khóa học...
            </div>
            <div v-else-if="registeredCourses.length === 0" class="empty-state">
                <p>Bạn chưa đăng ký khóa học nào hoặc chưa thanh toán thành công.</p>
                <router-link to="/hoc-vien/khoa-hoc" class="button button--primary">Xem Khóa Học</router-link>
            </div>

            <div v-else class="cacKhoaHoc-nd">
                <!-- Vòng lặp hiển thị dữ liệu từ API -->
                <div class="cacKhoaHoc-nd-box" v-for="course in registeredCourses" :key="course.id_dang_ky">
                    <div class="cacKhoaHoc-nd-box-khunganh">
                        <img class="cacKhoaHoc-nd-box-anh" :src="course.hinh_anh || defaultCourseImage"
                            :alt="course.ten_khoa_hoc" />
                    </div>
                    <div class="cacKhoaHoc-nd-khung">
                        <!-- Hiển thị Trình độ và Giá từ Backend (đã được định dạng) -->
                        <div class="cacKhoaHoc-nd-level" :style="{ backgroundColor: getLevelColor(course.trinh_do) }">
                            {{ course.trinh_do }}
                        </div>
                        <p class="cacKhoaHoc-nd-gia" :style="{ color: getPriceColor(course.gia) }">{{
                            formatCurrency(course.gia) }}</p>
                    </div>
                    <p class="cacKhoaHoc-nd-box-tenkh">{{ course.ten_khoa_hoc }}</p>
                    <p class="cacKhoaHoc-nd-box-tenGv">{{ course.ten_giang_vien ? course.ten_giang_vien : 'Đội ngũ F3-DevTalk' }}</p>

                    <!-- Nút Vào học ngay (link đến bài học, giả định ID khóa học là ID bài học đầu tiên) -->
                    <!-- Nút Vào học ngay -->
                    <router-link :to="`/hoc-vien/kiem-tra/${course.id_khoa_hoc}`" class="tht">
                        <div class="cacKhoaHoc-nd-box-nut">Vào học ngay</div>
                    </router-link>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';
import defaultCourseImage from '@/assets/images/ANH/default-course.svg'; // Ảnh mặc định

export default {
    data() {
        return {
            logo: logo,
            avata: avata,
            defaultCourseImage: defaultCourseImage,
            loading: true,
            registeredCourses: [], // Dữ liệu khóa học đã đăng ký
        };
    },
    mounted() {
        this.fetchRegisteredCourses();
    },
    methods: {
        // Helper để định dạng tiền tệ
        formatCurrency(amount) {
            const numericAmount = parseFloat(amount);
            if (isNaN(numericAmount) || numericAmount <= 0) return 'FREE';
            // Giá trị từ API đã được trả về dưới dạng số
            return '$' + numericAmount.toLocaleString('en-US');
        },
        // Helper để xác định màu chữ dựa trên giá tiền (theo mẫu thiết kế)
        getPriceColor(amount) {
            const numericAmount = parseFloat(amount);
            if (isNaN(numericAmount) || numericAmount <= 0) return '#000'; // Màu đen cho FREE
            return '#1C3C92'; // Màu xanh đậm cho giá có tiền
        },
        // Helper để xác định màu nền dựa trên Trình độ
        getLevelColor(level) {
            if (!level) return '#E0E0E0';
            const lowerLevel = level.toLowerCase();
            if (lowerLevel.includes('mới')) return '#E2F0FD';
            if (lowerLevel.includes('trung')) return '#E2D6FD';
            if (lowerLevel.includes('cao')) return 'rgba(255, 179, 71, 0.2)';
            return '#E0E0E0';
        },
        async fetchRegisteredCourses() {
            const token = localStorage.getItem("key_khach_hang");
            if (!token) {
                this.$toast.warning('Vui lòng đăng nhập để xem khóa học đã đăng ký.');
                this.$router.push('/khach-hang/dang-nhap');
                return;
            }

            this.loading = true;

            try {
                // Gọi API lấy danh sách khóa học đã đăng ký (trạng thái = 1)
                const res = await axios.get('http://127.0.0.1:8000/api/hoc-vien/khoa-hoc-dang-ki', {
                    headers: { Authorization: 'Bearer ' + token }
                });

                if (res.data.status === 1) {
                    // SỬ DỤNG DỮ LIỆU THÔ VÌ BACKEND ĐÃ ĐỊNH DẠNG ĐÚNG
                    this.registeredCourses = res.data.data;

                    // console.log(this.registeredCourses); // Nếu vẫn lỗi, check console log này

                    this.$toast.success('Tải danh sách khóa học thành công.');
                } else {
                    this.$toast.error(res.data.message || 'Lỗi khi tải dữ liệu.');
                }
            } catch (error) {
                this.$toast.error('Lỗi kết nối server hoặc xác thực.');
                console.error(error);
                if (error.response && error.response.status === 401) {
                    this.$router.push('/khach-hang/dang-nhap');
                }
            } finally {
                this.loading = false;
            }

            console.log("Danh sách khóa học:", this.registeredCourses);
            this.registeredCourses.forEach(c => {
                console.log(`Khoa: ${c.ten_khoa_hoc} - Giá: ${c.gia} - ID Khóa: ${c.id_khoa_hoc} - ID ĐK: ${c.id_dang_ky}`);
            });
        }
    }
}
</script>

<style scoped src="@/assets/css/khoaHocDaDK.css"></style>