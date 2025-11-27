<template>
    <div class="chatbot-container">
        <div class="chatbot-toggle" @click="toggleChat">
            <img v-if="!isOpen" src="https://cdn-icons-png.flaticon.com/512/2040/2040946.png" alt="Chat" />
            <span v-else class="close-icon">✖</span>
        </div>

        <transition name="slide-up">
            <div v-if="isOpen" class="chat-window">
                <div class="chat-header">
                    <div class="header-info">
                        <span class="bot-avatar">🤖</span>
                        <div>
                            <h4>Trợ lý F3-DevTalk</h4>
                            <span class="status-dot"></span> Đang hoạt động
                        </div>
                    </div>
                </div>

                <div class="chat-body" ref="chatBody">
                    <div v-for="(msg, index) in messages" :key="index" 
                         :class="['message', msg.role === 'user' ? 'user-msg' : 'bot-msg']">
                        <div class="message-content">{{ msg.content }}</div>
                    </div>
                    
                    <div v-if="isLoading" class="message bot-msg">
                        <div class="message-content typing-wrapper">
                            <div class="typing-indicator">
                                <span></span><span></span><span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="chat-footer">
                    <input 
                        v-model="userInput" 
                        @keyup.enter="sendMessage" 
                        type="text" 
                        placeholder="Nhập câu hỏi..." 
                    />
                    <button @click="sendMessage" :disabled="isLoading || !userInput.trim()">
                        ➤
                    </button>
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    name: "ChatBot",
    data() {
        return {
            isOpen: false,
            userInput: '',
            isLoading: false,
            messages: [
                { role: 'bot', content: 'Chào bạn! Mình là AI hỗ trợ. Bạn cần tìm khóa học nào?' }
            ]
        };
    },
    methods: {
        toggleChat() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.scrollToBottom();
            }
        },
        async sendMessage() {
            if (!this.userInput.trim()) return;

            const text = this.userInput;
            this.messages.push({ role: 'user', content: text });
            this.userInput = '';
            this.scrollToBottom();

            this.isLoading = true;
            try {
                // Sửa URL API cho đúng với backend của bạn
                const res = await axios.post('http://127.0.0.1:8000/api/chat-ai', {
                    message: text
                });
                if (res.data.status === 1) {
                    this.messages.push({ role: 'bot', content: res.data.reply });
                }
            } catch (error) {
                this.messages.push({ role: 'bot', content: 'Lỗi kết nối server.' });
            } finally {
                this.isLoading = false;
                this.scrollToBottom();
            }
        },
        scrollToBottom() {
            this.$nextTick(() => {
                if (this.$refs.chatBody) {
                    this.$refs.chatBody.scrollTop = this.$refs.chatBody.scrollHeight;
                }
            });
        }
    }
}
</script>

<style scoped>
/* Reset box-sizing để tính toán kích thước chuẩn */
* { box-sizing: border-box; }

.chatbot-container {
    position: relative;
    z-index: 2147483647;
    font-family: Arial, sans-serif;
}

/* --- NÚT TOGGLE --- */
.chatbot-toggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    background: #007bff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    z-index: 10000;
}
.chatbot-toggle img { width: 30px; height: 30px; filter: invert(1); }
.close-icon { color: white; font-size: 24px; font-weight: bold; }

/* --- CỬA SỔ CHAT --- */
.chat-window {
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 350px;
    height: 500px; /* Chiều cao cố định */
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    border: 1px solid #ccc;
    overflow: hidden; /* Ẩn phần thừa */
    display: block; /* Không dùng flex cho khung lớn nữa để tránh lỗi */
}

/* 1. HEADER: Cố định 60px ở trên cùng */
.chat-header {
    height: 60px;
    background: #007bff;
    color: white;
    display: flex;
    align-items: center;
    padding: 0 15px;
    position: absolute; /* Ghim lên đầu */
    top: 0;
    left: 0;
    width: 100%;
    z-index: 2;
}
.header-info { display: flex; align-items: center; gap: 10px; }
.bot-avatar { font-size: 24px; }
.chat-header h4 { margin: 0; font-size: 15px; }
.status-dot { display: inline-block; width: 8px; height: 8px; background: #2ecc71; border-radius: 50%; margin-right: 5px; }

/* 2. BODY: Nằm giữa, tự cuộn */
.chat-body {
    position: absolute;
    top: 60px;    /* Cách đỉnh bằng chiều cao Header */
    bottom: 70px; /* Cách đáy bằng chiều cao Footer */
    width: 100%;
    overflow-y: auto;
    background: #f4f4f4;
    padding: 15px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

/* 3. FOOTER: Cố định 70px ở dưới cùng */
.chat-footer {
    height: 70px;
    background: white;
    border-top: 1px solid #eee;
    position: absolute; /* Ghim xuống đáy */
    bottom: 0;
    left: 0;
    width: 100%;
    display: flex;
    align-items: center;
    padding: 0 10px;
    z-index: 2;
}

.chat-footer input {
    flex: 1;
    height: 40px;
    border-radius: 20px;
    border: 1px solid #ddd;
    padding: 0 15px;
    outline: none;
    font-size: 14px;
}
.chat-footer button {
    width: 40px;
    height: 40px;
    margin-left: 8px;
    border: none;
    background: #007bff;
    color: white;
    border-radius: 50%;
    cursor: pointer;
    font-size: 18px;
}
.chat-footer button:disabled { background: #ccc; }

/* TIN NHẮN STYLE */
.message { display: flex; width: 100%; }
.message-content {
    max-width: 80%;
    padding: 8px 12px;
    border-radius: 15px;
    font-size: 14px;
    line-height: 1.4;
    word-wrap: break-word;
}
.user-msg { justify-content: flex-end; }
.user-msg .message-content { background: #007bff; color: white; border-bottom-right-radius: 2px; }
.bot-msg { justify-content: flex-start; }
.bot-msg .message-content { background: white; color: #333; border: 1px solid #ddd; border-bottom-left-radius: 2px; }

/* Transition */
.slide-up-enter-active, .slide-up-leave-active { transition: all 0.3s; }
.slide-up-enter, .slide-up-leave-to { opacity: 0; transform: translateY(20px); }
</style>