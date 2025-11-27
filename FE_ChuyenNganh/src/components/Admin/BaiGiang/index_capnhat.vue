<template>
    <div>
        <!-- //// PHẦN HEAD /////// -->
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

        <!-- //// PHẦN MAIN /////// -->
        <main class="page-content">
            <form class="edit-lesson-form" @submit.prevent="updateLesson">

                <!-- Thông tin bài học -->
                <section class="card">
                    <div class="form-field">
                        <input type="text" v-model="lesson.title" class="form-field__input1"
                            placeholder="Nhập tiêu đề bài học" />
                    </div>

                    <label class="video-uploader">
                        <input type="file" @change="handleVideoUpload" class="video-uploader__input" />
                        <span class="video-uploader__text">Upload Video</span>
                    </label>
                </section>

                <!-- Tóm tắt nội dung -->
                <section class="card">
                    <h2 class="card__title">Tóm tắt nội dung</h2>
                    <textarea v-model="lesson.summary" class="form-field__input form-field__textarea" rows="4"
                        placeholder="Nhập nội dung Tóm tắt"></textarea>
                </section>

                <!-- Trắc nghiệm -->
                <section class="card quiz-form-card">
                    <h2 class="card__title">Trắc nghiệm</h2>

                    <fieldset v-for="(q, idx) in lesson.quiz" :key="idx" class="quiz-question-editor">
                        <div class="form-field">
                            <input type="text" v-model="q.question"
                                class="form-field__input form-field__input--question"
                                :placeholder="`Nhập nội dung câu Hỏi ${idx + 1}`" />
                        </div>
                        <p class="quiz-options-label">Nhập các đáp án (chọn 1 đáp án đúng):</p>
                        <div class="quiz-options-editor">
                            <div v-for="(option, oIdx) in q.options" :key="oIdx" class="quiz-option-editor">
                                <input type="radio" :name="`q${idx}-correct`" :value="option.label"
                                    v-model="q.correct" />
                                <label>{{ option.label }}</label>
                                <input type="text" v-model="option.text" class="form-field__input"
                                    :placeholder="`Nhập đáp án ${option.label}`" />
                            </div>
                        </div>
                    </fieldset>
                </section>

                <!-- Bài tập -->
                <section class="card">
                    <div class="form-field">
                        <input type="text" v-model="lesson.assignment.title" class="form-field__input1"
                            placeholder="Nhập nội dung bài tập" />
                    </div>
                    <div class="form-field">
                        <textarea v-model="lesson.assignment.content" class="form-field__input form-field__textarea"
                            rows="6" placeholder="Nhập nội dung bài tập"></textarea>
                    </div>
                    <div class="form-field">
                        <textarea v-model="lesson.assignment.hint"
                            class="form-field__input form-field__textarea form-field__input--code" rows="8"
                            placeholder="Nhập gợi ý code..."></textarea>
                    </div>
                </section>

                <div class="form-actions">
                    <button type="submit" class="button button--primary">Cập Nhật Bài giảng</button>
                    <button type="button" @click="deleteLesson" class="button button--danger">Xóa Bài giảng</button>
                </div>
            </form>
        </main>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';

const lesson = ref({
    title: '',
    video: null,
    summary: '',
    quiz: [
        {
            question: '',
            options: [
                { label: 'A', text: '' },
                { label: 'B', text: '' },
                { label: 'C', text: '' },
                { label: 'D', text: '' }
            ],
            correct: 'A'
        },
        {
            question: '',
            options: [
                { label: 'A', text: '' },
                { label: 'B', text: '' },
                { label: 'C', text: '' },
                { label: 'D', text: '' }
            ],
            correct: 'A'
        },
        {
            question: '',
            options: [
                { label: 'A', text: '' },
                { label: 'B', text: '' },
                { label: 'C', text: '' },
                { label: 'D', text: '' }
            ],
            correct: 'A'
        }
    ],
    assignment: {
        title: '',
        content: '',
        hint: ''
    }
});

function handleVideoUpload(event) {
    lesson.value.video = event.target.files[0];
}

function updateLesson() {
    console.log('Cập nhật bài giảng:', lesson.value);
    alert('Bài giảng đã được cập nhật (demo)');
}

function deleteLesson() {
    if (confirm('Bạn có chắc muốn xóa bài giảng này không?')) {
        lesson.value = {
            title: '',
            video: null,
            summary: '',
            quiz: lesson.value.quiz.map(q => ({
                question: '',
                options: q.options.map(o => ({ ...o, text: '' })),
                correct: 'A'
            })),
            assignment: { title: '', content: '', hint: '' }
        };
        alert('Bài giảng đã bị xóa (demo)');
    }
}
</script>

<style scoped src="@/assets/css/capNhatBaiGiang.css"></style>
