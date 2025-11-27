<template>
    <div>
        <div class="head">
            <div class="head-trai">
                <img :src="logo" alt="Logo" class="head-trai-logo" />
                <p class="head-trai-text mt-3">F3-DevTalk</p>
            </div>
            <div class="head-phai">
                <router-link to="/admin/quan-ly-giao-dich" class="head-phai-text">Giao dịch</router-link>
                <router-link to="/admin/thong-ke" class="head-phai-text">Thống Kê</router-link>
                <router-link to="/admin/quan-ly-khach-hang" class="head-phai-text">Tài khoản</router-link>
                <router-link to="/admin/quan-ly-khoa-hoc" class="head-phai-text">Khóa Học</router-link>
                <router-link to="/admin/quan-ly-bai-hoc" class="head-phai-text active-link">Bài Học</router-link> 
                <router-link to="/admin/quan-ly-danh-gia" class="head-phai-text active-link">Đánh Giá</router-link> 
                <img :src="avata" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <main class="page-content">
            <div class="toolbar">
                <div class="filter-group">
                    <label for="account-type-filter">Loại Tài khoản</label>
                    <select id="account-type-filter" class="status-selector" v-model="selectedType">
                        <option value="all">Tất cả</option>
                        <option value="student">Học viên</option>
                        <option value="staff">Nhân viên</option>
                    </select>
                </div>

                <div class="search-bar">
                    <img :src="searchIcon" alt="Tìm kiếm" />
                    <input type="text" placeholder="Tìm kiếm tài khoản" v-model="searchQuery" />
                </div>
            </div>

            <section class="card user-table-card">
                <h2 class="card__title">Quản lý tài khoản</h2>

                <div class="table-responsive-wrapper">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên</th> <th>SĐT</th>
                                <th>Email</th>
                                <th>Loại tài khoản</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="user in filteredUsers" :key="user.id">
                                <td>{{ user.id }}</td>
                                <td>{{ user.ho_ten || user.ten_tai_khoan }}</td> 
                                <td>{{ user.so_dien_thoai }}</td>
                                <td>{{ user.email }}</td>
                                <td>
                                    <span class="user-badge" :class="user.type === 'student' ? 'status--student' : 'status--staff'">
                                        {{ user.type === 'student' ? 'Học viên' : 'Nhân viên' }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="button button--delete" @click="deleteUser(user.id)">
                                        Xóa
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-if="filteredUsers.length === 0" style="text-align:center; padding: 20px;">
                        Không tìm thấy dữ liệu
                    </p>
                </div>
            </section>
        </main>
    </div>
</template>

<script>
import axios from 'axios';
// Import hình ảnh để sử dụng trong data()
import logoImg from '@/assets/images/ANH/logo.png';
import avataImg from '@/assets/images/ANH/avata.png';
import searchIconImg from '@/assets/images/ANH/kl.svg';

export default {
    data() {
        return {
            // 1. Khai báo hình ảnh để template sử dụng
            logo: logoImg,
            avata: avataImg,
            searchIcon: searchIconImg,

            // 2. Dữ liệu logic
            users: [], 		 // Chứa danh sách lấy từ API
            searchQuery: '', 	 // Từ khóa tìm kiếm
            selectedType: 'all', // Bộ lọc loại tài khoản
        }
    },
    mounted() {
        // Gọi hàm lấy danh sách ngay khi load trang
        this.layDanhSachKhachHang();
    },
    computed: {
        // Xử lý lọc và tìm kiếm tự động mỗi khi data thay đổi
        filteredUsers() {
            return this.users.filter(user => {
                // 1. Lọc theo loại (Dropdown)
                const matchesType = this.selectedType === 'all' || (user.type && user.type === this.selectedType);
                
                // 2. Lọc theo từ khóa (Tìm kiếm) - Chuyển về chữ thường để tìm không phân biệt hoa thường
                const term = this.searchQuery.toLowerCase();
                const name = (user.ho_ten || user.ten_tai_khoan || '').toLowerCase();
                const email = (user.email || '').toLowerCase();
                const phone = (user.so_dien_thoai || '').toLowerCase();

                const matchesSearch = name.includes(term) || email.includes(term) || phone.includes(term);

                return matchesType && matchesSearch;
            });
        }
    },
    methods: {
        layDanhSachKhachHang() {
            // Giả sử Admin dùng key riêng là 'key_admin' hoặc dùng chung cơ chế
            const token = localStorage.getItem("key_admin") || localStorage.getItem("key_khach_hang");

            axios.get("http://127.0.0.1:8000/api/admin/khach-hang", {
                headers: {
                    Authorization: 'Bearer ' + token
                }
            })
            .then((res) => {
                if (res.data.status == 1) {
                    // Gán dữ liệu từ API vào biến users
                    // Map thêm thuộc tính 'type' dựa trên 'role' từ API
                    this.users = res.data.data.map(u => ({
                        ...u,
                        // ✅ LOGIC CẬP NHẬT: role 1 là nhân viên ('staff'), role 0 là học viên ('student')
                        type: u.role === 1 ? 'staff' : 'student' 
                    }));
                }
            })
            .catch((err) => {
                console.error(err);
                if (this.$toast) this.$toast.error("Không thể tải danh sách tài khoản.");
            });
        },

        deleteUser(id) {
            // Xác nhận trước khi xóa
            if(!confirm("Bạn có chắc chắn muốn xóa tài khoản này không? Hành động này không thể hoàn tác.")) {
                return;
            }

            const token = localStorage.getItem("key_admin") || localStorage.getItem("key_khach_hang");

            axios.delete(`http://127.0.0.1:8000/api/admin/khach-hang/${id}`, {
                headers: {
                    Authorization: 'Bearer ' + token
                }
            })
            .then((res) => {
                if (res.data.status == 1) {
                    if (this.$toast) this.$toast.success(res.data.message);
                    
                    // Cập nhật lại giao diện bằng cách lọc bỏ user vừa xóa (nhanh hơn gọi lại API)
                    this.users = this.users.filter(user => user.id !== id);
                } else {
                    if (this.$toast) this.$toast.error(res.data.message);
                }
            })
            .catch((err) => {
                if (this.$toast) this.$toast.error("Có lỗi xảy ra khi xóa tài khoản.");
            });
        }
    }
}
</script>

<style scoped src="@/assets/css/quanLyTK.css"></style>