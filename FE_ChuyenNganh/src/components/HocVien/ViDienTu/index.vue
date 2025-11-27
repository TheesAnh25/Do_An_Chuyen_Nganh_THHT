<template>
    <div>
        <!-- Component Header -->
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
                <!-- Thêm liên kết đến Ví Điện Tử -->
                <router-link to="/hoc-vien/vi-dien-tu" class="head-phai-text active-link">Ví Điện Tử</router-link>
                <img :src="avata" alt="avata" class="head-phai-avata" />
            </div>
        </div>

        <!-- MAIN CONTENT: Wallet Interface -->
        <div class="wallet-container">
            <div class="wallet-card">
                <h1 class="wallet-title">Ví Điện Tử Học Viên</h1>
                <div class="balance-display">
                    <p class="balance-label">Số Dư Hiện Tại:</p>
                    <p :class="['balance-amount', { 'loading': loadingBalance }]">
                        <span v-if="loadingBalance">Đang tải...</span>
                        <span v-else>{{ formattedBalance }}</span>
                    </p>
                </div>
                
                <hr class="divider">

                <div class="deposit-section">
                    <h2 class="deposit-title">Nạp Tiền Vào Ví (Giả lập)</h2>
                    
                    <div class="deposit-form">
                        <div class="input-group">
                            <label for="amount" class="input-label">Số tiền nạp (VNĐ):</label>
                            <input 
                                type="number" 
                                id="amount" 
                                v-model.number="depositAmount" 
                                placeholder="Tối thiểu 10,000"
                                class="deposit-input"
                                :disabled="loadingDeposit"
                                min="10000"
                            />
                        </div>

                        <button 
                            @click="handleDeposit" 
                            :disabled="loadingDeposit || depositAmount < 10000" 
                            class="deposit-button"
                        >
                            {{ loadingDeposit ? 'Đang xử lý...' : 'Nạp Tiền Ngay' }}
                        </button>
                    </div>

                    <p v-if="depositError" class="error-message">{{ depositError }}</p>

                    <div class="note">
                        <p><strong>Lưu ý:</strong> Đây là chức năng giả lập, không thực hiện giao dịch ngân hàng thực tế. Tiền sẽ được cộng trực tiếp vào ví để mua khóa học.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
// Import các ảnh
import logo from '@/assets/images/ANH/logo.png';
import avata from '@/assets/images/ANH/avata.png';

export default {
    data() {
        return {
            logo: logo,
            avata: avata,
            balance: 0,
            formattedBalance: '0 VNĐ',
            depositAmount: 10000, 
            loadingBalance: false,
            loadingDeposit: false,
            depositError: null,
        };
    },
    methods: {
        async fetchBalance() {
            this.loadingBalance = true;
            const token = localStorage.getItem("key_khach_hang");
            if (!token) {
                this.$toast.warning('Vui lòng đăng nhập để xem số dư ví.');
                this.$router.push('/khach-hang/dang-nhap');
                return;
            }

            try {
                const res = await axios.get("http://127.0.0.1:8000/api/hoc-vien/wallet/balance", {
                    headers: { Authorization: 'Bearer ' + token }
                });

                if (res.data) {
                    this.balance = res.data.balance;
                    this.formattedBalance = res.data.formatted_balance;
                }
            } catch (error) {
                console.error("Lỗi khi tải số dư ví:", error);
                this.$toast.error('Không thể tải số dư ví. Vui lòng thử lại.');
                this.formattedBalance = 'Lỗi tải dữ liệu';
            } finally {
                this.loadingBalance = false;
            }
        },

        async handleDeposit() {
            this.depositError = null;

            if (this.depositAmount < 10000) {
                this.depositError = 'Số tiền nạp tối thiểu là 10,000 VNĐ.';
                return;
            }

            this.loadingDeposit = true;
            const token = localStorage.getItem("key_khach_hang");

            try {
                const res = await axios.post("http://127.0.0.1:8000/api/hoc-vien/wallet/deposit", 
                    { amount: this.depositAmount }, 
                    {
                        headers: { Authorization: 'Bearer ' + token }
                    }
                );

                if (res.data.message) {
                    this.$toast.success(res.data.message);
                    this.balance = res.data.new_balance;
                    this.formattedBalance = res.data.formatted_balance;
                    this.depositAmount = 10000; // Reset input
                } else {
                    this.$toast.error('Nạp tiền thất bại. Vui lòng kiểm tra lại.');
                }
            } catch (error) {
                console.error("Lỗi khi nạp tiền:", error);
                if (error.response && error.response.data && error.response.data.errors) {
                     // Lấy lỗi từ validation của Laravel
                    const firstError = Object.values(error.response.data.errors)[0][0];
                    this.depositError = firstError;
                } else {
                    this.$toast.error('Nạp tiền thất bại. Lỗi hệ thống.');
                    this.depositError = 'Lỗi hệ thống khi thực hiện nạp tiền.';
                }
            } finally {
                this.loadingDeposit = false;
            }
        }
    },
    mounted() {
        this.fetchBalance();
    }
}
</script>

