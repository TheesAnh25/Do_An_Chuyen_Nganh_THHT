<template>
  <div>
    <div class="head">
      <div class="head-trai">
        <img :src="logo" alt="Logo" class="head-trai-logo" />
        <p class="head-trai-text mt-3">F3-DevTalk</p>
      </div>
      <div class="head-phai">
        <router-link to="/admin/quan-ly-giao-dich" class="head-phai-text">Giao dịch</router-link>
        <router-link to="/admin/thong-ke" class="head-phai-text active-link">Thống Kê</router-link>
        <router-link to="/admin/quan-ly-khach-hang" class="head-phai-text">Tài khoản</router-link>
        <router-link to="/admin/quan-ly-khoa-hoc" class="head-phai-text">Khóa Học</router-link>
        <router-link to="/admin/quan-ly-bai-hoc" class="head-phai-text active-link">Bài Học</router-link> 
        <router-link to="/admin/quan-ly-danh-gia" class="head-phai-text active-link">Đánh Giá</router-link> 
        <img :src="avata" alt="avata" class="head-phai-avata" />
      </div>
    </div>

    <div class="dashboard-body">
      <aside class="dashboard-sidebar">
        <h2 class="sidebar-title">Danh mục thống kê</h2>
        <nav class="sidebar-nav">
          <ul>
            <li>
              <a href="#" 
                 class="sidebar-link" 
                 :class="{ active: selectedCourseId === 'all' }"
                 @click.prevent="chonKhoaHoc('all', 'Tổng quát')">
                 Tổng quát
              </a>
            </li>
            <li v-for="course in courses" :key="course.id">
              <a href="#"
                class="sidebar-link"
                :class="{ active: selectedCourseId === course.id }"
                @click.prevent="chonKhoaHoc(course.id, course.name)">
                {{ course.name }}
              </a>
            </li>
          </ul>
        </nav>
      </aside>

      <main class="dashboard-main">
        <div class="dashboard-grid">
          <article class="stat-card">
            <label class="stat-card__label">Đơn hàng mới</label>
            <div class="stat-card__value">{{ stats.newOrders }}</div>
          </article>

          <article class="stat-card">
            <label class="stat-card__label">Tổng doanh thu</label>
            <div class="stat-card__value stat-card__value--highlight">
              {{ formatCurrency(stats.totalAmount) }}
            </div>
          </article>

          <article class="stat-card">
            <label class="stat-card__label">Học viên tham gia</label>
            <div class="stat-card__value">{{ stats.newUsers }}</div>
          </article>

          <article class="stat-card">
            <label class="stat-card__label" for="month-filter">Lọc theo tháng:</label>
            <select id="month-filter" class="stat-card__select" v-model="selectedMonth">
              <option value="all">Cả năm nay</option>
              <option v-for="m in 12" :key="m" :value="m">Tháng {{ m }}</option>
            </select>
          </article>

          <section class="card chart-card">
            <h3 class="card__title">Biểu đồ doanh thu: {{ currentCourseName }}</h3>
            <div class="chart-container" style="height: 400px; width: 100%;">
               <Bar v-if="loaded" :data="chartData" :options="chartOptions" />
            </div>
          </section>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import axios from 'axios';
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';

// Import Chart.js
import { Bar } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js';
ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale);

// --- STATE ---
const loaded = ref(false);
const selectedMonth = ref('all');     // Tháng đang chọn
const selectedCourseId = ref('all');  // ID khóa học đang chọn (để gửi API)
const currentCourseName = ref('Tổng quát'); // Tên hiển thị

const courses = ref([]); // Danh sách khóa học lấy từ API

// Dữ liệu thống kê (Cards)
const stats = ref({
  newOrders: 0,
  totalAmount: 0,
  newUsers: 0,
});

// Dữ liệu biểu đồ
const chartData = ref({
  labels: [],
  datasets: []
});

// Cấu hình biểu đồ
const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false }, // Ẩn chú thích nếu không cần
  }
};

// --- METHODS ---
const formatCurrency = (value) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
};

const chonKhoaHoc = (id, name) => {
    selectedCourseId.value = id;
    currentCourseName.value = name;
};

const fetchData = async () => {
    loaded.value = false;
    try {
        const token = localStorage.getItem('key_admin') || localStorage.getItem('key_khach_hang');
        
        // Gọi API với tham số tháng và khóa học
        const res = await axios.get('http://127.0.0.1:8000/api/admin/thong-ke', {
            params: {
                month: selectedMonth.value,
                course_id: selectedCourseId.value
            },
            headers: { Authorization: 'Bearer ' + token }
        });

        if (res.data.status === 1) {
            // 1. Cập nhật số liệu Cards
            stats.value = res.data.stats;

            // 2. Cập nhật danh sách khóa học sidebar (chỉ cần làm 1 lần nếu muốn tối ưu, nhưng để đây cho chắc)
            if (courses.value.length === 0) {
                courses.value = res.data.courses;
            }

            // 3. Cập nhật Biểu đồ
            chartData.value = {
                labels: res.data.chart.labels,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    backgroundColor: '#1C3C92', // Màu xanh của bạn
                    data: res.data.chart.data,
                    borderRadius: 4
                }]
            };

            loaded.value = true;
        }
    } catch (error) {
        console.error("Lỗi tải thống kê:", error);
    }
};

// --- LIFECYCLE & WATCHERS ---
onMounted(() => {
    fetchData();
});

// Tự động gọi lại API khi thay đổi Tháng hoặc Khóa học
watch([selectedMonth, selectedCourseId], () => {
    fetchData();
});
</script>

<style scoped src="@/assets/css/thonKe.css"></style>