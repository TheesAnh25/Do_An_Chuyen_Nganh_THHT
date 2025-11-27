<template>
    <div>
        <div class="head">
            <div class="head-trai">
                <img :src="logo" alt="Logo" class="head-trai-logo" />
                <p class="head-trai-text">F3-DevTalk</p>
            </div>
            <div class="head-phai">
                <router-link to="/admin/quan-ly-giao-dich" class="head-phai-text">Giao dịch</router-link>
                <router-link to="/admin/thong-ke" class="head-phai-text">Thống Kê</router-link>
                <router-link to="/admin/quan-ly-khach-hang" class="head-phai-text">Tài khoản</router-link>
                <router-link to="/admin/quan-ly-khoa-hoc" class="head-phai-text">Khóa Học</router-link>
                <img :src="avata" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <main class="page-content">
            <form class="add-course-form" @submit.prevent="themMoi">
                <section class="card course-card">
                    
                    <div class="form-field" style="margin-bottom: 16px;">
                        <label for="course-image-url">Link Hình Ảnh</label>
                        <input type="text" id="course-image-url" v-model="create.hinh_anh" 
                               class="form-field__input" 
                               placeholder="https://example.com/image.png">
                    </div>

                    <div class="form-row">
                        <div class="form-field form-field--large">
                            <label for="course-name">Tên khóa học</label>
                            <input type="text" v-model="create.ten_khoa_hoc" class="form-field__input"
                                placeholder="Nhập tên khóa học">
                        </div>
                        <div class="form-field">
                            <label for="course-price">Giá</label>
                            <input type="text" v-model="create.gia" class="form-field__input"
                                placeholder="Free / $50">
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="course-short-desc">Mô tả ngắn</label>
                        <input type="text" v-model="create.mo_ta_ngan" class="form-field__input"
                            placeholder="Nhập mô tả khóa học ngắn gọn">
                    </div>

                    <div class="course-stats-grid">
                        <div class="stat-item">
                            <div class="stat-item__icon-wrapper">
                                <img :src="levelIcon" alt="Icon Cấp độ">
                            </div>
                            <input type="text" v-model="create.trinh_do" class="form-field__input form-field__input--small"
                                placeholder="Nhập trình độ">
                        </div>
                        <div class="stat-item">
                            <div class="stat-item__icon-wrapper">
                                <img :src="timeIcon" alt="Icon Thời gian">
                            </div>
                            <input type="text" v-model="create.thoi_gian" class="form-field__input form-field__input--small"
                                placeholder="Nhập thời gian">
                        </div>
                    </div>
                </section>

                <section class="card">
                    <h2 class="card__title">Bạn sẽ học được gì?</h2>
                    <textarea v-model="create.hoc_duoc_gi" class="form-field__input form-field__textarea" rows="5"
                        placeholder="Nhập nội dung... (mỗi gạch đầu dòng 1 nội dung)"></textarea>
                </section>

                <section class="card course-syllabus">
                    <div class="card__header">
                        <h2 class="card__title">Nội dung khóa học</h2>
                        <div class="button-group">
                            <button type="button" class="button button--icon button--blue" @click="addChapter"
                                aria-label="Thêm chương trình">+</button>
                             <router-link to="/admin/bai-giang/them">
                                <button type="button" class="button button--icon button--orange"
                                    aria-label="Thêm bài học">+</button>
                            </router-link>
                        </div>
                    </div>
                    <ul class="syllabus-list">
                        <li v-for="(item, index) in create.noi_dung" :key="index"
                            :class="item.type === 'chapter' ? 'syllabus-chapter' : 'syllabus-lesson'">
                            
                            <input type="text" v-model="item.title" class="form-field__input" 
                                   placeholder="Nhập tên chương...">
                            
                            <button type="button" @click="removeChapter(index)" class="button button--delete" 
                                    style="margin-left: 10px; border: none; background: #ffcccc; color: #c00; cursor: pointer;">
                                X
                            </button>
                        </li>
                    </ul>
                    <p v-if="create.noi_dung.length === 0" style="padding: 10px; text-align: center; color: #777;">
                        Chưa có chương nào. Bấm nút + màu xanh để thêm chương.
                    </p>
                </section>

                <section class="card">
                    <h2 class="card__title">Mô tả chi tiết</h2>
                    <textarea v-model="create.mo_ta" class="form-field__input form-field__textarea" rows="8"
                        placeholder="Nhập nội dung mô tả chi tiết..."></textarea>
                </section>

                <button type="submit" class="button button--primary button--submit">
                    Thêm khóa học
                </button>
            </form>
        </main>
    </div>
</template>

<script>
import axios from "axios";
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';
import levelIcon from '@/assets/images/ANH/le.svg';
import timeIcon from '@/assets/images/ANH/time.svg';

export default {
    data() {
        return {
            create: {
                ten_khoa_hoc: "",
                hinh_anh: "",
                mo_ta_ngan: "",
                gia: "",
                trinh_do: "",
                thoi_gian: "",
                hoc_duoc_gi: "",
                noi_dung: [], // Bắt đầu là mảng rỗng
                mo_ta: "",
            },
            
            logo: logo,
            avata: avata,
            levelIcon: levelIcon,
            timeIcon: timeIcon,
        }
    },
    methods: {
        // Thêm một chương mới
        addChapter() {
            this.create.noi_dung.push({
                type: 'chapter',
                title: ''
            });
        },
        // Xóa một chương
        removeChapter(index) {
            this.create.noi_dung.splice(index, 1);
        },
        // Gửi form
        themMoi() {
            // 1. Tạo bản sao dữ liệu
            let dataToSend = { ...this.create };
            // 2. Chuyển mảng 'noi_dung' thành chuỗi JSON
            dataToSend.noi_dung = JSON.stringify(this.create.noi_dung); 

            axios
                .post("http://127.0.0.1:8000/api/admin/loai-khoa-hoc/create", dataToSend, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                })
                .then((res) => {
                    this.$toast.success(res.data.message); 
                    this.$router.push('/admin/quan-ly-khoa-hoc'); 
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v) => {
                        this.$toast.success(v[0]); 
                    });
                })
        },
    },
};
</script>

<style scoped src="@/assets/css/themKhoaHoc.css"></style>