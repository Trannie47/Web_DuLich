const auth = {
    storageKey: 'user_info',
    userInfo: null,
    initialized: false,
    initPromise: null,

    normalizeRole(role = '') {
        const roleMap = {
            guest: 'khach_hang',
            owner: 'chu_nha',
            admin: 'quan_tri',
            khach_hang: 'khach_hang',
            chu_nha: 'chu_nha',
            quan_tri: 'quan_tri'
        };

        return roleMap[String(role).trim()] || '';
    },

    loadStoredUser() {
        try {
            const storedValue = localStorage.getItem(this.storageKey) || sessionStorage.getItem(this.storageKey);
            if (!storedValue) {
                return null;
            }

            const parsedUser = JSON.parse(storedValue);
            return parsedUser && parsedUser.id ? parsedUser : null;
        } catch (error) {
            return null;
        }
    },

    storeUser(user) {
        if (!user || !user.id) {
            this.clearStoredUser();
            return;
        }

        const serializedUser = JSON.stringify(user);
        localStorage.setItem(this.storageKey, serializedUser);
        sessionStorage.setItem(this.storageKey, serializedUser);
    },

    clearStoredUser() {
        localStorage.removeItem(this.storageKey);
        sessionStorage.removeItem(this.storageKey);
    },

    async init(forceRefresh = false) {
        if (forceRefresh) {
            this.initPromise = null;
        }

        if (this.initPromise) {
            return this.initPromise;
        }

        this.initPromise = this.fetchSessionUser()
            .finally(() => {
                this.initialized = true;
            });

        return this.initPromise;
    },

    async fetchSessionUser() {
        const storedUser = this.loadStoredUser();
        if (storedUser) {
            this.userInfo = storedUser;
        }

        try {
            const response = await fetch(API_ENDPOINTS.kiem_tra_session, {
                method: 'GET',
                credentials: 'include'
            });
            const result = await response.json();

            if (response.ok && result.logged_in && result.user) {
                this.userInfo = {
                    ...result.user,
                    vai_tro: this.normalizeRole(result.user.vai_tro)
                };
                this.storeUser(this.userInfo);
                return this.userInfo;
            }
        } catch (error) {
        }

        if (storedUser) {
            return storedUser;
        }

        this.userInfo = null;
        this.clearStoredUser();
        return null;
    },

    isLoggedIn() {
        return Boolean(this.userInfo && this.userInfo.id);
    },

    getUserInfo() {
        return this.userInfo;
    },

    getDashboardUrlByRole(role) {
        const normalizedRole = this.normalizeRole(role);

        if (normalizedRole === 'chu_nha') {
           return '/Project_NMWebUD/frontend/pages/owner/dashboard.html';
        }

        if (normalizedRole === 'quan_tri') {
           return '/Project_NMWebUD/frontend/pages/admin/dashboard.html';}

        return '/Project_NMWebUD/frontend/pages/guest/dashboard.html';
    },

    getRedirectTarget(role = '') {
        const params = new URLSearchParams(window.location.search);
        return params.get('redirect') || this.getDashboardUrlByRole(role);
    },

    getLoginUrl(redirectUrl) {
        const target = redirectUrl || window.location.href;
      
        return `Project_NMWebUD/frontend/pages/admin/dashboard.html?redirect=${encodeURIComponent(target)}`;
    },

    redirectToRoleDashboard(role, replace = false) {
        const targetUrl = this.getDashboardUrlByRole(role);

        if (replace) {
            window.location.replace(targetUrl);
            return;
        }

        window.location.href = targetUrl;
    },

    async login(formElement) {
        console.log('Login function called');

        const loginForm = formElement || document.getElementById('form-dang-nhap');
        if (!loginForm) {
            console.error('login form not found');
            alert('Khong tim thay form dang nhap');
            return false;
        }

        const submitButton = loginForm.querySelector('button[type="submit"]');
        const emailInput = document.getElementById('email') || loginForm.querySelector('[name="email"]');
        const passwordInput = document.getElementById('password') || loginForm.querySelector('[name="mat_khau"]');
        const formData = new FormData(loginForm);
        const payload = {
            email: String(emailInput?.value || formData.get('email') || '').trim(),
            password: String(passwordInput?.value || formData.get('mat_khau') || ''),
            role: this.normalizeRole(String(formData.get('role') || ''))
        };

        if (submitButton && submitButton.disabled) {
            console.log('login request ignored because submission is already in progress');
            return false;
        }

        console.log('login payload', {
            email: payload.email,
            role: payload.role
        });

        if (!payload.email || !payload.password) {
            this.showMessage('Vui long nhap email va mat khau.', false);
            return false;
        }

        this.hideMessage();

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.dataset.originalText = submitButton.textContent;
            submitButton.textContent = 'Dang dang nhap...';
        }

        try {
            console.log('sending login request', API_ENDPOINTS.dang_nhap);
            const response = await fetch(API_ENDPOINTS.dang_nhap, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'include',
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            console.log('login response', result);
            if (!response.ok || !result.success || !result.user) {
                throw new Error(result.message || 'Dang nhap that bai.');
            }

            this.userInfo = {
                ...result.user,
                vai_tro: this.normalizeRole(result.user.vai_tro)
            };
            this.storeUser(this.userInfo);
            this.showMessage(result.message || 'Dang nhap thanh cong.', true);
            this.redirectToRoleDashboard(this.userInfo.vai_tro);
        } catch (error) {
            console.error('login error', error);
            this.showMessage(error.message || 'Khong the dang nhap. Vui long thu lai.', false);
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = submitButton.dataset.originalText || 'Đăng nhập';
            }
        }

        return false;
    },

    async logout() {
        try {
            await fetch(API_ENDPOINTS.dang_xuat, {
                method: 'POST',
                credentials: 'include'
            });
        } catch (error) {
        }

        this.userInfo = null;
        this.initPromise = null;
        this.clearStoredUser();
        window.location.href = '/Project_NMWebUD/frontend/pages/guest/login.html';
    },

    renderHeaderContent(container, html, displayClass = '') {
        if (!container) {
            return;
        }

        container.innerHTML = '';
        if (displayClass && !container.classList.contains(displayClass)) {
            container.classList.add(displayClass);
        }
        container.innerHTML = html;
    },

    async renderHeader() {
        await this.init(true);

        const user = this.getUserInfo();
        const dashboardUrl = this.getDashboardUrlByRole(user?.vai_tro || '');
        const desktopContainer = document.getElementById('auth-section-desktop');
        const mobileContainer = document.getElementById('auth-section-mobile');
        const dashboardContainer = document.getElementById('auth-section-dashboard');

        const guestDesktopHtml = `
            <a href="../guest/login.html" class="nav-link text-sm font-medium text-gray-600 hover:text-[#0d9488]">Đăng nhập</a>
            <a href="../guest/register.html" class="nav-link bg-[#0d9488] text-white px-5 py-2.5 rounded-full text-sm font-medium hover:bg-teal-700 transition shadow-md shadow-teal-100">Đăng ký</a>
        `;
        const userDesktopHtml = `
            <a href="${dashboardUrl}" class="text-sm font-semibold text-gray-700 hover:text-[#0d9488] transition">
                Xin chao, ${user?.ho_ten || 'Khach hang'}
            </a>
            <button type="button" data-auth-logout class="btn btn-primary bg-[#0d9488] text-white px-5 py-2.5 rounded-full text-sm font-medium hover:bg-teal-700 transition shadow-md shadow-teal-100">
                Dang xuat
            </button>
        `;
        const guestMobileHtml = `
            <a href="../guest/login.html" class="nav-link text-gray-600">Đăng nhập</a>
            <a href="../guest/register.html" class="nav-link bg-[#0d9488] text-white px-4 py-2 rounded-full text-center">Đăng ký</a>
        `;
        const userMobileHtml = `
            <a href="${dashboardUrl}" class="nav-link text-gray-700 font-semibold">
                Xin chao, ${user?.ho_ten || 'Khach hang'}
            </a>
            <p class="text-xs text-gray-500">${user?.email || ''}</p>
            <button type="button" data-auth-logout class="btn btn-primary bg-[#0d9488] text-white px-4 py-2 rounded-full text-center">
                Dang xuat
            </button>
        `;
        const guestDashboardHtml = `
            <a href="login.html" class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">Đăng nhập</a>
            <a href="register.html" class="bg-white border border-teal-200 text-teal-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-teal-50 transition">Đăng ký</a>
        `;
        const userDashboardHtml = `
            <div class="text-right hidden sm:block">
                <div class="text-sm font-semibold text-gray-900">Xin chao, ${user?.ho_ten || 'Khach hang'}</div>
                <div class="text-xs text-gray-500">${user?.email || ''}</div>
            </div>
            <button type="button" data-auth-logout class="flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-red-500 transition px-3 py-2 rounded-lg hover:bg-red-50">
                <i class="fas fa-sign-out-alt"></i>
                <span>Dang xuat</span>
            </button>
        `;

        if (desktopContainer) {
            this.renderHeaderContent(desktopContainer, user ? userDesktopHtml : guestDesktopHtml, 'flex');
        }

        if (mobileContainer) {
            this.renderHeaderContent(mobileContainer, user ? userMobileHtml : guestMobileHtml, 'flex');
        }

        if (dashboardContainer) {
            this.renderHeaderContent(dashboardContainer, user ? userDashboardHtml : guestDashboardHtml, 'flex');
        }
    },

    async updateNavBar() {
        await this.renderHeader();
    },

    ensureLogin(redirectUrl) {
        if (this.isLoggedIn()) {
            return true;
        }

        alert('Vui long dang nhap de dat phong');
        window.location.href = this.getLoginUrl(redirectUrl);
        return false;
    },

    async handleBookingAction(choOId) {
        await this.init(true);

        const targetUrl = `/Project_NMWebUD/frontend/pages/guest/booking.html?cho_o_id=${encodeURIComponent(choOId)}`;
        if (!this.ensureLogin(targetUrl)) {
            return;
        }

        window.location.href = targetUrl;
    },

    async protectGuestPage() {
        await this.init(true);
        if (!this.isLoggedIn()) {
            alert('Vui long dang nhap de truy cap trang nay.');
            window.location.href = this.getLoginUrl(window.location.href);
            return false;
        }

        if (this.normalizeRole(this.userInfo?.vai_tro) !== 'khach_hang') {
            this.redirectToRoleDashboard(this.userInfo?.vai_tro, true);
            return false;
        }

        return true;
    },

    async guardDashboardAccess(expectedRole) {
        await this.init(true);

        if (!this.isLoggedIn()) {
            window.location.replace(this.getLoginUrl(window.location.href));
            return null;
        }

        const normalizedExpectedRole = this.normalizeRole(expectedRole);
        const actualRole = this.normalizeRole(this.userInfo?.vai_tro);

        if (!normalizedExpectedRole || actualRole === normalizedExpectedRole) {
            return this.userInfo;
        }

        this.redirectToRoleDashboard(actualRole, true);
        return null;
    },

    bindBookingButtons(root = document) {
        root.addEventListener('click', (event) => {
            const button = event.target.closest('[data-booking-action="book"]');
            if (!button) {
                return;
            }

            event.preventDefault();
            const choOId = button.dataset.choId || button.dataset.choOId;
            if (!choOId) {
                alert('Khong tim thay thong tin cho o.');
                return;
            }

            this.handleBookingAction(choOId);
        });
    },

    showMessage(message, isSuccess) {
        const messageElement = document.getElementById('login-message');
        if (!messageElement) {
            alert(message);
            return;
        }

        messageElement.textContent = message;
        messageElement.classList.remove('hidden', 'bg-red-50', 'text-red-600', 'border-red-200', 'bg-green-50', 'text-green-600', 'border-green-200');
        messageElement.classList.add(
            isSuccess ? 'bg-green-50' : 'bg-red-50',
            isSuccess ? 'text-green-600' : 'text-red-600',
            isSuccess ? 'border-green-200' : 'border-red-200'
        );
    },

    hideMessage() {
        const messageElement = document.getElementById('login-message');
        if (messageElement) {
            messageElement.classList.add('hidden');
        }
    }
};

window.auth = auth;
window.login = function (event) {
    if (event) {
        event.preventDefault();
    }

    const loginForm = document.getElementById('form-dang-nhap');
    return auth.login(loginForm);
};

document.addEventListener('click', function (event) {
    const logoutButton = event.target.closest('[data-auth-logout]');
    if (!logoutButton) {
        return;
    }

    event.preventDefault();
    auth.logout();
});

document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('form-dang-nhap');
    if (loginForm) {
        console.log('login form listener attached');
        loginForm.addEventListener('submit', function (event) {
            event.preventDefault();
            window.login(event);
        });
    }
});
