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
                <img :src="avata" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <main class="page-content">
            <div class="toolbar">
                <h3>Quản Lý Bài Học</h3>
                <button class="button button--primary btn btn-primary" @click="openModal('add')">
                    + Thêm Bài Học Mới
                </button>
            </div>

            <div class="filter-section" style="margin: 20px 0;">
                <label>Lọc theo khóa học: </label>
                <select v-model="selectedCourseFilter" @change="fetchBaiHocs" class="status-selector">
                    <option value="">-- Tất cả khóa học --</option>
                    <option v-for="course in listKhoaHoc" :key="course.id" :value="course.id">
                        {{ course.ten_khoa_hoc }}
                    </option>
                </select>
            </div>

            <section class="card">
                <div class="table-responsive-wrapper">
                    <table class="transaction-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên Bài Học</th>
                                <th>Thuộc Khóa Học</th>
                                <th>Link Video</th>
                                <th>Thứ tự</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="lesson in listBaiHoc" :key="lesson.id">
                                <td>{{ lesson.id }}</td>
                                <td style="font-weight: bold; color: #1C3C92;">{{ lesson.ten_bai_hoc }}</td>
                                <td>
                                    {{ lesson.khoa_hoc ? lesson.khoa_hoc.ten_khoa_hoc : 'N/A' }}
                                </td>
                                <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ lesson.video_url }}
                                </td>
                                <td>{{ lesson.thu_tu }}</td>
                                <td>
                                    <button class="button button--quiz btn btn-success me-2" @click="openQuizModal(lesson)">
                                        Câu hỏi
                                    </button>
                                    
                                    <button class="button button--edit btn btn-primary me-2" @click="openModal('edit', lesson)">
                                        Sửa
                                    </button>
                                    
                                    <button class="button button--delete btn btn-danger" @click="deleteBaiHoc(lesson)">
                                        Xóa
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>

        <div v-if="showModal" class="modal-overlay">
            <div class="modal-content">
                <h2>{{ isEdit ? 'Cập nhật bài học' : 'Thêm bài học mới' }}</h2>

                <div class="form-group">
                    <label>Chọn Khóa Học (*)</label>
                    <select v-model="lessonForm.id_khoa_hoc" class="form-input">
                        <option v-for="course in listKhoaHoc" :key="course.id" :value="course.id">
                            {{ course.ten_khoa_hoc }}
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tên Bài Học (*)</label>
                    <input type="text" v-model="lessonForm.ten_bai_hoc" class="form-input" placeholder="Ví dụ: Bài 1 - HTML cơ bản">
                </div>

                <div class="form-group">
                    <label>Link Video (Embed Youtube) (*)</label>
                    <input type="text" v-model="lessonForm.video_url" class="form-input" placeholder="https://www.youtube.com/embed/...">
                    <small>Lưu ý: Phải dùng link <b>embed</b> để xem được trên web.</small>
                </div>

                <div class="form-group">
                    <label>Thứ tự (*)</label>
                    <input type="number" v-model="lessonForm.thu_tu" class="form-input">
                </div>

                <div class="form-group">
                    <label>Tóm tắt nội dung</label>
                    <textarea v-model="lessonForm.tom_tat" class="form-input" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label>Nội dung chi tiết (HTML)</label>
                    <textarea v-model="lessonForm.noi_dung" class="form-input" rows="5"></textarea>
                </div>

                <div class="modal-actions">
                    <button class="button button--secondary btn btn-danger" @click="showModal = false">Hủy</button>
                    <button class="button button--primary btn btn-primary" @click="saveBaiHoc">Lưu</button>
                </div>
            </div>
        </div>

        <div v-if="showQuizModal" class="modal-overlay">
            <div class="modal-content quiz-modal">
                <div class="modal-header">
                    <h2>Câu hỏi trắc nghiệm: <span style="color: #1C3C92">{{ currentLessonForQuiz.ten_bai_hoc }}</span></h2>
                    <button class="close-btn" @click="showQuizModal = false">×</button>
                </div>

                <div class="quiz-body">
                    <div class="add-quiz-form">
                        <h4>+ Thêm câu hỏi mới</h4>
                        <div class="form-group">
                            <label>Nội dung câu hỏi:</label>
                            <input type="text" v-model="quizForm.cau_hoi" class="form-input" placeholder="Nhập câu hỏi...">
                        </div>

                        <div class="options-grid">
                            <div v-for="(opt, idx) in quizForm.lua_chon" :key="idx" class="option-input">
                                <span>{{ opt.value }}.</span>
                                <input type="text" v-model="opt.label" placeholder="Nhập đáp án...">
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: 10px;">
                            <label>Đáp án đúng:</label>
                            <select v-model="quizForm.dap_an_dung" class="form-input" style="width: 100px;">
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>

                        <button class="button button--primary btn btn-primary" @click="addQuestion">Lưu câu hỏi</button>
                    </div>

                    <hr style="margin: 20px 0; border: 0; border-top: 1px dashed #ccc;">

                    <h4>Danh sách câu hỏi hiện tại ({{ listCauHoi.length }})</h4>
                    <div class="quiz-list-container">
                        <div v-if="listCauHoi.length === 0" class="empty-quiz">Chưa có câu hỏi nào.</div>

                        <div v-for="(q, index) in listCauHoi" :key="q.id" class="quiz-item">
                            <div class="quiz-item-header">
                                <strong>Câu {{ index + 1 }}: {{ q.cau_hoi }}</strong>
                                <button class="btn-delete-sm" @click="deleteQuestion(q.id)">Xóa</button>
                            </div>
                            <div class="quiz-options-preview">
                                <span v-for="opt in parseOptions(q.lua_chon)" :key="opt.value"
                                    :class="{ 'correct-ans': opt.value === q.dap_an_dung }">
                                    {{ opt.value }}. {{ opt.label }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> </template>

<script>
import axios from 'axios';
import logoImg from '@/assets/images/ANH/logo.png';
import avataImg from '@/assets/images/ANH/avata.png';

export default {
    data() {
        return {
            logo: logoImg,
            avata: avataImg,
            listBaiHoc: [],
            listKhoaHoc: [],
            selectedCourseFilter: '',

            // State Modal Bài học
            showModal: false,
            isEdit: false,
            lessonForm: {
                id: null,
                id_khoa_hoc: '',
                ten_bai_hoc: '',
                video_url: '',
                thu_tu: 1,
                tom_tat: '',
                noi_dung: ''
            },

            // State Modal Câu hỏi
            showQuizModal: false,
            currentLessonForQuiz: {},
            listCauHoi: [],
            quizForm: {
                cau_hoi: '',
                dap_an_dung: 'A',
                lua_chon: [
                    { value: 'A', label: '' },
                    { value: 'B', label: '' },
                    { value: 'C', label: '' },
                    { value: 'D', label: '' },
                ]
            }
        };
    },
    mounted() {
        this.fetchKhoaHocs();
        this.fetchBaiHocs();
    },
    methods: {
        // --- PHẦN BÀI HỌC ---
        async fetchKhoaHocs() {
            try {
                const res = await axios.get('http://127.0.0.1:8000/api/admin/loai-khoa-hoc/data');
                this.listKhoaHoc = res.data.data;
            } catch (error) { console.error(error); }
        },

        async fetchBaiHocs() {
            try {
                const token = localStorage.getItem('key_admin') || localStorage.getItem('key_khach_hang');
                const params = this.selectedCourseFilter ? { id_khoa_hoc: this.selectedCourseFilter } : {};
                const res = await axios.get('http://127.0.0.1:8000/api/admin/bai-hoc/data', {
                    headers: { Authorization: 'Bearer ' + token },
                    params: params
                });
                if (res.data.status === 1) this.listBaiHoc = res.data.data;
            } catch (error) { console.error("Lỗi tải bài học:", error); }
        },

        openModal(type, data = null) {
            this.showModal = true;
            if (type === 'edit' && data) {
                this.isEdit = true;
                this.lessonForm = { ...data };
            } else {
                this.isEdit = false;
                this.lessonForm = {
                    id: null,
                    id_khoa_hoc: this.listKhoaHoc.length > 0 ? this.listKhoaHoc[0].id : '',
                    ten_bai_hoc: '',
                    video_url: '',
                    thu_tu: this.listBaiHoc.length + 1,
                    tom_tat: '',
                    noi_dung: ''
                };
            }
        },

        async saveBaiHoc() {
            try {
                const token = localStorage.getItem('key_admin') || localStorage.getItem('key_khach_hang');
                const url = this.isEdit
                    ? 'http://127.0.0.1:8000/api/admin/bai-hoc/update'
                    : 'http://127.0.0.1:8000/api/admin/bai-hoc/create';
                const res = await axios.post(url, this.lessonForm, { headers: { Authorization: 'Bearer ' + token } });
                if (res.data.status === 1) {
                    this.$toast.success(res.data.message);
                    this.showModal = false;
                    this.fetchBaiHocs();
                } else {
                    this.$toast.error(res.data.message);
                }
            } catch (error) { this.$toast.error("Có lỗi xảy ra."); }
        },

        async deleteBaiHoc(lesson) {
            if (!confirm(`Bạn có chắc muốn xóa bài "${lesson.ten_bai_hoc}" không?`)) return;
            try {
                const token = localStorage.getItem('key_admin') || localStorage.getItem('key_khach_hang');
                const res = await axios.post('http://127.0.0.1:8000/api/admin/bai-hoc/delete', { id: lesson.id }, { headers: { Authorization: 'Bearer ' + token } });
                if (res.data.status === 1) {
                    this.$toast.success(res.data.message);
                    this.fetchBaiHocs();
                }
            } catch (error) { this.$toast.error("Lỗi khi xóa."); }
        },

        // --- PHẦN CÂU HỎI ---
        openQuizModal(lesson) {
            this.currentLessonForQuiz = lesson;
            this.showQuizModal = true;
            this.fetchQuestions(lesson.id);
            // Reset form
            this.quizForm = {
                cau_hoi: '',
                dap_an_dung: 'A',
                lua_chon: [
                    { value: 'A', label: '' }, { value: 'B', label: '' },
                    { value: 'C', label: '' }, { value: 'D', label: '' },
                ]
            };
        },

        async fetchQuestions(lessonId) {
            try {
                const token = localStorage.getItem('key_admin');
                const res = await axios.get('http://127.0.0.1:8000/api/admin/cau-hoi/data', {
                    headers: { Authorization: 'Bearer ' + token },
                    params: { id_bai_hoc: lessonId }
                });
                if (res.data.status === 1) this.listCauHoi = res.data.data;
            } catch (error) { console.error(error); }
        },

        async addQuestion() {
            if (!this.quizForm.cau_hoi || this.quizForm.lua_chon.some(o => !o.label)) {
                this.$toast.warning("Vui lòng nhập đầy đủ câu hỏi và 4 đáp án.");
                return;
            }
            try {
                const token = localStorage.getItem('key_admin');
                const payload = {
                    id_bai_hoc: this.currentLessonForQuiz.id,
                    cau_hoi: this.quizForm.cau_hoi,
                    lua_chon: this.quizForm.lua_chon,
                    dap_an_dung: this.quizForm.dap_an_dung
                };
                const res = await axios.post('http://127.0.0.1:8000/api/admin/cau-hoi/create', payload, {
                    headers: { Authorization: 'Bearer ' + token }
                });
                if (res.data.status === 1) {
                    this.$toast.success("Thêm thành công!");
                    this.fetchQuestions(this.currentLessonForQuiz.id);
                    this.quizForm.cau_hoi = '';
                    this.quizForm.lua_chon.forEach(o => o.label = '');
                    this.quizForm.dap_an_dung = 'A';
                }
            } catch (error) { this.$toast.error("Lỗi khi thêm."); }
        },

        async deleteQuestion(id) {
            if (!confirm("Xóa câu hỏi này?")) return;
            try {
                const token = localStorage.getItem('key_admin');
                const res = await axios.post('http://127.0.0.1:8000/api/admin/cau-hoi/delete', { id: id }, { headers: { Authorization: 'Bearer ' + token } });
                if (res.data.status === 1) {
                    this.fetchQuestions(this.currentLessonForQuiz.id);
                    this.$toast.success("Đã xóa.");
                }
            } catch (e) { this.$toast.error("Lỗi xóa."); }
        },

        parseOptions(luaChonJson) {
            try {
                return (typeof luaChonJson === 'string') ? JSON.parse(luaChonJson) : luaChonJson;
            } catch (e) { return []; }
        }
    }
}
</script>

<style scoped src="@/assets/css/quanLyGiaoDich.css"></style>
<style scoped>
.modal-overlay {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.5); display: flex; justify-content: center; align-items: center; z-index: 9999;
}
.modal-content {
    background: white; padding: 30px; border-radius: 10px; width: 500px; max-width: 90%; max-height: 90vh; overflow-y: auto;
}
.quiz-modal { width: 700px; max-width: 95%; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
.form-input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
.modal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
.close-btn { background: none; border: none; font-size: 24px; cursor: pointer; color: #aaa; }
.add-quiz-form { background: #f8f9fa; padding: 15px; border-radius: 8px; }
.options-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px; }
.option-input { display: flex; align-items: center; gap: 5px; }
.option-input input { flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
.quiz-list-container { max-height: 300px; overflow-y: auto; }
.quiz-item { border: 1px solid #eee; padding: 10px; margin-bottom: 10px; border-radius: 5px; }
.quiz-item-header { display: flex; justify-content: space-between; margin-bottom: 5px; }
.btn-delete-sm { background: #dc3545; color: white; border: none; padding: 2px 8px; border-radius: 3px; cursor: pointer; font-size: 12px; }
.quiz-options-preview span { margin-right: 15px; font-size: 13px; color: #666; }
.correct-ans { color: #28a745 !important; font-weight: bold; text-decoration: underline; }
</style>