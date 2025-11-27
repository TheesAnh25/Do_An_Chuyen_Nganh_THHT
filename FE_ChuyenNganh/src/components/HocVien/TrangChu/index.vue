<template>
    <div>
        <!-- //// PHẦN HEAD /////// -->
        <div class="head" style="width: 100%; height: auto;">
            <div class="head-trai">
                <img :src="logo" alt="Logo" class="head-trai-logo" />
                <p class="head-trai-text mt-3">F3-DevTalk</p>
            </div>
            <div class="head-phai">
                <router-link to="/hoc-vien/khoa-hoc" class="head-phai-text">Các Khóa Học</router-link>
                <router-link to="/hoc-vien/khoa-hoc-dang-ki" class="head-phai-text">Khóa Học Đã Đăng Ký</router-link>
                
                <!-- LINK THÔNG TIN TÀI KHOẢN (Hiển thị cố định khi ĐÃ đăng nhập) -->
                <router-link v-if="isLoggedIn" to="/hoc-vien/thong-tin-tai-khoan" class="head-phai-text">Thông Tin Tài Khoản</router-link>

                <!-- 1. NÚT ĐĂNG NHẬP (Chỉ hiển thị khi CHƯA đăng nhập) -->
                <router-link v-if="!isLoggedIn" to="/khach-hang/dang-nhap" class="head-phai-text">Đăng Nhập</router-link>
                <router-link to="/hoc-vien/vi-dien-tu" class="head-phai-text">Ví Điện Tử</router-link>

                <!-- 2. AVATAR VÀ MENU (Chỉ hiển thị khi ĐÃ đăng nhập) -->
                <div v-if="isLoggedIn" ref="profileWrapper" class="head-profile-wrapper">
                    <!-- Avatar (Click để mở/đóng menu) -->
                    <img 
                        :src="userAvatar" 
                        alt="Avatar người dùng" 
                        class="head-phai-avata" 
                        @click="toggleMenu"
                        style="cursor: pointer;"
                    />

                    <!-- Menu Dropdown chỉ chứa Đăng Xuất -->
                    <div v-if="showMenu" class="profile-dropdown-menu" style="min-width: 150px; padding: 5px 0;">
                        <!-- Nút Đăng Xuất -->
                        <div class="dropdown-item logout-button" @click="dangXuat" style="padding: 8px 15px;">
                            Đăng Xuất
                        </div>
                    </div>
                </div>

                <!-- Avatar mặc định khi chưa đăng nhập -->
                <img v-else :src="defaultAvatar" alt="avata" class="head-phai-avata" />

            </div>
        </div>

        <!-- //// PHẦN GIỚI THIỆU /////// -->
        <div class="gioi-thieu">
            <img class="gioi-thieu-bacgroud" src="@/assets/images/ANH/index-backGroud.jpeg" />
            <div class="gioi-thieu-nd">
                <span class="gioi-thieu-nd-td1">Học lập trình từ con số 0 – Trở thành</span><br />
                <span class="gioi-thieu-nd-td2">Full Stack Developer</span>
                <br /><br /><br /><br /><br />
                <p class="gioi-thieu-nd-tq">Các khóa học trực tuyến tương tác với dự án thực tế và lộ trình học rõ ràng.</p>
                <div class="gioi-thieu-nut">
                    <router-link to="/hoc-vien/khoa-hoc" class="gioi-thieu-xem">Xem các khóa học</router-link>
                    <router-link to="/khach-hang/danh-sach-khoa-hoc" class="gioi-thieu-dungThu">Dùng thử miễn phí</router-link>
                </div>
            </div>
        </div>

        <!-- //// CÁC KHÓA HỌC NỔI BẬT /////// -->
        <div class="cacKhoaHoc">
            <p class="cacKhoaHoc-td">Các khóa học nổi bật</p>
            <p class="cacKhoaHoc-td2">Bắt đầu hành trình lập trình của bạn với các khóa học phổ biến nhất của chúng tôi</p>
            <div class="cacKhoaHoc-nd">
                <!-- HTML & CSS -->
                <div class="cacKhoaHoc-nd-box">
                    <div class="cacKhoaHoc-nd-box-khunganh">
                        <img class="cacKhoaHoc-nd-box-anh" src="@/assets/images/ANH/html.jpeg" />
                    </div>
                    <div class="cacKhoaHoc-nd-khung">
                        <div class="cacKhoaHoc-nd-level">Người mới bắt đầu</div>
                        <p class="cacKhoaHoc-nd-gia">FREE</p>
                    </div>
                    <p class="cacKhoaHoc-nd-box-tenkh">HTML & CSS Cơ bản</p>
                    <p class="cacKhoaHoc-nd-box-tenGv">MR.A</p>
                    <router-link to="/hoc-vien/trang-chu" class="tht">
                        <div class="cacKhoaHoc-nd-box-nut">Tìm hiểu thêm</div>
                    </router-link>
                </div>

                <!-- JavaScript -->
                <div class="cacKhoaHoc-nd-box">
                    <div class="cacKhoaHoc-nd-box-khunganh">
                        <img class="cacKhoaHoc-nd-box-anh" src="@/assets/images/ANH/js.png" />
                    </div>
                    <div class="cacKhoaHoc-nd-khung">
                        <div class="cacKhoaHoc-nd-level" style="background-color: #E2D6FD;">Trung cấp</div>
                        <p class="cacKhoaHoc-nd-gia" style="color: #1C3C92;">$50</p>
                    </div>
                    <p class="cacKhoaHoc-nd-box-tenkh">JavaScript</p>
                    <p class="cacKhoaHoc-nd-box-tenGv">MR.A</p>
                    <router-link to="/hoc-vien/trang-chu" class="tht">
                        <div class="cacKhoaHoc-nd-box-nut">Tìm hiểu thêm</div>
                    </router-link>
                </div>

                <!-- PHP -->
                <div class="cacKhoaHoc-nd-box">
                    <div class="cacKhoaHoc-nd-box-khunganh">
                        <img class="cacKhoaHoc-nd-box-anh" src="@/assets/images/ANH/php.webp" />
                    </div>
                    <div class="cacKhoaHoc-nd-khung">
                        <div class="cacKhoaHoc-nd-level" style="background-color: rgba(255, 179, 71, 0.2);">Trình độ cao</div>
                        <p class="cacKhoaHoc-nd-gia" style="color: #1C3C92;">$50</p>
                    </div>
                    <p class="cacKhoaHoc-nd-box-tenkh">PHP</p>
                    <p class="cacKhoaHoc-nd-box-tenGv">MR.A</p>
                    <router-link to="/hoc-vien/trang-chu" class="tht">
                        <div class="cacKhoaHoc-nd-box-nut">Tìm hiểu thêm</div>
                    </router-link>
                </div>

                <!-- MySQL -->
                <div class="cacKhoaHoc-nd-box">
                    <div class="cacKhoaHoc-nd-box-khunganh">
                        <img class="cacKhoaHoc-nd-box-anh" src="@/assets/images/ANH/php.webp" />
                    </div>
                    <div class="cacKhoaHoc-nd-khung">
                        <div class="cacKhoaHoc-nd-level" style="background-color: rgba(255, 179, 71, 0.2);">Trình độ cao</div>
                        <p class="cacKhoaHoc-nd-gia" style="color: #1C3C92;">$25</p>
                    </div>
                    <p class="cacKhoaHoc-nd-box-tenkh">MySQL</p>
                    <p class="cacKhoaHoc-nd-box-tenGv">MR.A</p>
                    <router-link to="/hoc-vien/trang-chu" class="tht">
                        <div class="cacKhoaHoc-nd-box-nut">Tìm hiểu thêm</div>
                    </router-link>
                </div>
            </div>
        </div>

        <!-- //// LỘ TRÌNH /////// -->
        <div class="lotrinh">
            <p class="lotrinh-td">Lộ trình học</p>
            <p class="lotrinh-td2">Hãy theo lộ trình có cấu trúc của chúng tôi để sẵn sàng làm việc</p>
            <div class="lotrinh-nd">
                <div class="lotrinh-nd-trong">1</div>
                <div class="lotrinh-nd-trong" style="background-color: rgba(73, 99, 168, 0.8);">2</div>
                <div class="lotrinh-nd-trong" style="background: linear-gradient(to right, rgba(73, 99, 166, 0.8), rgba(255, 179, 71, 0.8));">3</div>
                <div class="lotrinh-nd-trong" style="background-color: rgba(255, 179, 71, 1);">4</div>
                <div class="lotrinh-nd-trong" style="background-color: rgba(255, 150, 0, 1);">
                    <img src="@/assets/images/ANH/cup.png" class="lotrinh-nd-cup" />
                </div>
            </div>
            <div class="lotrinh-text">
                <div id="loTring-html" class="lotrinh-text1">
                    <p style="font-weight: bold;">HTML & CSS</p>
                    <p style="width: 130px; font-size: 14px;">Nắm vững kiến thức cơ bản</p>
                </div>
                <div id="loTring-js" class="lotrinh-text1">
                    <p style="font-weight: bold;">JavaScript</p>
                    <p style="width: 130px; font-size: 14px;">Thêm tương tác</p>
                </div>
                <div id="loTring-php" class="lotrinh-text1">
                    <p style="font-weight: bold;">PHP</p>
                    <p style="width: 130px; font-size: 14px;">Phát triển Backend</p>
                </div>
                <div id="loTring-sql" class="lotrinh-text1">
                    <p style="font-weight: bold;">MySQL</p>
                    <p style="width: 130px; font-size: 14px;">Quản lý Database</p>
                </div>
                <div id="loTring-final" class="lotrinh-text1">
                    <p style="font-weight: bold;">Real Projects</p>
                    <p style="width: 130px; font-size: 14px;">Tạo dự án cá nhân</p>
                </div>
            </div>
        </div>

        <!-- //// CẢM NHẬN HỌC VIÊN /////// -->
        <section class="testimonials">
            <div class="testimonials__container">
                <div class="testimonials__header">
                    <h2 class="testimonials__title">Cảm nhận của học viên</h2>
                    <p class="testimonials__subtitle">
                        Những câu chuyện thành công từ cộng đồng của chúng tôi
                    </p>
                </div>

                <div class="testimonials__grid">
                    <article class="testimonial-card">
                        <div class="testimonial-card__header">
                            <img class="testimonial-card__avatar" src="@/assets/images/ANH/hocviena.png" alt="Nguyễn Văn A" />
                            <p class="testimonial-card__author-name">Nguyễn Văn A</p>
                        </div>
                        <blockquote class="testimonial-card__body">
                            <p class="testimonial-card__quote">
                                “F3-DevTalk đã giúp tôi chuyển từ marketing sang phát triển web. Các dự án thực hành
                                chính xác là những gì tôi cần để xây dựng sự tự tin.”
                            </p>
                        </blockquote>
                    </article>

                    <article class="testimonial-card">
                        <div class="testimonial-card__header">
                            <img class="testimonial-card__avatar" src="@/assets/images/ANH/hocvienb.png" alt="Nguyễn Văn B" />
                            <p class="testimonial-card__author-name">Nguyễn Văn B</p>
                        </div>
                        <blockquote class="testimonial-card__body">
                            <p class="testimonial-card__quote">
                                “Các giảng viên thật tuyệt vời! Họ giải thích các khái niệm phức tạp bằng những thuật
                                ngữ đơn giản. Tôi đã tìm được công việc mơ ước của mình chỉ 6 tháng sau khi hoàn thành
                                khóa học.”
                            </p>
                        </blockquote>
                    </article>

                    <article class="testimonial-card">
                        <div class="testimonial-card__header">
                            <img class="testimonial-card__avatar" src="@/assets/images/ANH/hocvienc.png" alt="Nguyễn Văn C" />
                            <p class="testimonial-card__author-name">Nguyễn Văn C</p>
                        </div>
                        <blockquote class="testimonial-card__body">
                            <p class="testimonial-card__quote">
                                “Đây là khoản đầu tư tốt nhất mà tôi đã thực hiện trong sự nghiệp của mình. Lộ trình học
                                tập được cấu trúc tốt và sự hỗ trợ của cộng đồng thật đáng kinh ngạc.”
                            </p>
                        </blockquote>
                    </article>
                </div>
            </div>
        </section>

        <!-- ////////////////////// FOOTER //////////////////// -->
        <footer class="site-footer">
            <div class="footer-container">
                <div class="footer-grid">
                    <div class="footer-brand">
                        <div class="footer-brand__header">
                            <img src="@/assets/images/ANH/logo.png" alt="F3-DevTalk Logo" class="footer-brand__logo" />
                            <span class="footer-brand__name">F3-DevTalk</span>
                        </div>
                        <p class="footer-brand__description">
                            Trao quyền cho thế hệ lập trình viên tiếp theo bằng chương trình giáo dục lập trình đẳng cấp thế giới.
                        </p>
                    </div>

                    <nav class="footer-nav">
                        <h3 class="footer-nav__title">Các khóa học</h3>
                        <ul class="footer-nav__list">
                            <li><a href="#">HTML & CSS</a></li>
                            <li><a href="#">JavaScript</a></li>
                            <li><a href="#">PHP</a></li>
                            <li><a href="#">MySQL</a></li>
                        </ul>
                    </nav>

                    <nav class="footer-nav">
                        <h3 class="footer-nav__title">Công ty
                        </h3>
                        <ul class="footer-nav__list">
                            <li><a href="#">Trang chủ</a></li>
                            <li><a href="#">Các khóa học</a></li>
                            <li><a href="#">Lộ trình</a></li>
                            <li><a href="#">Liên hệ</a></li>
                        </ul>
                    </nav>
                </div>

                <aside class="footer-social">
                    <ul class="social-links">
                        <li><i class="fa-brands fa-facebook"></i> Facebook</li>
                        <li><i class="fa-brands fa-instagram"></i> Instagram</li>
                        <li><i class="fa-brands fa-twitter"></i> Twitter</li>
                        <li><i class="fa-brands fa-youtube"></i> YouTube</li>
                    </ul>
                </aside>
            </div>
        </footer>
    </div>
