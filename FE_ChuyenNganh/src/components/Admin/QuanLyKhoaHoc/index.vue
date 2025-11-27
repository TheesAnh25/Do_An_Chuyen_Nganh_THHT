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

        <main class="main-content">
            <div class="content-container">
                <div class="content-header">
                    <h1 class="content-header__title">Danh sách các khóa học</h1>
                    <router-link to="/admin/quan-ly-khoa-hoc/them" class="button button--primary button--icon"
                        aria-label="Thêm khóa học mới">
                        +
                    </router-link>
                </div>

                <div class="courses-content">
                    <h2 class="courses-category-title">Tất cả khóa học</h2>
                    <div class="course-grid">
                        <article class="course-card" v-for="course in list" :key="course.id" style="background-color: azure; ">
                            <img :src="course.hinh_anh" :alt="course.ten_khoa_hoc" class="course-card__image rounded" style="height: auto; width: 200px; " />
                            <div class="course-card__text">
                                <h3 class="course-card__title">{{ course.ten_khoa_hoc }}</h3>
                                <p class="course-card__description">{{ course.mo_ta_ngan }}</p>
                            </div>
                            <router-link :to="'/admin/quan-ly-khoa-hoc/cap-nhat/' + course.id" class="course-card__button"
                                :aria-label="`Xem chi tiết khóa học ${course.ten_khoa_hoc}`">
                                &gt;
                            </router-link>
                        </article>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script>
// Sửa: Chuyển từ <script setup> sang Options API
import axios from 'axios';
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';

export default {
    data() {
        return {
            list: [], // Dữ liệu động từ API
            
            // Đưa import vào data
            logo: logo,
            avata: avata
        };
    },
    methods: {
        // Hàm gọi API để lấy danh sách
        loadData() {
            axios
                .get("http://127.0.0.1:8000/api/admin/loai-khoa-hoc/data", {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                })
                .then((res) => {
                    this.list = res.data.data;
                })
                .catch((error) => {
                    console.error("Lỗi khi tải dữ liệu:", error);
                    alert("Không thể tải danh sách khóa học.");
                });
        }
    },
    // Tự động gọi hàm loadData khi trang được tải
    mounted() {
        this.loadData();
    }
}
</script>

<style scoped src="@/assets/css/quanLyDanhSachKhoaHoc.css"></style>