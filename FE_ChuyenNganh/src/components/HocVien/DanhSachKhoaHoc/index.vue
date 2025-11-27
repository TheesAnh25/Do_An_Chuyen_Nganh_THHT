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
                <img :src="avata" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <section class="courses">
            <div class="courses-container">
                <h2 class="courses-main-title">Các Khóa Học của Chúng Tôi</h2>

                <div class="courses-content">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="courses-category-title">Tất cả khóa học</h3>

                        <div class="search-box">
                            <input type="text" placeholder="Tìm kiếm khóa học..." v-model="keyword"
                                @input="searchCourse">
                            <button class="search-btn">
                                🔍
                            </button>
                        </div>
                    </div>


                    <div class="course-grid">
                        <article class="course-card" v-for="course in list" :key="course.id"
                            style="background-color: azure; ">
                            <img :src="course.hinh_anh" :alt="course.ten_khoa_hoc" class="course-card__image rounded"
                                style="height: auto; width: 200px; " />
                            <div class="course-card__text">
                                <h4 class="course-card__title">{{ course.ten_khoa_hoc }}</h4>
                                <p class="course-card__description">
                                    {{ course.mo_ta_ngan }}
                                </p>
                            </div>

                            <router-link :to="'/hoc-vien/chi-tiet-khoa-hoc/' + course.id" class="course-card__button"
                                :aria-label="`Xem chi tiết khóa học ${course.ten_khoa_hoc}`">
                                &gt;
                            </router-link>
                        </article>
                    </div>

                </div>
            </div>
        </section>
    </div>
</template>

<script>
// Sửa: Chuyển sang Options API
import axios from 'axios';
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';
// Sửa: Xóa các import ảnh tĩnh (htmlImg, jsImg...)

export default {
    data() {
        return {
            originalList: [],
            list: [],
            keyword: "",
            logo: logo,
            avata: avata
        };
    },
    methods: {
        loadData() {
            axios

                .get("http://127.0.0.1:8000/api/admin/loai-khoa-hoc/data")
                .then((res) => {
                    this.originalList = res.data.data;
                    this.list = res.data.data;
                })
                .catch((error) => {
                    console.error("Lỗi khi tải danh sách:", error);
                });
            const token = localStorage.getItem("key_khach_hang");
            if (!token) {
                this.$toast.warning('Vui lòng đăng nhập để khóa học.');
                this.$router.push('/khach-hang/dang-nhap');
                return;
            }

            this.loading = true;
        },

        // 🔍 Hàm tìm kiếm
        searchCourse() {
            const text = this.keyword.toLowerCase();
            this.list = this.originalList.filter(course =>
                course.ten_khoa_hoc.toLowerCase().includes(text)
            );
        }
    },

    mounted() {
        this.loadData();
    }
};

</script>

<style scoped src="@/assets/css/danhsachkhoahoc.css"></style>