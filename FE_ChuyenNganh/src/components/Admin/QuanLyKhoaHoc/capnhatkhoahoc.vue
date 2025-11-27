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
            <form class="add-course-form" @submit.prevent="updateCourse">
                <section class="card course-card">
                    
                    <div class="form-field" style="margin-bottom: 16px;">
                        <label for="course-image-url">Link Hình Ảnh</label>
                        <input type="text" id="course-image-url" v-model="course.hinh_anh" 
                               class="form-field__input" 
                               placeholder="https://example.com/image.png">
                    </div>

                    <div class="form-row">
                        <div class="form-field form-field--large">
                            <label for="course-name">Tên khóa học</label>
                            <input type="text" v-model="course.ten_khoa_hoc" class="form-field__input"
                                placeholder="Nhập tên khóa học" />
                        </div>
                        <div class="form-field">
                            <label for="course-price">Giá</label>
                            <input type="text" v-model="course.gia" class="form-field__input"
                                placeholder="Free / $50" />
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="course-short-desc">Mô tả ngắn</label>
                        <input type="text" v-model="course.mo_ta_ngan" class="form-field__input"
                            placeholder="Nhập mô tả khóa học ngắn gọn" />
                    </div>

                    <div class="course-stats-grid">
                        <div class="stat-item">
                            <div class="stat-item__icon-wrapper">
                                <img :src="levelIcon" alt="Icon Cấp độ" />
                            </div>
                            <input type="text" v-model="course.trinh_do" class="form-field__input form-field__input--small"
                                placeholder="Nhập trình độ" />
                        </div>
                        <div class="stat-item">
                            <div class="stat-item__icon-wrapper">
                                <img :src="timeIcon" alt="Icon Thời gian" />
                            </div>
                            <input type="text" v-model="course.thoi_gian" class="form-field__input form-field__input--small"
                                placeholder="Nhập thời gian" />
                        </div>
                    </div>
                </section>

                <section class="card">
                    <h2 class="card__title">Bạn sẽ học được gì?</h2>
                    <textarea v-model="course.hoc_duoc_gi" class="form-field__input form-field__textarea" rows="5"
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
                        <li v-for="(item, index) in course.noi_dung" :key="index"
                            :class="item.type === 'chapter' ? 'syllabus-chapter' : 'syllabus-lesson'">
                            
                            <input type="text" v-model="item.title" class="form-field__input" 
                                   placeholder="Nhập tên chương...">
                            
                            <button type="button" @click="removeChapter(index)" class="button button--delete" 
                                    style="margin-left: 10px; border: none; background: #ffcccc; color: #c00; cursor: pointer;">
                                X
                            </button>
                        </li>
                    </ul>
                </section>

                <section class="card">
                    <h2 class="card__title">Mô tả chi tiết</h2>
                    <textarea v-model="course.mo_ta" class="form-field__input form-field__textarea" rows="8"
                        placeholder="Nhập nội dung mô tả chi tiết..."></textarea>
                </section>

                <div class="form-actions">
                    <button type="submit" class="button button--primary">Cập Nhật khóa học</button>
                    <button type="button" class="button button--danger" @click="deleteCourse">Xóa Khóa học</button>
                </div>
            </form>
        </main>
    </div>
</template>

<script>
// Sửa: Chuyển từ <script setup> sang Options API
import axios from 'axios';
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';
import levelIcon from '@/assets/images/ANH/le.svg';
import timeIcon from '@/assets/images/ANH/time.svg';
import starIcon from '@/assets/images/ANH/sao.png';

export default {
    data() {
        return {
            courseId: this.$route.params.id, // Lấy ID từ URL
            course: {
                // Đây là cấu trúc khớp với backend
                id: this.$route.params.id,
                ten_khoa_hoc: "",
                hinh_anh: "",
                mo_ta_ngan: "",
                gia: "",
                trinh_do: "",
                thoi_gian: "",
                hoc_duoc_gi: "",
                noi_dung: [], // Sửa: Phải là mảng để v-for
                mo_ta: "",
            },
            
            // Đưa import vào data
            logo: logo,
            avata: avata,
            levelIcon: levelIcon,
            timeIcon: timeIcon,
            starIcon: starIcon,
            
            // Dữ liệu reviews demo (giữ nguyên)
            reviews: [
                { name: 'mr.A', avatar: '@/assets/images/ANH/logo.png', text: 'khóa học rất hay và bổ ích' },
            ],
        };
    },
    methods: {
        // Hàm tải dữ liệu của 1 khóa học
        loadCourseData() {
            // Cần hàm "edit" trong Controller
            axios
                .get(`http://127.0.0.1:8000/api/admin/loai-khoa-hoc/edit/${this.courseId}`, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        this.course = res.data.data;
                        // Quan trọng: Chuyển chuỗi JSON 'noi_dung' về mảng
                        try {
                            this.course.noi_dung = JSON.parse(res.data.data.noi_dung) || [];
                        } catch (e) {
                            this.course.noi_dung = []; // Đặt là mảng rỗng nếu parse lỗi
                        }
                    } else {
                        this.$toast.success(res.data.message);
                    }
                })
                .catch((err) => {
                    console.error(err);
                    this.$toast.success("Có lỗi xảy ra khi tải dữ liệu khóa học.");
                });
        },
        // Hàm Cập nhật khóa học
        updateCourse() {
            // 1. Tạo bản sao để gửi
            let dataToSend = { ...this.course };
            // 2. Chuyển mảng 'noi_dung' thành chuỗi JSON
            dataToSend.noi_dung = JSON.stringify(dataToSend.noi_dung);
            
            axios
                .post("http://127.0.0.1:8000/api/admin/loai-khoa-hoc/update", dataToSend, {
                    headers: {
                        Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                    }
                })
                .then((res) => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        this.$router.push('/admin/quan-ly-khoa-hoc');
                    }
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v) => {
                        this.$toast.success(v[0]);
                    });
                });
        },
        // Hàm Xóa khóa học
        deleteCourse() {
            if (confirm('Bạn có chắc muốn xóa khóa học này?')) {
                axios
                    .post("http://127.0.0.1:8000/api/admin/loai-khoa-hoc/delete", { id: this.courseId }, {
                        headers: {
                            Authorization: 'Bearer ' + localStorage.getItem("key_admin")
                        }
                    })
                    .then((res) => {
                        if (res.data.status) {
                            this.$toast.success(res.data.message);
                            this.$router.push('/admin/quan-ly-khoa-hoc');
                        }
                    })
                    .catch((err) => {
                        this.$toast.success("Có lỗi xảy ra khi xóa.");
                    });
            }
        },
        // Các hàm cho Syllabus
        addChapter() {
            this.course.noi_dung.push({
                type: 'chapter',
                title: ''
            });
        },
        removeChapter(index) {
            this.course.noi_dung.splice(index, 1);
        },
        // Các hàm demo (giữ nguyên)
        deleteReview(index) {
            this.reviews.splice(index, 1);
        }
    },
    // Tải dữ liệu khi trang được mở
    mounted() {
        this.loadCourseData();
    }
}
</script>

<style scoped src="@/assets/css/capNhatKhoaHoc.css"></style>