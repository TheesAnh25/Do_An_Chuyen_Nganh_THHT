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

        <main class="course-page-content">
            <article class="card course-card">
                <div class="course-card__image-wrapper">
                    <img :src="course.hinh_anh" alt="Banner khóa học" class="course-card__image" style="height: auto;" />
                </div>

                <div class="course-card__header">
                    <div class="course-card__title-group">
                        <h1 class="course-card__title">{{ course.ten_khoa_hoc }}</h1>
                        <p class="course-card__subtitle">{{ course.mo_ta_ngan }}</p>
                    </div>
                    <div class="course-card__price">{{ formatCurrency(course.gia) }}</div>
                </div>

                <div class="course-card__meta">
                    <div class="course-stats-grid">
                        <div class="stat-item" v-for="(stat, index) in course.stats" :key="index">
                            <div class="stat-item__icon-wrapper">
                                <img :src="stat.icon" :alt="stat.alt" />
                            </div>
                            <p class="stat-item__text">
                                <span v-for="(text, i) in stat.text" :key="i">{{ text }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <button type="button" @click="dangKyHoc" class="button button--primary" :disabled="loading">
                        {{ loading ? 'Đang tạo đơn...' : 'ĐĂNG KÝ HỌC NGAY' }}
                    </button>
                </div>
            </article>

            <section class="card course-benefits">
                <h2 class="card__title">Bạn sẽ học được gì?</h2>
                <ul class="benefit-list">
                    <li v-for="(benefit, i) in course.benefits" :key="i">{{ benefit }}</li>
                </ul>
            </section>

            <section class="card course-syllabus">
                <h2 class="card__title">Nội dung khóa học</h2>
                <ul class="syllabus-list">
                    <li v-for="(item, i) in course.noi_dung" :key="i">
                        <template v-if="item.type === 'chapter'">{{ item.title }}</template>
                        <template v-else>
                            <router-link :to="`/hoc-vien/kiem-tra/${course.id_khoa_hoc}`" class="botext">{{ item.title }}</router-link>
                        </template>
                    </li>
                </ul>
            </section>

            <section class="card course-description">
                <h2 class="card__title">Mô tả chi tiết</h2>
                <div class="description-content">
                    <p>{{ course.mo_ta }}</p>
                </div>
            </section>

            <section class="card course-reviews">
                <div class="card__header">
                    <h2 class="card__title">Đánh giá của học viên</h2>
                    <span class="overall-rating">
                        {{ course.rating.overall }}
                        <img v-for="n in 5" :key="n" :src="star" alt="sao" class="sao-icon" 
                             :style="{ opacity: n <= Math.round(parseFloat(course.rating.overall)) ? 1 : 0.3 }" />
                        <span style="font-size: 14px; color: #666; font-weight: normal;">({{ course.rating.count }} đánh giá)</span>
                    </span>
                </div>

                <div class="review-form mb-4">
                    <h3 style="font-size: 18px; margin-bottom: 10px;">Viết đánh giá của bạn</h3>
                    <div class="star-rating-input mb-2">
                        <span v-for="n in 5" :key="n" 
                              @click="newReview.rating = n" 
                              class="star-cursor">
                            {{ n <= newReview.rating ? '⭐' : '☆' }}
                        </span>
                    </div>
                    <textarea v-model="newReview.comment" class="form-control" rows="3" placeholder="Chia sẻ cảm nhận của bạn về khóa học..."></textarea>
                    <button @click="guiDanhGia" class="button button--primary mt-2" :disabled="isSubmitting">
                        {{ isSubmitting ? 'Đang gửi...' : 'Gửi Đánh Giá' }}
                    </button>
                </div>

                <div class="review-list">
                    <article class="review-card" v-for="(review, i) in course.reviews" :key="i">
                           <div class="review-card__header">
                                <div class="review-card__author">
                                    <img :src="review.avatar || avata" class="review-card__avatar" />
                                    <span class="review-card__name">{{ review.name }}</span>
                                    <span style="font-size: 12px; color: #999; margin-left: 10px;">{{ review.date }}</span>
                                </div>
                                <span class="review-card__rating">
                                    <img v-for="n in 5" :key="n" :src="star" class="sao-icon1" 
                                         :style="{ opacity: n <= review.rating ? 1 : 0.3 }"/>
                                </span>
                            </div>
                            <p class="review-card__body">{{ review.comment }}</p>
                    </article>
                    <p v-if="course.reviews.length === 0" class="text-center text-muted">Chưa có đánh giá nào.</p>
                </div>
            </section>
        </main>
    </div>
</template>

<script>
import axios from 'axios';
// Import các ảnh
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';
import banner from '@/assets/images/ANH/CHITIET.svg'; 
import star from '@/assets/images/ANH/sao.png';
import leIcon from '@/assets/images/ANH/le.svg';
import timeIcon from '@/assets/images/ANH/time.svg';
import slIcon from '@/assets/images/ANH/sl.svg';
import saoIcon from '@/assets/images/ANH/sao.svg';

export default {
    data() {
        return {
            loading: false, // Loading cho nút đăng ký
            isSubmitting: false, // Loading cho nút gửi đánh giá
            courseId: this.$route.params.id || 1, 
            
            // Dữ liệu đánh giá mới
            newReview: {
                rating: 5,
                comment: ''
            },

            // Các biến ảnh
            logo: logo,
            avata: avata,
            star: star,
            leIcon: leIcon,
            timeIcon: timeIcon,
            slIcon: slIcon,
            saoIcon: saoIcon,

            // Dữ liệu khóa học
            course: {
                ten_khoa_hoc: 'Đang tải...',
                hinh_anh: banner, 
                mo_ta_ngan: 'Loading...',
                gia: 0, 
                mo_ta: '...',
                stats: [],
                benefits: [],
                noi_dung: [],
                // Dữ liệu rating
                rating: { overall: '0', count: 0 },
                reviews: [] 
            },
        };
    },
    methods: {
        formatCurrency(amount) {
            if (typeof amount !== 'number') return amount;
            // Format VND hoặc USD tùy bạn chọn
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
        },

        // --- HÀM TẢI DỮ LIỆU KHÓA HỌC & ĐÁNH GIÁ ---
        loadCourseData() {
            // Gọi API lấy chi tiết (Backend cần trả về cả reviews và rating_avg)
            axios.get(`http://127.0.0.1:8000/api/admin/loai-khoa-hoc/edit/${this.courseId}`)
                .then((res) => {
                    if (res.data.status) {
                        const data = res.data.data;
                        const reviews = res.data.reviews || []; 
                        const avg = res.data.rating_avg || 0;
                        const count = res.data.review_count || 0;

                        this.course.ten_khoa_hoc = data.ten_khoa_hoc;
                        this.course.hinh_anh = data.hinh_anh;
                        this.course.mo_ta_ngan = data.mo_ta_ngan;
                        this.course.gia = parseFloat(data.gia) || 0;
                        this.course.mo_ta = data.mo_ta;
                        this.course.id_khoa_hoc = data.id;

                        // Cập nhật stats
                        this.course.stats = [
                            { icon: this.leIcon, alt: 'Cấp độ', text: [data.trinh_do] },
                            { icon: this.timeIcon, alt: 'Thời gian', text: [data.thoi_gian] },
                            { icon: this.slIcon, alt: 'Học viên', text: ['1.200+ người'] },
                            { icon: this.saoIcon, alt: 'Đánh giá', text: [`${avg}/5`] }
                        ];

                        // Xử lý Benefits
                        try {
                            this.course.benefits = data.hoc_duoc_gi ? data.hoc_duoc_gi.split('\n') : [];
                        } catch (e) {
                            this.course.benefits = ["Nội dung đang cập nhật"];
                        }
                        
                        // Xử lý Nội dung (JSON)
                        try {
                            this.course.noi_dung = data.noi_dung ? JSON.parse(data.noi_dung) : [];
                        } catch (e) {
                            this.course.noi_dung = [];
                        }

                        // --- XỬ LÝ ĐÁNH GIÁ ---
                        this.course.rating = { overall: avg, count: count };
                        
                        this.course.reviews = reviews.map(r => ({
                            name: r.khach_hang ? r.khach_hang.ho_ten : 'Ẩn danh',
                            avatar: (r.khach_hang && r.khach_hang.anh_dai_dien) ? r.khach_hang.anh_dai_dien : this.avata,
                            rating: r.so_sao,
                            comment: r.noi_dung,
                            date: new Date(r.created_at).toLocaleDateString('vi-VN')
                        }));

                    } else {
                        this.course.ten_khoa_hoc = "Không tìm thấy khóa học";
                    }
                })
                .catch((err) => {
                    console.error(err);
                    this.$toast.error("Lỗi khi tải dữ liệu khóa học");
                });
        },

        // --- HÀM GỬI ĐÁNH GIÁ ---
        async guiDanhGia() {
            const token = localStorage.getItem("key_khach_hang");
            if (!token) {
                this.$toast.warning('Vui lòng đăng nhập để đánh giá!');
                this.$router.push('/khach-hang/dang-nhap');
                return;
            }

            if (!this.newReview.comment.trim()) {
                this.$toast.warning('Vui lòng nhập nội dung đánh giá');
                return;
            }

            this.isSubmitting = true;
            try {
                const res = await axios.post('http://127.0.0.1:8000/api/hoc-vien/gui-danh-gia', {
                    id_khoa_hoc: this.courseId,
                    so_sao: this.newReview.rating,
                    noi_dung: this.newReview.comment
                }, {
                    headers: { Authorization: 'Bearer ' + token }
                });

                if (res.data.status === 1) {
                    this.$toast.success('Đánh giá thành công!');
                    this.newReview.comment = ''; // Reset form
                    this.newReview.rating = 5;
                    this.loadCourseData(); // Tải lại trang để hiện đánh giá mới ngay lập tức
                } else {
                    this.$toast.error(res.data.message);
                }
            } catch (error) {
                console.error(error);
                this.$toast.error('Có lỗi xảy ra khi gửi đánh giá.');
            } finally {
                this.isSubmitting = false;
            }
        },

        // --- HÀM ĐĂNG KÝ HỌC (GIỮ NGUYÊN) ---
        async dangKyHoc() {
            const token = localStorage.getItem("key_khach_hang");
            if (!token) {
                this.$toast.warning('Vui lòng đăng nhập để đăng ký khóa học.');
                this.$router.push('/khach-hang/dang-nhap');
                return;
            }
            this.loading = true;
            const payload = {
                id_khoa_hoc: this.courseId,
                gia_khoa_hoc: this.course.gia, 
            };
            try {
                const res = await axios.post("http://127.0.0.1:8000/api/hoc-vien/dang-ky-khoa-hoc", payload, {
                    headers: { Authorization: 'Bearer ' + token }
                });
                if (res.data.status === 1) {
                    this.$toast.success(res.data.message);
                    localStorage.setItem('checkout_id_dang_ky', res.data.id_dang_ky);
                    localStorage.setItem('checkout_ma_giao_dich', res.data.ma_giao_dich);
                    localStorage.setItem('checkout_tong_tien', res.data.tong_tien);
                    localStorage.setItem('checkout_ten_khoa_hoc', this.course.ten_khoa_hoc);
                    this.$router.push('/hoc-vien/xac-nhan-thanh-toan');
                } else {
                    this.$toast.error(res.data.message);
                }
            } catch (error) {
                this.$toast.error('Đã xảy ra lỗi khi tạo đơn hàng.');
            } finally {
                this.loading = false;
            }
        }
    },
    mounted() {
        this.loadCourseData();
    }
}
</script>

<style scoped src="@/assets/css/chiTietKhoaHoc.css"></style>

<style scoped>
/* CSS RIÊNG CHO PHẦN ĐÁNH GIÁ */
.review-form {
    border-bottom: 1px solid #eee; 
    padding-bottom: 20px;
}
.form-control { 
    width: 100%; 
    padding: 10px; 
    border: 1px solid #ddd; 
    border-radius: 4px; 
    margin-bottom: 10px; 
}
.star-rating-input span { 
    cursor: pointer; 
    font-size: 24px; 
    margin-right: 5px;
    transition: color 0.2s;
}
.star-rating-input span:hover { 
    color: gold; 
}
.star-cursor {
    cursor: pointer;
}
.text-center {
    text-align: center;
}
.text-muted {
    color: #6c757d;
}
</style>