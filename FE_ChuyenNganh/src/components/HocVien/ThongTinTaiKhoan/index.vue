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
                <router-link to="/hoc-vien/khoa-hoc-dang-ki" class="head-phai-text">Khóa Học Đã Đăng Ký</router-link>
                <router-link to="/hoc-vien/thong-tin-tai-khoan" class="head-phai-text">Thông Tin Tài Khoản</router-link>
                <img :src="user.avatar" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <main class="page-content">
            <section class="user-profile-card">
                <img :src="user.avatar" alt="Ảnh đại diện" class="user-profile-card__avatar" />
                <h2 class="user-profile-card__name">{{ user.fullName || 'Người Dùng' }}</h2>

                <form class="user-profile-form" @submit.prevent="capNhatThongTin">
                    
                    <div class="form-field">
                        <label class="form-field__label" for="full-name">Họ và tên:</label>
                        <input type="text" id="full-name" class="form-field__input" v-model="user.fullName" />
                    </div>

                    <div class="form-field">
                        <label class="form-field__label" for="old-password">Mật Khẩu Cũ:</label>
                        <input type="password" id="old-password" class="form-field__input" 
                               v-model="user.old_password" 
                               placeholder="Nhập mật khẩu hiện tại để xác thực" />
                    </div>
                    <div class="form-field">
                        <label class="form-field__label" for="password">Mật Khẩu Mới:</label>
                        <input type="password" id="password" class="form-field__input" 
                               v-model="user.password" 
                               placeholder="Để trống nếu không đổi mật khẩu" />
                    </div>

                    <div class="form-field">
                        <label class="form-field__label" for="bio">Giới thiệu ngắn:</label>
                        <textarea id="bio" class="form-field__input form-field__textarea" rows="4"
                            v-model="user.bio"></textarea>
                    </div>

                    <div class="form-field">
                        <label class="form-field__label" for="email">Email:</label>
                        <input type="email" id="email" class="form-field__input" v-model="user.email" disabled />
                    </div>

                    <div class="form-field">
                        <label class="form-field__label" for="phone">Số Điện Thoại:</label>
                        <input type="tel" id="phone" class="form-field__input" v-model="user.phone" />
                    </div>

                    <button type="submit" class="button button--primary">
                        Cập nhật thông tin
                    </button>
                </form>
            </section>
        </main>
    </div>
</template>

<script>
import axios from 'axios';
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';
import avatarUser from '@/assets/images/ANH/hocviena.png';

export default {
    data() {
        return {
            user: {
                name: 'Đang tải...',
                avatar: avata,
                fullName: 'Đang tải...',
                old_password: '', // Thêm trường mật khẩu cũ
                password: '',     // Mật khẩu mới
                bio: 'Đang tải...',
                email: 'loading@example.com',
                phone: '0000000000'
            },
            logo: logo,
            avata: avata,
            avatarUser: avatarUser,
        };
    },
    mounted() {
        this.layThongTinTaiKhoan();
    },
    methods: {
        layThongTinTaiKhoan() {
            // ... (Giữ nguyên logic lấy thông tin cũ của bạn) ...
            const token = localStorage.getItem("key_khach_hang");
            if (!token) {
                this.$toast.warning('Bạn cần đăng nhập để xem thông tin!');
                this.$router.push('/khach-hang/dang-nhap');
                return;
            }

            axios.get("http://127.0.0.1:8000/api/khach-hang/thong-tin-tai-khoan", {
                headers: { Authorization: 'Bearer ' + token }
            })
            .then((res) => {
                if (res.data.status === 1 && res.data.data) {
                    const data = res.data.data;
                    this.user.fullName = data.ho_ten;
                    this.user.email = data.email;
                    this.user.phone = data.so_dien_thoai;
                    this.user.bio = data.gioi_thieu_ngan || '';
                    this.user.avatar = data.anh_dai_dien || this.avatarUser; 
                } else {
                    this.$toast.error('Phiên đăng nhập hết hạn.');
                    localStorage.removeItem("key_khach_hang");
                    this.$router.push('/khach-hang/dang-nhap');
                }
            })
            .catch(() => {
                this.$toast.error('Lỗi xác thực.');
                localStorage.removeItem("key_khach_hang");
                this.$router.push('/khach-hang/dang-nhap');
            });
        },
        
        capNhatThongTin() {
            const token = localStorage.getItem("key_khach_hang");
            if (!token) {
                this.$toast.error('Vui lòng đăng nhập lại!');
                this.$router.push('/khach-hang/dang-nhap');
                return;
            }

            // VALIDATION LOGIC TRƯỚC KHI GỬI
            // Nếu nhập mật khẩu mới mà KHÔNG nhập mật khẩu cũ -> Báo lỗi ngay
            if (this.user.password && !this.user.old_password) {
                this.$toast.warning('Vui lòng nhập mật khẩu cũ để xác thực đổi mật khẩu!');
                return;
            }

            const payload = {
                ho_ten: this.user.fullName,
                so_dien_thoai: this.user.phone,
                gioi_thieu_ngan: this.user.bio,
            };

            // Nếu có đổi pass thì gửi cả pass cũ và pass mới
            if (this.user.password) {
                payload.password = this.user.password;         // Pass mới
                payload.old_password = this.user.old_password; // Pass cũ
            }
            
            axios.post("http://127.0.0.1:8000/api/khach-hang/cap-nhat-thong-tin", payload, {
                headers: { Authorization: 'Bearer ' + token }
            })
            .then((res) => {
                if (res.data.status === 1) {
                    this.$toast.success(res.data.message || 'Cập nhật thông tin thành công!');
                    // Reset lại các ô mật khẩu
                    this.user.password = ''; 
                    this.user.old_password = ''; 
                    this.layThongTinTaiKhoan();
                } else {
                    // Hiển thị lỗi từ backend (ví dụ: Mật khẩu cũ không đúng)
                    this.$toast.error(res.data.message || 'Cập nhật thất bại!');
                }
            })
            .catch((error) => {
                if (error.response && error.response.data.errors) {
                    const list = Object.values(error.response.data.errors);
                    list.forEach((v) => { this.$toast.error(v[0]); });
                } else {
                    // Nếu lỗi message dạng string (VD: trả về 400 Bad Request)
                    if(error.response && error.response.data && error.response.data.message) {
                         this.$toast.error(error.response.data.message);
                    } else {
                         this.$toast.error('Lỗi khi cập nhật thông tin!');
                    }
                }
                // Xóa pass để nhập lại
                this.user.password = ''; 
                this.user.old_password = ''; 
            });
        }
    }
}
</script>
<style scoped src="@/assets/css/thongtintk-hocvien.css"></style>