<style scoped>
/* Custom CSS cho trang Ví Điện Tử */
.head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background-color: #ffffff;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.head-trai {
    display: flex;
    align-items: center;
}

.head-trai-logo {
    width: 40px;
    height: 40px;
    margin-right: 10px;
}

.head-trai-text {
    font-size: 24px;
    font-weight: bold;
    color: #333;
}

.head-phai {
    display: flex;
    align-items: center;
}

.head-phai-text {
    margin-left: 20px;
    text-decoration: none;
    color: #555;
    font-size: 16px;
    font-weight: 500;
    transition: color 0.3s;
}

.head-phai-text:hover, .active-link {
    color: #007bff; /* Màu xanh chủ đạo */
    font-weight: 600;
}

.head-phai-avata {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-left: 20px;
    object-fit: cover;
    border: 2px solid #007bff;
}

/* Wallet Styles */
.wallet-container {
    display: flex;
    justify-content: center;
    padding: 50px 20px;
    background-color: #f4f7f9;
    min-height: 90vh;
}

.wallet-card {
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    width: 100%;
    max-width: 500px;
}

.wallet-title {
    font-size: 28px;
    color: #007bff;
    text-align: center;
    margin-bottom: 30px;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.balance-display {
    text-align: center;
    margin-bottom: 30px;
    padding: 15px;
    background-color: #e9f5ff;
    border-radius: 8px;
}

.balance-label {
    font-size: 18px;
    color: #333;
    margin-bottom: 5px;
}

.balance-amount {
    font-size: 36px;
    font-weight: bold;
    color: #28a745; /* Màu xanh lá cây cho số dư */
}

.balance-amount.loading {
    color: #6c757d;
    font-size: 24px;
}

.divider {
    border: 0;
    height: 1px;
    background-color: #ddd;
    margin: 30px 0;
}

.deposit-section {
    padding-top: 20px;
}

.deposit-title {
    font-size: 22px;
    color: #333;
    margin-bottom: 20px;
    text-align: center;
}

.deposit-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.input-group {
    display: flex;
    flex-direction: column;
}

.input-label {
    font-size: 16px;
    color: #555;
    margin-bottom: 8px;
    font-weight: 500;
}

.deposit-input {
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s, box-shadow 0.3s;
    width: 100%;
    box-sizing: border-box;
}

.deposit-input:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
    outline: none;
}

.deposit-button {
    padding: 12px;
    background-color: #ffc107; /* Màu vàng nổi bật cho nút nạp */
    color: #333;
    font-size: 18px;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s, opacity 0.3s;
}

.deposit-button:hover:not(:disabled) {
    background-color: #e0a800;
}

.deposit-button:disabled {
    background-color: #ccc;
    cursor: not-allowed;
    opacity: 0.7;
}

.error-message {
    color: #dc3545;
    margin-top: 15px;
    text-align: center;
    font-size: 14px;
}

.note {
    margin-top: 25px;
    padding: 15px;
    background-color: #fff3cd;
    border: 1px solid #ffeeba;
    border-radius: 6px;
    color: #856404;
    font-size: 14px;
}
</style>