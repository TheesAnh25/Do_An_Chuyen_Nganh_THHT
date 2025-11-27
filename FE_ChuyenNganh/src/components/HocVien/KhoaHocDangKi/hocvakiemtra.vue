<template>
    <div>
        <!-- //// PHẦN HEAD /////// -->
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

        <!-- //////// PHẦN HỌC VÀ KIỂM TRA /////// -->
        <main class="lesson-content">
            <div v-if="loadingLesson" class="loading-state">
                Đang tải nội dung bài học...
            </div>
            <div v-else>
                <h1 class="lesson-card__title">{{ lesson.tieu_de }}</h1>

                <!-- Video -->
                <article class="lesson-card video-card">
                    <div class="video-card__player-wrapper">
                        <iframe v-if="lesson.video_url" :src="lesson.video_url" title="Video bài học" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen class="video-iframe"></iframe>

                        <div v-else class="no-video">
                            <img :src="videoThumb" class="video-anh" alt="Chưa có video" />
                            <p>Video đang được cập nhật...</p>
                        </div>
                    </div>
                </article>

                <!-- Tóm tắt nội dung -->
                <section class="lesson-card summary-card">
                    <h2 class="lesson-card__title">Tóm tắt nội dung</h2>
                    <div class="summary-card__body" v-html="lesson.tom_tat">
                    </div>
                </section>

                <!-- Trắc nghiệm -->
                <section class="lesson-card quiz-card">
                    <h2 class="lesson-card__title">Trắc nghiệm</h2>
                    <form class="quiz-form" @submit.prevent="submitQuiz">
                        <fieldset class="quiz-question" v-for="(q, index) in lesson.quiz_questions" :key="q.id">
                            <legend class="quiz-question__text">{{ (index + 1) }}. {{ q.text }}</legend>
                            <div class="quiz-option" v-for="(option, i) in q.options" :key="i">
                                <input type="radio" :id="`q${q.id}-${option.value}`" :name="`question_${q.id}`"
                                    :value="option.value" v-model="selectedAnswers[q.id]" required />
                                <label :for="`q${q.id}-${option.value}`">{{ option.label }}</label>
                            </div>
                        </fieldset>
                        <button type="submit" class="button button--primary" :disabled="loadingQuiz">
                            {{ loadingQuiz ? 'Đang chấm điểm...' : 'Nộp bài' }}
                        </button>

                        <!-- Hiển thị kết quả sau khi nộp bài -->
                        <div v-if="quizResult.score !== null" class="quiz-result">
                            <p class="quiz-result__score">
                                Điểm của bạn: {{ quizResult.score }} / {{ lesson.quiz_questions.length }}
                            </p>
                            <p
                                :class="{ 'text-success': quizResult.score >= lesson.quiz_questions.length / 2, 'text-fail': quizResult.score < lesson.quiz_questions.length / 2 }">
                                {{ quizResult.message }}
                            </p>
                        </div>
                    </form>
                </section>

                <!-- Bài tập -->
                <section class="lesson-card assignment-card">
                    <h2 class="lesson-card__title">Bài tập: {{ lesson.bai_tap.tieu_de }}</h2>
                    <div class="assignment-card__body" v-html="lesson.bai_tap.noi_dung">
                    </div>
                    <button type="button" class="button button--primary" @click="markCompleted"
                        :disabled="loadingComplete">
                        {{ loadingComplete ? 'Đang hoàn thành...' : 'Đánh dấu đã hoàn thành' }}
                    </button>
                </section>
            </div>

        </main>
    </div>
</template>

<script>
import axios from 'axios';
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';
import videoThumb from '@/assets/images/ANH/anhvd.svg';

export default {
    data() {
        return {
            logo: logo,
            avata: avata,
            videoThumb: videoThumb,
            lessonId: this.$route.params.id || 1, // Lấy ID bài học từ route
            loadingLesson: true,
            loadingQuiz: false,
            loadingComplete: false,
            selectedAnswers: {},
            quizResult: {
                score: null,
                message: null,
            },
            lesson: {
                tieu_de: 'Đang tải bài học...',
                tom_tat: '<p>Vui lòng đợi...</p>',
                quiz_questions: [],
                bai_tap: {
                    tieu_de: '...',
                    noi_dung: '...',
                },
                id_khoa_hoc: null
            },
        };
    },
    mounted() {
        this.loadLessonData();
    },
    methods: {
        async loadLessonData() {
            const token = localStorage.getItem("key_khach_hang");
            if (!token) {
                this.$toast.warning('Vui lòng đăng nhập để xem bài học.');
                this.$router.push('/khach-hang/dang-nhap');
                return;
            }

            this.loadingLesson = true;

            try {
                // Gọi API lấy nội dung bài học theo ID
                const res = await axios.get(`http://127.0.0.1:8000/api/hoc-vien/bai-hoc/${this.lessonId}`, {
                    headers: { Authorization: 'Bearer ' + token }
                });

                if (res.data.status === 1) {
                    this.lesson = res.data.data;
                    this.$toast.success('Tải bài học thành công.');
                } else {
                    this.$toast.error(res.data.message || 'Lỗi tải bài học.');
                }
            } catch (error) {
                this.$toast.error('Không thể tải bài học. Vui lòng thử lại.');
                this.$router.push('/hoc-vien/khoa-hoc-dang-ki'); // Chuyển về trang đã đăng ký nếu lỗi
            } finally {
                this.loadingLesson = false;
            }
        },
        async submitQuiz() {
            this.loadingQuiz = true;
            const token = localStorage.getItem("key_khach_hang");

            // Chuyển đổi đối tượng selectedAnswers thành mảng như API mong đợi
            const answers = Object.entries(this.selectedAnswers).map(([question_id, answer]) => ({
                id: question_id,
                answer: answer
            }));

            const payload = {
                id_bai_hoc: this.lessonId,
                answers: answers,
            };

            try {
                const res = await axios.post('http://127.0.0.1:8000/api/hoc-vien/nop-bai-kiem-tra', payload, {
                    headers: { Authorization: 'Bearer ' + token }
                });

                if (res.data.status === 1) {
                    const score = res.data.correct_count;
                    this.quizResult.score = score;
                    this.quizResult.message = score >= (this.lesson.quiz_questions.length / 2)
                        ? 'Chúc mừng! Bạn đã đạt điểm.'
                        : 'Bạn chưa đạt điểm. Hãy xem lại bài học.';
                    this.$toast.success('Nộp bài thành công.');
                } else {
                    this.$toast.error(res.data.message || 'Lỗi khi chấm điểm.');
                }
            } catch (error) {
                this.$toast.error('Lỗi server khi nộp bài.');
            } finally {
                this.loadingQuiz = false;
            }
        },
        async markCompleted() {
            this.loadingComplete = true;
            const token = localStorage.getItem("key_khach_hang");

            try {
                // API đánh dấu hoàn thành bài học
                const res = await axios.post('http://127.0.0.1:8000/api/hoc-vien/hoan-thanh-bai-hoc', {
                    id_bai_hoc: this.lessonId
                }, {
                    headers: { Authorization: 'Bearer ' + token }
                });

                if (res.data.status === 1) {
                    this.$toast.success(res.data.message);
                    // Có thể thêm logic chuyển sang bài học tiếp theo ở đây
                } else {
                    this.$toast.error(res.data.message);
                }
            } catch (error) {
                this.$toast.error('Không thể đánh dấu hoàn thành.');
            } finally {
                this.loadingComplete = false;
            }
        }
    }
}
</script>

<style scoped src="@/assets/css/hocKT.css"></style>