</template>

<script>
import axios from 'axios';
import defaultAvatar from '@/assets/images/ANH/avata.png'; // Avatar mặc định
import logo from '@/assets/images/ANH/logo.png';

export default {
    data() {
        return {
            isLoggedIn: false,
            userAvatar: defaultAvatar,
            logo: logo, // Đưa logo vào data để dùng trong template
            defaultAvatar: defaultAvatar,
            showMenu: false, // Thêm trạng thái cho dropdown menu
        };
    },
    mounted() {
        // 1. Tải trạng thái đăng nhập khi component được mount lần đầu
        this.kiemTraVaLayThongTin();
        
        // Thêm sự kiện click toàn cục khi component được mount
        document.addEventListener('click', this.handleClickOutside);
    },
    beforeUnmount() {
        // Xóa sự kiện click toàn cục khi component bị hủy
        document.removeEventListener('click', this.handleClickOutside);
    },
    watch: {
        // 2. WATCH: Theo dõi sự thay đổi của route để cập nhật trạng thái
        '$route'(to, from) {
            this.kiemTraVaLayThongTin();
        }
    },
    methods: {
        toggleMenu() {
            this.showMenu = !this.showMenu;
        },
        closeMenu() {
            this.showMenu = false;
        },
        handleClickOutside(event) {
            // Kiểm tra xem click có nằm ngoài khu vực profile wrapper không
            // ref là thuộc tính DOM reference
            const wrapper = this.$refs.profileWrapper;
            if (wrapper && !wrapper.contains(event.target)) {
                this.closeMenu();
            }
        },
        dangXuat() {
            // 1. Xóa token
            localStorage.removeItem("key_khach_hang");
            
            // 2. Cập nhật trạng thái Vue (Ngay lập tức)
            this.isLoggedIn = false;
            this.userAvatar = this.defaultAvatar;
            this.showMenu = false;

            // 3. Chuyển hướng và tải lại trang
            this.$router.replace('/khach-hang/dang-nhap');
            
            // Buộc tải lại để đảm bảo trạng thái header được reset hoàn toàn
            window.location.reload(); 
        },
        kiemTraVaLayThongTin() {
            const token = localStorage.getItem("key_khach_hang");
            
            if (!token) {
                this.isLoggedIn = false;
                this.userAvatar = this.defaultAvatar;
                return;
            }

            // Gọi API kiểm tra token và lấy thông tin
            axios.get("http://127.0.0.1:8000/api/khach-hang/thong-tin-tai-khoan", {
                headers: {
                    Authorization: 'Bearer ' + token
                }
            })
            .then((response) => {
                if (response.data.status === 1 && response.data.data) {
                    this.isLoggedIn = true;
                    const data = response.data.data;
                    // Cập nhật URL avatar nếu API trả về
                    this.userAvatar = data.anh_dai_dien || this.defaultAvatar; 
                } else {
                    // Token không hợp lệ hoặc hết hạn
                    this.isLoggedIn = false;
                    this.userAvatar = this.defaultAvatar;
                    localStorage.removeItem("key_khach_hang");
                }
            })
            .catch(() => {
                // Lỗi mạng/API
                this.isLoggedIn = false;
                this.userAvatar = this.defaultAvatar;
                localStorage.removeItem("key_khach_hang");
            });
        }
    }
}
</script>

<style scoped src="@/assets/css/index.css">
 
</style>