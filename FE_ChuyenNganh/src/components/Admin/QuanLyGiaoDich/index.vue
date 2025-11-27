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

    <main class="page-content">
      <div class="toolbar">
        <div class="filter-group">
          <label for="transaction-status-filter">Trạng Thái giao dịch</label>
          <select id="transaction-status-filter" class="status-selector" v-model="selectedStatus">
            <option value="all">Tất cả</option>
            <option value="1">Đã Thanh Toán</option>
            <option value="2">Yêu cầu Hoàn tiền</option>
            <option value="0">Chờ xử lý</option>
          </select>
        </div>

        <div class="search-bar">
          <img :src="searchIcon" alt="Tìm kiếm" />
          <input
            type="text"
            id="search-input"
            placeholder="Tìm theo Mã GD, Tên user, Mã KH..."
            v-model="searchQuery"
          />
        </div>
      </div>

      <section class="card transaction-table-card">
        <h2 class="card__title">Quản lý giao dịch</h2>
        <div class="table-responsive-wrapper">
          <table class="transaction-table">
            <thead>
              <tr>
                <th>Ngày giao dịch</th>
                <th>Mã khóa học</th>
                <th>Tài khoản</th>
                <th>Trạng thái</th>
                <th>Tổng tiền</th>
                <th>Mã giao dịch</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="transaction in filteredTransactions" :key="transaction.id">
                <td>{{ transaction.date }}</td>
                <td>
                    <span :title="transaction.courseName">{{ transaction.courseCode }}</span>
                </td>
                <td>
                    <div style="display:flex; flex-direction:column;">
                        <span>{{ transaction.account }}</span>
                        <small style="color:#888; font-size:11px;">{{ transaction.email }}</small>
                    </div>
                </td>
                <td>
                  <span class="status-badge" :class="getStatusClass(transaction.status)">
                    {{ getStatusText(transaction.status) }}
                  </span>
                </td>
                <td style="font-weight:bold; color:#e53e3e;">
                    {{ formatCurrency(transaction.amount) }}
                </td>
                <td>{{ transaction.transactionCode }}</td>
              </tr>
              
              <tr v-if="filteredTransactions.length === 0">
                  <td colspan="6" style="text-align:center; padding: 20px;">
                      Không tìm thấy giao dịch nào phù hợp.
                  </td>
              </tr>
            </tbody>
          </table>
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
            // Hình ảnh
            logo: logoImg,
            avata: avataImg,
            searchIcon: searchIconImg,

            // Dữ liệu
            selectedStatus: 'all',
            searchQuery: '',
            transactions: [], // Mảng chứa dữ liệu từ API
        }
    },
    mounted() {
        this.fetchTransactions();
    },
    computed: {
        filteredTransactions() {
            return this.transactions.filter((t) => {
                // 1. Lọc theo Select Option (Status)
                // Lưu ý: status từ API trả về là số (1, 2...), selectedStatus là string hoặc số
                const statusMatch = this.selectedStatus === 'all' || t.status == this.selectedStatus;

                // 2. Lọc theo Search Input
                const searchLower = this.searchQuery.toLowerCase();
                const searchMatch = 
                    (t.transactionCode && t.transactionCode.toLowerCase().includes(searchLower)) ||
                    (t.account && t.account.toLowerCase().includes(searchLower)) ||
                    (t.courseCode && t.courseCode.toLowerCase().includes(searchLower));

                return statusMatch && searchMatch;
            });
        }
    },
    methods: {
        // Gọi API lấy danh sách
        async fetchTransactions() {
            try {
                const token = localStorage.getItem('key_admin') || localStorage.getItem('key_khach_hang');
                const res = await axios.get('http://127.0.0.1:8000/api/admin/giao-dich', {
                    headers: { Authorization: 'Bearer ' + token }
                });

                if (res.data.status === 1) {
                    this.transactions = res.data.data;
                }
            } catch (error) {
                console.error("Lỗi tải giao dịch:", error);
                if(this.$toast) this.$toast.error("Không thể tải danh sách giao dịch.");
            }
        },

        // Format tiền tệ
        formatCurrency(value) {
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
        },

        // Xử lý hiển thị Text trạng thái
        getStatusText(status) {
            if (status == 1) return 'Đã Thanh Toán';
            if (status == 2) return 'Hoàn tiền';
            return 'Chờ xử lý';
        },

        // Xử lý Class CSS trạng thái (để tô màu)
        getStatusClass(status) {
            if (status == 1) return 'status--paid';   // Class màu xanh
            if (status == 2) return 'status--refund'; // Class màu đỏ/cam
            return 'status--pending';                 // Class màu xám (nếu có)
        }
    }
}
</script>

<style scoped src="@/assets/css/quanLyGiaoDich.css"></style>