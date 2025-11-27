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
                <router-link to="/admin/quan-ly-bai-hoc" class="head-phai-text">Bài Học</router-link> 
                <router-link to="/admin/quan-ly-danh-gia" class="head-phai-text active-link">Đánh Giá</router-link> 
                <img :src="avata" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <main class="page-content">
            <div class="toolbar">
                <div class="filter-group">
                    <label for="star-filter">Lọc theo đánh giá</label>
                    <select id="star-filter" class="status-selector" v-model="selectedStar">
                        <option value="all">Tất cả</option>
                        <option value="5">5 Sao (Tuyệt vời)</option>
                        <option value="4">4 Sao (Tốt)</option>
                        <option value="3">3 Sao (Khá)</option>
                        <option value="2">2 Sao (Trung bình)</option>
                        <option value="1">1 Sao (Kém)</option>
                    </select>
                </div>

                <div class="search-bar">
                    <img :src="searchIcon" alt="Tìm kiếm" />
                    <input type="text" placeholder="Tìm tên học viên hoặc khóa học..." v-model="searchQuery" />
                </div>
            </div>

            <section class="card user-table-card">
                <h2 class="card__title">Quản lý đánh giá</h2>

                <div class="table-responsive-wrapper">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">ID</th>
                                <th style="width: 150px;">Học viên</th>
                                <th style="width: 200px;">Khóa học</th>
                                <th style="width: 100px;">Đánh giá</th>
                                <th>Nội dung bình luận</th>
                                <th style="width: 120px;">Ngày tạo</th>
                                <th style="width: 100px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="review in filteredReviews" :key="review.id">
                                <td>{{ review.id }}</td>
                                
                                <td style="font-weight: 500;">
                                    {{ review.khach_hang ? review.khach_hang.ho_ten || review.khach_hang.ten_tai_khoan : 'Ẩn danh' }}
                                </td>
                                
                                <td style="color: #666;">
                                    {{ review.khoa_hoc ? review.khoa_hoc.ten_khoa_hoc : 'Đã xóa' }}
                                </td>

                                <td>
                                    <span class="user-badge" :class="getBadgeClass(review.so_sao)">
                                        {{ review.so_sao }} ⭐
                                    </span>
                                </td>

                                <td style="max-width: 300px;">
                                    <p style="margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" :title="review.noi_dung">
                                        {{ review.noi_dung }}
                                    </p>
                                </td>

                                <td>{{ formatDate(review.created_at) }}</td>

                                <td>
                                    <button type="button" class="button button--delete" @click="deleteReview(review.id)">
                                        Xóa
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <p v-if="filteredReviews.length === 0" style="text-align:center; padding: 20px; color: #888;">
                        Không tìm thấy đánh giá nào phù hợp.
                    </p>
                </div>
            </section>
        </main>
    </div>
</template>

<script>
import axios from 'axios';
import logoImg from '@/assets/images/ANH/logo.png';
import avataImg from '@/assets/images/ANH/avata.png';
import searchIconImg from '@/assets/images/ANH/kl.svg';

export default {
    data() {
        return {
            logo: logoImg,
            avata: avataImg,
            searchIcon: searchIconImg,

            reviews: [],         // Danh sách đánh giá gốc
            searchQuery: '',     // Từ khóa tìm kiếm
            selectedStar: 'all', // Filter theo sao
        }
    },
    mounted() {
        this.loadReviews();
    },
    computed: {
        filteredReviews() {
            return this.reviews.filter(review => {
                // 1. Lọc theo số sao
                // Lưu ý: value của option là string, so_sao từ DB có thể là number, nên dùng ==
                const matchesStar = this.selectedStar === 'all' || review.so_sao == this.selectedStar;

                // 2. Lọc theo từ khóa (Tìm tên học viên hoặc tên khóa học)
                const term = this.searchQuery.toLowerCase();
                const studentName = (review.khach_hang?.ho_ten || '').toLowerCase();
                const courseName = (review.khoa_hoc?.ten_khoa_hoc || '').toLowerCase();
                const content = (review.noi_dung || '').toLowerCase();

                const matchesSearch = studentName.includes(term) || courseName.includes(term) || content.includes(term);

                return matchesStar && matchesSearch;
            });
        }
    },
    methods: {
        loadReviews() {
            const token = localStorage.getItem("key_admin"); // Admin phải có quyền admin
            
            axios.get("http://127.0.0.1:8000/api/admin/danh-gia", {
                headers: { Authorization: 'Bearer ' + token }
            })
            .then((res) => {
                if (res.data.status === 1) {
                    this.reviews = res.data.data;
                }
            })
            .catch((err) => {
                console.error(err);
                if (this.$toast) this.$toast.error("Lỗi tải danh sách đánh giá.");
            });
        },

        deleteReview(id) {
            if(!confirm("Bạn có chắc chắn muốn xóa đánh giá này không?")) return;

            const token = localStorage.getItem("key_admin");
            axios.delete(`http://127.0.0.1:8000/api/admin/danh-gia/${id}`, {
                headers: { Authorization: 'Bearer ' + token }
            })
            .then((res) => {
                if (res.data.status === 1) {
                    if (this.$toast) this.$toast.success("Đã xóa đánh giá thành công!");
                    // Xóa trên giao diện client luôn cho nhanh
                    this.reviews = this.reviews.filter(r => r.id !== id);
                } else {
                    if (this.$toast) this.$toast.error("Xóa thất bại!");
                }
            })
            .catch(() => {
                if (this.$toast) this.$toast.error("Lỗi server khi xóa.");
            });
        },

        // Helper: Format ngày tháng
        formatDate(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            return date.toLocaleDateString('vi-VN');
        },

        // Helper: Chọn màu badge dựa trên số sao (Tái sử dụng class CSS có sẵn)
        getBadgeClass(star) {
            if (star >= 4) return 'status--student'; // Màu xanh (giả sử status--student là xanh)
            if (star == 3) return ''; // Màu mặc định (xám/đen)
            return 'status--staff'; // Màu đỏ/cam (giả sử status--staff là màu nổi bật khác)
        }
    }
}
</script>

<style scoped src="@/assets/css/quanLyTK.css"></style>