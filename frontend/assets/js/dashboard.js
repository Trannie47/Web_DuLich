document.addEventListener('DOMContentLoaded', function () {
    const userNameHeading = document.getElementById('user-name-heading');
    const userEmailDisplay = document.getElementById('user-email-display');
    const userRoleDisplay = document.getElementById('user-role-display');
    const bookingSummary = document.getElementById('booking-summary');
    const statsTotal = document.getElementById('stats-total');
    const statsConfirmed = document.getElementById('stats-confirmed');
    const statsPending = document.getElementById('stats-pending');
    const statsCompleted = document.getElementById('stats-completed');
    const mainContentArea = document.getElementById('main-content-area');
    const mainContentTitle = document.getElementById('main-content-title');
    const quickBookContainer = document.getElementById('quick-book-container');
    const tabOverview = document.getElementById('tab-overview');
    const tabMyBookings = document.getElementById('tab-my-bookings');
    const tabSuggestions = document.getElementById('tab-suggestions');
    const bookingDetailModal = createBookingDetailModal();

    function redirectToLogin(message) {
        if (message) {
            alert(message);
        }
        window.location.href = auth.getLoginUrl(window.location.href);
    }

    function displayUserInfo() {
        const userInfo = auth.getUserInfo();
        if (!userInfo) {
            return;
        }

        userNameHeading.textContent = userInfo.ho_ten || 'Khách hàng';
        userEmailDisplay.innerHTML = `<i class="far fa-envelope mr-1.5"></i> ${userInfo.email || ''}`;
        userRoleDisplay.innerHTML = `<i class="fas fa-user-tag mr-1.5"></i> ${(userInfo.vai_tro || 'khach_hang').replace('_', ' ')}`;
    }

    async function fetchJson(url, options = {}) {
        const response = await fetch(url, {
            credentials: 'include',
            ...options
        });
        const result = await response.json();

        if (response.status === 401) {
            redirectToLogin(result.message || 'Phiên đăng nhập đã hết hạn.');
            throw new Error(result.message || 'Chưa đăng nhập');
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Không thể tải dữ liệu.');
        }

        return result;
    }

    function formatCurrency(value) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value || 0);
    }

    function formatDateRange(startDate, endDate) {
        return `${startDate || '-'} → ${endDate || '-'}`;
    }

    function getStatusInfo(status) {
        const statusMap = {
            'cho_xac_nhan': { text: 'Chờ xác nhận', class: 'bg-orange-50 text-orange-600' },
            'da_xac_nhan': { text: 'Đã xác nhận', class: 'bg-blue-50 text-blue-600' },
            'hoan_thanh': { text: 'Hoàn thành', class: 'bg-green-50 text-green-600' },
            'da_huy': { text: 'Đã hủy', class: 'bg-red-50 text-red-600' }
        };

        return statusMap[status] || { text: 'Không rõ', class: 'bg-gray-50 text-gray-600' };
    }

    async function loadStats() {
        try {
            const result = await fetchJson(API_ENDPOINTS.thong_ke_dat_phong, {
                method: 'GET'
            });
            const stats = result.data || {};

            statsTotal.textContent = String(stats.tong_dat_phong ?? 0);
            statsConfirmed.textContent = String(stats.da_xac_nhan ?? 0);
            statsPending.textContent = String(stats.cho_xac_nhan ?? 0);
            statsCompleted.textContent = String(stats.hoan_thanh ?? 0);
            bookingSummary.textContent = `Bạn có tổng cộng ${stats.tong_dat_phong ?? 0} đơn đặt phòng.`;
        } catch (error) {
            bookingSummary.textContent = error.message || 'Lỗi tải thống kê';
            [statsTotal, statsConfirmed, statsPending, statsCompleted].forEach(function (element) {
                element.textContent = '0';
            });
        }
    }

    async function loadMyBookings() {
        mainContentTitle.textContent = 'Đặt phòng của tôi';
        mainContentArea.innerHTML = '<p class="text-gray-500">Đang tải danh sách...</p>';

        try {
            const result = await fetchJson(API_ENDPOINTS.lay_dat_phong, {
                method: 'GET'
            });
            renderBookings(Array.isArray(result.data) ? result.data : []);
        } catch (error) {
            mainContentArea.innerHTML = `<p class="text-red-500">${error.message || 'Lỗi tải danh sách đặt phòng.'}</p>`;
        }
    }

    function renderBookings(bookings) {
        if (bookings.length === 0) {
            mainContentArea.innerHTML = '<p class="text-gray-500">Bạn chưa có đơn đặt phòng nào.</p>';
            return;
        }

        mainContentArea.innerHTML = bookings.map(function (booking) {
            const status = getStatusInfo(booking.trang_thai);
            return `
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-col md:flex-row items-start gap-4">
                    <img src="${booking.anh_bia || 'https://via.placeholder.com/150'}" alt="Ảnh chỗ ở" class="w-24 h-24 rounded-lg object-cover shrink-0">
                    <div class="flex-1 w-full">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                            <div>
                                <p class="text-xs font-medium ${status.class} inline-block px-2 py-0.5 rounded mb-1.5">${status.text}</p>
                                <h3 class="font-bold text-gray-900 text-base leading-tight mb-1">${booking.ten_cho_o || 'Chỗ ở không xác định'}</h3>
                                <p class="text-xs text-gray-500 mb-1"><i class="far fa-calendar-alt mr-1"></i> ${formatDateRange(booking.ngay_nhan_phong, booking.ngay_tra_phong)}</p>
                                <p class="text-xs text-gray-500 mb-2">${booking.thanh_pho || booking.dia_chi || ''}</p>
                                <div class="text-sm font-bold text-teal-600">${formatCurrency(booking.tong_tien)}</div>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-2 md:items-end">
                                <button class="btn btn-primary bg-teal-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-teal-700 transition text-sm js-booking-detail" data-booking-id="${booking.id}">
                                    Xem chi tiết
                                </button>
                                <button class="btn border border-teal-200 text-teal-700 font-semibold px-4 py-2 rounded-lg hover:bg-teal-50 transition text-sm" data-booking-action="book" data-cho-id="${booking.cho_o_id || ''}">
                                    Đặt lại
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    async function loadSuggestions() {
        mainContentTitle.textContent = 'Gợi ý cho bạn';
        mainContentArea.innerHTML = '<p class="text-gray-500">Đang tải gợi ý...</p>';

        try {
            const result = await fetchJson(API_ENDPOINTS.goi_y_cho_o, {
                method: 'GET'
            });
            renderSuggestions(Array.isArray(result.data) ? result.data : []);
        } catch (error) {
            mainContentArea.innerHTML = `<p class="text-red-500">${error.message || 'Lỗi tải gợi ý.'}</p>`;
        }
    }

    function renderSuggestions(suggestions) {
        if (suggestions.length === 0) {
            mainContentArea.innerHTML = '<p class="text-gray-500">Hiện chưa có gợi ý nào.</p>';
            return;
        }

        mainContentArea.innerHTML = suggestions.map(function (item) {
            return `
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                    <img src="${item.anh_bia || 'https://via.placeholder.com/300'}" alt="Ảnh chỗ ở" class="w-full h-40 rounded-lg object-cover mb-3">
                    <h4 class="font-bold text-gray-900 truncate">${item.ten_cho_o || 'Chỗ ở'}</h4>
                    <p class="text-xs text-gray-500 mb-2">${item.thanh_pho || ''}</p>
                    <p class="text-sm font-bold text-teal-600 mb-3">${new Intl.NumberFormat('vi-VN').format(item.gia_ngay_thuong || 0)} ₫ <span class="font-normal text-gray-400 text-xs">/ đêm</span></p>
                    <button class="btn btn-primary inline-flex items-center justify-center w-full bg-teal-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-teal-700 transition text-sm" data-booking-action="book" data-cho-id="${item.id}">
                        Đặt ngay
                    </button>
                </div>
            `;
        }).join('');
    }

    async function loadQuickBook() {
        quickBookContainer.innerHTML = '<p class="text-xs text-gray-500">Đang tải...</p>';

        try {
            const result = await fetchJson(API_ENDPOINTS.cho_o_noi_bat, {
                method: 'GET'
            });
            renderQuickBook(Array.isArray(result.data) ? result.data : []);
        } catch (error) {
            quickBookContainer.innerHTML = `<p class="text-red-500 text-xs">${error.message || 'Lỗi tải dữ liệu.'}</p>`;
        }
    }

    function renderQuickBook(items) {
        if (items.length === 0) {
            quickBookContainer.innerHTML = '<p class="text-xs text-gray-500">Không có mục nào.</p>';
            return;
        }

        quickBookContainer.innerHTML = items.map(function (item) {
            return `
                <div class="bg-white p-3 rounded-xl border border-gray-100">
                    <div class="flex items-center gap-3 mb-3">
                        <img src="${item.anh_bia || 'https://via.placeholder.com/100'}" alt="Ảnh chỗ ở" class="w-16 h-16 rounded-lg object-cover">
                        <div class="min-w-0">
                            <h5 class="text-sm font-bold text-gray-800 truncate">${item.ten_cho_o || 'Chỗ ở'}</h5>
                            <p class="text-xs text-gray-500 mb-1">${item.thanh_pho || ''}</p>
                            <p class="text-xs font-bold text-teal-600">${new Intl.NumberFormat('vi-VN').format(item.gia_ngay_thuong || 0)} ₫</p>
                        </div>
                    </div>
                    <button class="btn btn-primary inline-flex items-center justify-center w-full bg-teal-600 text-white font-semibold px-3 py-2 rounded-lg hover:bg-teal-700 transition text-sm" data-booking-action="book" data-cho-id="${item.id}">
                        Đặt phòng
                    </button>
                </div>
            `;
        }).join('');
    }

    function createBookingDetailModal() {
        const modal = document.createElement('div');
        modal.id = 'booking-detail-modal';
        modal.className = 'fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 px-4';
        modal.innerHTML = `
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Chi tiết đặt phòng</h3>
                        <p class="text-sm text-gray-500">Thông tin đầy đủ của đơn đặt phòng.</p>
                    </div>
                    <button type="button" class="text-gray-400 hover:text-gray-700 text-xl js-close-booking-modal">&times;</button>
                </div>
                <div class="p-6">
                    <div id="booking-detail-modal-content" class="text-sm text-gray-600">Đang tải...</div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        modal.addEventListener('click', function (event) {
            if (event.target === modal || event.target.closest('.js-close-booking-modal')) {
                closeBookingDetailModal();
            }
        });

        return modal;
    }

    function openBookingDetailModal() {
        bookingDetailModal.classList.remove('hidden');
        bookingDetailModal.classList.add('flex');
    }

    function closeBookingDetailModal() {
        bookingDetailModal.classList.add('hidden');
        bookingDetailModal.classList.remove('flex');
    }

    async function showBookingDetail(bookingId) {
        const contentElement = document.getElementById('booking-detail-modal-content');
        contentElement.innerHTML = '<p class="text-gray-500">Đang tải chi tiết...</p>';
        openBookingDetailModal();

        try {
            const result = await fetchJson(`${API_ENDPOINTS.chi_tiet_dat_phong}?id=${encodeURIComponent(bookingId)}`, {
                method: 'GET'
            });
            const booking = result.data || {};
            const status = getStatusInfo(booking.trang_thai);

            contentElement.innerHTML = `
                <div class="flex flex-col md:flex-row gap-4 mb-5">
                    <img src="${booking.anh_bia || 'https://via.placeholder.com/300'}" alt="Ảnh chỗ ở" class="w-full md:w-56 h-40 rounded-xl object-cover">
                    <div class="flex-1">
                        <p class="text-xs font-medium ${status.class} inline-block px-2 py-0.5 rounded mb-2">${status.text}</p>
                        <h4 class="text-xl font-bold text-gray-900 mb-1">${booking.ten_cho_o || 'Chỗ ở không xác định'}</h4>
                        <p class="text-sm text-gray-500 mb-1">${booking.thanh_pho || ''}</p>
                        <p class="text-sm text-gray-500">${booking.dia_chi || ''}</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-xl bg-gray-50 p-4">
                        <div class="text-xs uppercase tracking-wide text-gray-400 mb-1">Mã đặt phòng</div>
                        <div class="font-semibold text-gray-900">${booking.ma_dat_phong || '-'}</div>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-4">
                        <div class="text-xs uppercase tracking-wide text-gray-400 mb-1">Ngày nhận / trả</div>
                        <div class="font-semibold text-gray-900">${formatDateRange(booking.ngay_nhan_phong, booking.ngay_tra_phong)}</div>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-4">
                        <div class="text-xs uppercase tracking-wide text-gray-400 mb-1">Số khách</div>
                        <div class="font-semibold text-gray-900">${booking.so_khach || 0} khách</div>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-4">
                        <div class="text-xs uppercase tracking-wide text-gray-400 mb-1">Tổng tiền</div>
                        <div class="font-semibold text-teal-700">${formatCurrency(booking.tong_tien)}</div>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-4">
                        <div class="text-xs uppercase tracking-wide text-gray-400 mb-1">Số đêm</div>
                        <div class="font-semibold text-gray-900">${booking.so_dem || 0} đêm</div>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-4">
                        <div class="text-xs uppercase tracking-wide text-gray-400 mb-1">Trạng thái</div>
                        <div class="font-semibold text-gray-900">${status.text}</div>
                    </div>
                </div>
                <div class="rounded-xl bg-gray-50 p-4 mt-4">
                    <div class="text-xs uppercase tracking-wide text-gray-400 mb-1">Ghi chú</div>
                    <div class="font-medium text-gray-900">${booking.ghi_chu ? booking.ghi_chu : 'Không có ghi chú.'}</div>
                </div>
            `;
        } catch (error) {
            contentElement.innerHTML = `<p class="text-red-500">${error.message || 'Lỗi tải chi tiết đặt phòng.'}</p>`;
        }
    }

    function handleDashboardClick(event) {
        const detailButton = event.target.closest('.js-booking-detail');
        if (detailButton) {
            showBookingDetail(detailButton.dataset.bookingId);
            return;
        }

        const bookingButton = event.target.closest('[data-booking-action="book"]');
        if (bookingButton) {
            const choOId = bookingButton.dataset.choId;
            if (!choOId) {
                alert('Không tìm thấy thông tin chỗ ở.');
                return;
            }
            auth.handleBookingAction(choOId);
        }
    }

    function handleTabClick(event) {
        const clickedTab = event.currentTarget;
        document.querySelectorAll('.tab-btn').forEach(function (tab) {
            tab.classList.remove('active', 'bg-[#14b8a6]', 'text-white');
        });
        clickedTab.classList.add('active', 'bg-[#14b8a6]', 'text-white');

        if (clickedTab.id === 'tab-my-bookings' || clickedTab.id === 'tab-overview') {
            loadMyBookings();
            return;
        }

        if (clickedTab.id === 'tab-suggestions') {
            loadSuggestions();
        }
    }

    (async function initializeDashboard() {
        const canAccess = await auth.protectGuestPage();
        if (!canAccess) {
            return;
        }

        await auth.updateNavBar();
        displayUserInfo();
        loadStats();
        loadMyBookings();
        loadQuickBook();

        mainContentArea.addEventListener('click', handleDashboardClick);
        quickBookContainer.addEventListener('click', handleDashboardClick);

        [tabOverview, tabMyBookings, tabSuggestions].forEach(function (tab) {
            tab.addEventListener('click', handleTabClick);
        });
    })();
});
