import { createRouter, createWebHistory } from "vue-router"; // cài vue-router: npm install vue-router@next --save

const routes = [
   {
        path: '/',
        component: () => import('../components/HocVien/TrangChu/index.vue')
    },
    {
        path: '/hoc-vien/trang-chu',
        component: () => import('../components/HocVien/TrangChu/index.vue'),
        meta: {role: 0 }
    },
    {
        path: '/khach-hang/dang-ky',
        component: () => import('../components/KhachHang/DangKi/index.vue')
    },
    {
        path: '/khach-hang/dang-nhap',
        component: () => import('../components/KhachHang/DangNhap/index.vue')
    },
    {
        path: '/hoc-vien/khoa-hoc',
        component: () => import('../components/HocVien/DanhSachKhoaHoc/index.vue'),
        
        
    },
     {
        path: '/hoc-vien/khoa-hoc-dang-ki',
        component: () => import('../components/HocVien/KhoaHocDangKi/index.vue')
    },
    {
        path: '/hoc-vien/kiem-tra/:id',
        component: () => import('../components/HocVien/KhoaHocDangKi/hocvakiemtra.vue')
    },
    {
        path: '/hoc-vien/thong-tin-tai-khoan',
        component: () => import('../components/HocVien/ThongTinTaiKhoan/index.vue')
    },
       {
        path: '/hoc-vien/chi-tiet-khoa-hoc/:id',
        component: () => import('../components/HocVien/ChiTietKhoaHoc/index.vue')
    },
    {
        path: '/hoc-vien/xac-nhan-thanh-toan',
        component: () => import('../components/HocVien/ThanhToan/index.vue')
    },
    {
        path: '/hoc-vien/thanh-toan',
        component: () => import('../components/HocVien/ThanhToan/indexxacnhanthanhtoan.vue')
    },
    {
        path: '/hoc-vien/thanh-toan-thanh-cong',
        component: () => import('../components/HocVien/ThanhToan/thanhtoanthanhcong.vue')
    },
     {
        path: '/hoc-vien/vi-dien-tu',
        component: () => import('../components/HocVien/ViDienTu/index.vue')
    },
    
    // Admin Routes
    {
      path: '/admin/quan-ly-khoa-hoc',
      component: () => import('../components/Admin/QuanLyKhoaHoc/index.vue'),
      meta: { layout: "admin" },
    },
    {
      path: '/admin/quan-ly-khoa-hoc/them',
      component: () => import('../components/Admin/QuanLyKhoaHoc/themkhoahoc.vue'),
      meta: { layout: "admin" },
    },
    {
      path: '/admin/quan-ly-khoa-hoc/cap-nhat/:id',
      component: () => import('../components/Admin/QuanLyKhoaHoc/capnhatkhoahoc.vue'),
      meta: { layout: "admin" },
    },
    {
      path: '/admin/quan-ly-giao-dich',
      component: () => import('../components/Admin/QuanLyGiaoDich/index.vue'),
      meta: { layout: "admin" },
    },
    {
      path: '/admin/quan-ly-khach-hang',
      component: () => import('../components/Admin/QuanLyKhachHang/index.vue'),
      meta: { layout: "admin", role : 1},
    },
    {
      path: '/admin/thong-ke',
      component: () => import('../components/Admin/ThongKe/index.vue'),
      meta: { layout: "admin" },
    },
    {
      path: '/admin/bai-giang/them',
      component: () => import('../components/Admin/BaiGiang/index_them.vue'),
      meta: { layout: "admin" },
    },
     {
      path: '/admin/bai-giang/cap-nhat',
      component: () => import('../components/Admin/BaiGiang/index_capnhat.vue'),
      meta: { layout: "admin" },
    },
    {
      path: '/admin/quan-ly-bai-hoc',
      component: () => import('../components/Admin/QuanLyBaiHoc/index.vue'),
      meta: { layout: "admin" },
    },
     {
      path: '/admin/quan-ly-danh-gia',
      component: () => import('../components/Admin/DanhGia/index.vue'),
      meta: { layout: "admin" },
    },
    

    
    
    
]

const router = createRouter({
  history: createWebHistory(),
  routes: routes,
});

router.beforeEach((to, from, next) => {
    const loggedIn = localStorage.getItem('key_khach_hang');
    const userRole = localStorage.getItem('role'); // Lấy role từ localStorage (lưu dạng chuỗi)

    // 1. Nếu trang yêu cầu đăng nhập mà chưa có token
    if (to.meta.requiresAuth && !loggedIn) {
        return next('/dang-nhap'); // Đá về trang login
    }

    // 2. Nếu trang yêu cầu Admin (role 1) mà user hiện tại không phải 1
    if (to.matched.some(record => record.meta.role === 1)) {
        if (parseInt(userRole) !== 1) {
            alert("Bạn không có quyền truy cập trang quản trị!");
            return next('/hoc-vien/trang-chu'); // Đá về trang học viên
        }
    }

    next();
});

export default router