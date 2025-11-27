<template>
    <div class="dangnhap">
        <!-- PHẦN HEADER -->
        <div class="head">
            <div class="head-trai">
                <img src="@/assets/images/ANH/logo.png" alt="Logo" class="head-trai-logo" />
                <p class="head-trai-text">F3-DevTalk</p>
            </div>
            <div class="head-phai">
                <router-link to="/hoc-vien/trang-chu" class="head-phai-text">Trang Chủ</router-link>
                <router-link to="/hoc-vien/khoa-hoc" class="head-phai-text"> Khóa Học</router-link>
                <router-link to="/hoc-vien/khoa-hoc-dang-ki" class="head-phai-text">Khóa Học Đã Đăng Ký</router-link>
                <router-link to="/hoc-vien/thong-tin-tai-khoan" class="head-phai-text">Thông Tin Tài Khoản</router-link>

                <img src="@/assets/images/ANH/avata.png" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <!-- PHẦN BODY -->
        <div class="body">
            <img src="@/assets/images/ANH/hinhtron.svg" class="body-tron" />
            <img src="@/assets/images/ANH/cu_dangnhap.svg" class="body-cuDangNhap" />

            <div class="body-box">
                <p class="body-box-tieuDe">Đăng Nhập</p>

                <form>
                    <input v-model="tai_Khoan.email" type="email" placeholder="Nhập email" />
                    <br />
                    <input v-model="tai_Khoan.password" type="password" placeholder="Nhập mật khẩu" />
                    <br />
                    <a href="#" class="body-box-quenMatKhau">Quên mật khẩu?</a>
                    <br />

                    <div class="body-box-buttonDangNhapVaDangKy">
                        <button v-on:click="dangNhap()" type="button">Đăng nhập</button>
                        <router-link to="/khach-hang/dang-ky" class="body-box-dangKyTaiKhoan"><button>Đăng ký tài
                                khoản</button></router-link>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios'
export default {
    data() {
        return {
            tai_Khoan: {
                'email': "",
                'password': "",
            }
        }
    },
    mounted() {
        // this.kiemTraDangNhap();
    },
    methods: {
        dangNhap() {
            axios.post("http://127.0.0.1:8000/api/khach-hang/dang-nhap", this.tai_Khoan)
                .then((res) => {
                    if (res.data.status == 1) {

                        if (this.$toast) 
                        this.$toast.success(res.data.message);
                        // Reset form
                        this.tai_Khoan = { email: "", password: "" };

                        // 1. LƯU TOKEN VÀ ROLE TỪ SERVER (QUAN TRỌNG)
                        localStorage.setItem("key_khach_hang", res.data.key);
                        localStorage.setItem("role", res.data.role); // <--- Lấy role thực tế từ DB

                        // Xóa key admin cũ nếu có để tránh xung đột
                        localStorage.removeItem("key_admin");

                        // Cấu hình header Auth mặc định cho các request sau
                        axios.defaults.headers.common['Authorization'] = 'Bearer ' + res.data.key;

                        // 2. ĐIỀU HƯỚNG DỰA TRÊN QUYỀN (ROLE)
                        if (res.data.role == 1) {
                            // Nếu là ADMIN -> Vào trang quản lý
                            this.$router.push('/admin/quan-ly-khach-hang');
                        } else {
                            // Nếu là HỌC VIÊN (hoặc user thường) -> Vào trang chủ
                            this.$router.push('/hoc-vien/trang-chu');
                        }

                    } else {
                        if (this.$toast) this.$toast.error(res.data.message);
                    }
                })
                .catch((res) => {
                    // Giữ nguyên phần xử lý lỗi
                    if (res.response && res.response.data.errors) {
                        const list = Object.values(res.response.data.errors);
                        list.forEach((v) => {
                            if (this.$toast) this.$toast.error(v[0]);
                        });
                    } else {
                        if (this.$toast) this.$toast.error("Đăng nhập thất bại. Vui lòng thử lại!");
                    }
                });
        },
        kiemTraDangNhap() {
            axios
                .get("http://127.0.0.1:8000/api/khach-hang/check-login", {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_khach_hang")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        this.$router.push('/hoc-vien/trang-chu');
                    }
                });
        },
    }
}
</script>

<style scoped>
/* //////// phần đầu trang //////// */
.head {
    width: 100%;
    height: 57px;
    background-color: #ffffff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
}

.head-trai {
    display: flex;
    align-items: center;
    margin-left: 20px;
    gap: 10px;
}

.head-trai-logo {
    height: 45px;
    width: 45px;
}

.head-trai-text {
    font-family: "Righteous", sans-serif;
    font-size: 25px;
    color: #1c3c92;
    opacity: 0.8;
}

.head-phai {
    margin-left: auto;
    margin-right: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.head-phai-text {
    font-family: "Poppins", sans-serif;
    color: #1c3c92;
    opacity: 0.75;
    font-size: 15px;
    text-decoration: none;
    font-weight: bold;
}

.head-phai-avata {
    width: 35px;
    height: 35px;
}

/* //////// phần thân //////// */
.body {
    width: 100%;
    height: 720px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
}

.body-tron {
    position: absolute;
    right: 0px;
    z-index: 0;
}

.body-cuDangNhap {
    width: 777px;
    height: 777px;
    position: absolute;
    right: 25px;
    top: -40px;
}

.body-box {
    width: 484px;
    height: 621px;
    background-color: #ffffff;
    box-shadow: 4px 4px 20px rgba(0, 0, 0, 0.15);
    margin-left: 110px;
    border-radius: 30px;
    text-align: center;
}

.body-box-tieuDe {
    font-family: "Poppins", sans-serif;
    font-weight: bold;
    font-size: 30px;
    margin-top: 50px;
    color: #1c3c92;
}

input {
    width: 372px;
    height: 54px;
    border: none;
    border-radius: 20px;
    margin-top: 30px;
    box-shadow: 0 4px 5px #afc8e1;
    padding-left: 20px;
    color: rgba(73, 99, 168, 0.5);
}

.body-box-quenMatKhau {
    font-family: "Poppins", sans-serif;
    font-size: 15px;
    color: #1c3c92;
    opacity: 0.75;
    margin-top: 35px;
    text-decoration: none;
    display: block;
}

button {
    width: 180px;
    height: 45px;
    background-color: rgba(28, 60, 146, 0.8);
    font-family: "Poppins", sans-serif;
    font-weight: bold;
    color: #ffffff;
    border: none;
    border-radius: 15px;
}

.body-box-dangKyTaiKhoan {
    width: 180px;
    height: 45px;
    background-color: #cad8fd;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-family: "Poppins", sans-serif;
    font-weight: bold;
    color: #4963a8;
}

.body-box-buttonDangNhapVaDangKy {
    margin: 0 auto;
    width: 90%;
    display: flex;
    justify-content: center;
    gap: 10px;
}
</style>
