const API_BASE_URL = 'http://localhost/Project_NMWebUD/backend/api/';

const API_ENDPOINTS = {
    dang_nhap: API_BASE_URL + 'auth/dang_nhap.php',
    dang_ky: API_BASE_URL + 'auth/dang_ky.php',
    kiem_tra_session: API_BASE_URL + 'auth/kiem_tra_session.php',
    thong_tin_nguoi_dung: API_BASE_URL + 'auth/thong_tin.php',
    dang_xuat: API_BASE_URL + 'auth/dang_xuat.php',
    lay_dat_phong: API_BASE_URL + 'dat_phong/lay_danh_sach.php',
    chi_tiet_dat_phong: API_BASE_URL + 'dat_phong/lay_chi_tiet.php',
    thong_ke_dat_phong: API_BASE_URL + 'dat_phong/lay_thong_ke.php',
    goi_y_cho_o: API_BASE_URL + 'cho_o/goi_y.php',
    cho_o_noi_bat: API_BASE_URL + 'cho_o/lay_noi_bat.php',
    chi_tiet_cho_o: API_BASE_URL + 'cho_o/lay_chi_tiet.php',
    tim_kiem_cho_o: API_BASE_URL + 'cho_o/tim_kiem.php',
    owner_dashboard_thong_ke: API_BASE_URL + 'owner/dashboard/thong_ke.php',
    owner_phong_danh_sach: API_BASE_URL + 'owner/quan_ly_phong/danh_sach.php',
    owner_phong_chi_tiet: API_BASE_URL + 'owner/quan_ly_phong/chi_tiet.php',
    owner_phong_them: API_BASE_URL + 'owner/quan_ly_phong/them.php',
    owner_phong_cap_nhat: API_BASE_URL + 'owner/quan_ly_phong/cap_nhat.php',
    owner_phong_xoa: API_BASE_URL + 'owner/quan_ly_phong/xoa.php',
    owner_dat_phong_danh_sach: API_BASE_URL + 'owner/quan_ly_dat_phong/danh_sach.php',
    owner_dat_phong_cap_nhat_trang_thai: API_BASE_URL + 'owner/quan_ly_dat_phong/cap_nhat_trang_thai.php'
};
