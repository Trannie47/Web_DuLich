document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('form-dang-ky');

    if (registerForm) {
        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const hoTen = this.querySelector('[name="ho_ten"]').value;
            const email = this.querySelector('[name="email"]').value;
            const matKhau = this.querySelector('[name="mat_khau"]').value;
            const xacNhanMatKhau = this.querySelector('[name="xac_nhan_mat_khau"]').value;
            const vaiTro = document.getElementById('final-role').value;

            if (matKhau.length < 6 || matKhau !== xacNhanMatKhau) {
                alert('Mật khẩu phải có ít nhất 6 ký tự và mật khẩu xác nhận phải khớp!');
                return;
            }

            const dataGoiLen = {
                ho_ten: hoTen,
                email: email,
                mat_khau: matKhau,
                vai_tro: vaiTro === 'guest' ? 'khach_hang' : 'chu_nha'
            };

            try {
                const response = await fetch(API_ENDPOINTS.dang_ky, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(dataGoiLen)
                });

                const result = await response.json();

                if (result.success) {
                    alert('Đăng ký thành công! Đang chuyển hướng đến trang đăng nhập...');
                    window.location.href = 'login.html';
                } else {
                    alert('Lỗi: ' + result.message);
                }
            } catch (error) {
                console.error('Lỗi khi gọi API:', error);
                alert('Không thể kết nối đến máy chủ. Vui lòng kiểm tra lại XAMPP/WAMP.');
            }
        });
    }

    const loginForm = document.getElementById('form-dang-nhap');

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('validation.js observed login submit');
        });
    }
});
