const ownerPage = {
    currentRoomId: null,
    currentRoomDetail: null,
    currentBookingPage: 1,
    currentBookingStatus: '',
    currentBookingSearch: '',

    formatCurrency(value) {
        return new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND',
            maximumFractionDigits: 0
        }).format(Number(value) || 0);
    },

    formatRoomStatus(status) {
        const statusMap = {
            san_sang: 'Sẵn sàng',
            da_dat: 'Đã đặt',
            bao_tri: 'Bảo trì',
            cho_duyet: 'Chờ duyệt'
        };

        return statusMap[status] || 'Không rõ';
    },

    formatBookingStatus(status) {
        const statusMap = {
            cho_xac_nhan: {
                text: 'Chờ xác nhận',
                className: 'bg-orange-50 text-orange-600'
            },
            da_xac_nhan: {
                text: 'Đã xác nhận',
                className: 'bg-green-50 text-green-600'
            },
            hoan_thanh: {
                text: 'Hoàn thành',
                className: 'bg-gray-100 text-gray-500'
            },
            da_huy: {
                text: 'Đã hủy',
                className: 'bg-red-50 text-red-500'
            }
        };

        return statusMap[status] || {
            text: 'Không rõ',
            className: 'bg-gray-100 text-gray-500'
        };
    },

    async fetchJson(url, options = {}) {
        const response = await fetch(url, {
            credentials: 'include',
            ...options
        });

        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Khong the tai du lieu');
        }

        return result;
    },

    setSidebarUser() {
        const user = auth.getUserInfo();
        const sidebarName = document.getElementById('owner-sidebar-name');
        if (sidebarName && user?.ho_ten) {
            sidebarName.textContent = user.ho_ten;
        }
    },

    async loadDashboard() {
        const [statsResult, roomsResult, bookingsResult] = await Promise.all([
            this.fetchJson(API_ENDPOINTS.owner_dashboard_thong_ke),
            this.fetchJson(`${API_ENDPOINTS.owner_phong_danh_sach}?limit=3&page=1`),
            this.fetchJson(`${API_ENDPOINTS.owner_dat_phong_danh_sach}?limit=3&page=1`)
        ]);

        const stats = statsResult.data || {};
        const rooms = roomsResult.data || [];
        const bookings = bookingsResult.data || [];

        this.updateText('owner-stat-rooms', String(stats.tong_phong ?? 0));
        this.updateText('owner-stat-bookings', String(stats.tong_don ?? 0));
        this.updateText('owner-stat-pending', String(stats.so_don_cho_xac_nhan ?? 0));
        this.updateText('owner-stat-confirmed', String(stats.so_don_da_xac_nhan ?? 0));
        this.updateText('owner-revenue-total', this.formatCurrency(stats.tong_doanh_thu ?? 0));

        const addRoomButton = document.getElementById('owner-dashboard-add-room-button');
        if (addRoomButton) {
            addRoomButton.addEventListener('click', () => {
                window.location.href = 'rooms.html';
            });
        }

        const roomList = document.getElementById('owner-dashboard-room-list');
        if (roomList) {
            roomList.innerHTML = rooms.slice(0, 3).map((room, index) => {
                const statusClass = room.trang_thai === 'san_sang'
                    ? 'bg-green-50 text-green-600'
                    : room.trang_thai === 'da_dat'
                        ? 'bg-blue-50 text-blue-600'
                        : 'bg-orange-50 text-orange-600';

                return `
                    <div class="flex items-center gap-4 py-3 ${index < rooms.length - 1 ? 'border-b border-gray-50 pb-4' : ''}">
                        <img src="${room.anh_bia || 'https://via.placeholder.com/200'}" class="w-16 h-16 rounded-xl object-cover shrink-0">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-bold text-gray-900 truncate mb-1">${room.ten_cho_o || 'Chỗ ở'}</h4>
                            <div class="text-xs text-gray-500 mb-1 flex items-center gap-1"><i class="fas fa-map-marker-alt text-[#0d9488]"></i> ${room.thanh_pho || ''}</div>
                            <div class="text-sm font-bold text-[#0d9488]">${this.formatCurrency(room.gia_ngay_thuong)} <span class="text-xs font-normal text-gray-400">/đêm</span></div>
                        </div>
                        <div class="shrink-0">
                            <span class="${statusClass} text-[10px] font-bold px-2.5 py-1 rounded-md uppercase">${this.formatRoomStatus(room.trang_thai)}</span>
                        </div>
                    </div>
                `;
            }).join('') || '<p class="text-sm text-gray-500">Chưa có phòng nào.</p>';
        }

        const bookingList = document.getElementById('owner-dashboard-booking-list');
        if (bookingList) {
            bookingList.innerHTML = bookings.slice(0, 3).map((booking, index) => {
                const status = this.formatBookingStatus(booking.trang_thai);
                return `
                    <div class="flex items-start gap-4 py-3 ${index < bookings.length - 1 ? 'border-b border-gray-50 pb-4' : ''}">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" class="w-10 h-10 rounded-full object-cover shrink-0">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-bold text-gray-900 truncate mb-0.5">${booking.khach_hang_ten || 'Khách hàng'}</h4>
                            <div class="text-[11px] text-gray-500 truncate mb-1.5">${booking.ten_cho_o || 'Chỗ ở'}</div>
                            <div class="text-[11px] text-gray-400 font-medium mb-1"><i class="far fa-calendar-alt mr-1"></i> ${booking.ngay_nhan_phong} → ${booking.ngay_tra_phong}</div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-sm font-bold text-gray-900 mb-1">${this.formatCurrency(booking.tong_tien)}</div>
                            <span class="${status.className} text-[10px] font-bold px-2.5 py-1 rounded-md uppercase">${status.text}</span>
                        </div>
                    </div>
                `;
            }).join('') || '<p class="text-sm text-gray-500">Chưa có đơn đặt phòng nào.</p>';
        }
    },

    async loadDanhSachPhong() {
        const result = await this.fetchJson(`${API_ENDPOINTS.owner_phong_danh_sach}?limit=50&page=1`);
        const roomList = document.getElementById('owner-room-list');
        if (!roomList) {
            return;
        }

        roomList.innerHTML = result.data.map((room) => {
            const statusBadgeClass = room.trang_thai === 'san_sang'
                ? 'bg-green-500'
                : room.trang_thai === 'da_dat'
                    ? 'bg-blue-500'
                    : 'bg-orange-500';

            return `
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm flex flex-col sm:flex-row card-hover">
                    <div class="relative w-full sm:w-2/5 h-48 sm:h-auto shrink-0">
                        <img src="${room.anh_bia || 'https://via.placeholder.com/600x400'}" class="w-full h-full object-cover">
                        <div class="absolute top-3 left-3"><span class="${statusBadgeClass} text-white text-[10px] font-bold px-2 py-1 rounded uppercase">${this.formatRoomStatus(room.trang_thai)}</span></div>
                    </div>
                    <div class="p-5 flex flex-col justify-between flex-1">
                        <div>
                            <h3 class="font-bold text-gray-900 text-lg leading-snug mb-1.5">${room.ten_cho_o || 'Chỗ ở'}</h3>
                            <div class="text-xs text-gray-500 mb-4 flex items-center gap-1.5"><i class="fas fa-map-marker-alt text-[#0d9488]"></i> ${room.dia_chi || ''}${room.thanh_pho ? ', ' + room.thanh_pho : ''}</div>
                            <div class="flex items-center gap-3 text-xs text-gray-500 mb-4 font-medium">
                                <span class="flex items-center gap-1"><i class="fas fa-bed text-gray-400"></i> ${room.so_phong_ngu || 0} phòng</span>
                                <span class="flex items-center gap-1"><i class="fas fa-user-friends text-gray-400"></i> ${room.suc_chua_toi_da || 0} khách</span>
                                <span class="flex items-center gap-1 text-gray-700"><i class="fas fa-home text-yellow-400"></i> ${room.loai_cho_o || ''}</span>
                            </div>
                        </div>
                        <div class="flex items-end justify-between border-t border-gray-50 pt-4 mt-auto">
                            <div><div class="text-lg font-extrabold text-[#0d9488]">${this.formatCurrency(room.gia_ngay_thuong)}</div></div>
                            <button onclick="openManageModal(${room.id})" class="bg-teal-50 text-[#0d9488] hover:bg-[#0d9488] hover:text-white border border-teal-100 font-bold px-4 py-2 rounded-lg text-xs transition shadow-sm">
                                <i class="fas fa-pen mr-1"></i> Quản lý
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('') || '<p class="text-sm text-gray-500">Chưa có phòng nào.</p>';
    },

    async loadRoomDetail(roomId) {
        const result = await this.fetchJson(`${API_ENDPOINTS.owner_phong_chi_tiet}?id=${encodeURIComponent(roomId)}`);
        const room = result.data || {};
        this.currentRoomId = roomId;
        this.currentRoomDetail = room;

        this.updateImage('manage-room-cover-thumb', room.anh_bia);
        this.updateImage('manage-room-main-image', room.anh_bia);
        this.updateText('manage-room-title', room.ten_cho_o || 'Chỗ ở');
        this.updateText('manage-room-location', `${room.dia_chi || ''}${room.thanh_pho ? ', ' + room.thanh_pho : ''}`);
        this.updateText('manage-room-type', room.loai_cho_o || 'Chỗ ở');
        this.updateText('manage-room-price', this.formatCurrency(room.gia_ngay_thuong));
        this.updateText('manage-room-bedrooms', `${room.so_phong_ngu || 0} phòng`);
        this.updateText('manage-room-bathrooms', `${room.so_phong_tam || 0} phòng`);
        this.updateText('manage-room-capacity', `${room.suc_chua_toi_da || 0} người`);
        this.updateText('manage-room-created-at', `ID #${room.id || ''}`);
        this.updateText('manage-room-description', room.mo_ta || 'Chưa có mô tả.');

        const weekdayInput = document.getElementById('manage-room-weekday-price');
        const weekendInput = document.getElementById('manage-room-weekend-price');
        if (weekdayInput) {
            weekdayInput.value = room.gia_ngay_thuong || '';
        }
        if (weekendInput) {
            weekendInput.value = room.gia_cuoi_tuan || '';
        }

        const badge = document.getElementById('manage-room-status-badge');
        if (badge) {
            badge.textContent = this.formatRoomStatus(room.trang_thai);
        }

        document.querySelectorAll('[data-room-status]').forEach((button) => {
            button.dataset.active = button.dataset.roomStatus === room.trang_thai ? 'true' : 'false';
            button.classList.remove('active-ready', 'active-booked', 'active-maintenance');
            if (button.dataset.roomStatus === room.trang_thai) {
                if (room.trang_thai === 'san_sang') {
                    button.classList.add('active-ready');
                } else if (room.trang_thai === 'da_dat') {
                    button.classList.add('active-booked');
                } else {
                    button.classList.add('active-maintenance');
                }
            }
        });

        const historyContainer = document.getElementById('tab-history');
        if (historyContainer) {
            historyContainer.innerHTML = (result.lich_su_dat_phong || []).length > 0
                ? `
                    <div class="space-y-3">
                        ${(result.lich_su_dat_phong || []).map((booking) => `
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">${booking.khach_hang_ten || 'Khách hàng'}</div>
                                        <div class="text-xs text-gray-500">${booking.ma_dat_phong || ''}</div>
                                    </div>
                                    <div class="text-sm font-bold text-[#0d9488]">${this.formatCurrency(booking.tong_tien)}</div>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">${booking.ngay_nhan_phong} → ${booking.ngay_tra_phong}</div>
                            </div>
                        `).join('')}
                    </div>
                `
                : `
                    <div class="text-center py-10 text-gray-400">
                        <i class="fas fa-history text-4xl mb-3"></i><p class="text-sm">Chưa có dữ liệu lịch sử đặt phòng.</p>
                    </div>
                `;
        }
    },

    async saveRoomFromModal() {
        if (!this.currentRoomId || !this.currentRoomDetail) {
            return;
        }

        const tenChoO = window.prompt('Tên chỗ ở', this.currentRoomDetail.ten_cho_o || '');
        if (!tenChoO) {
            return;
        }

        const diaChi = window.prompt('Địa chỉ', this.currentRoomDetail.dia_chi || '');
        if (!diaChi) {
            return;
        }

        const thanhPho = window.prompt('Thành phố', this.currentRoomDetail.thanh_pho || '');
        if (!thanhPho) {
            return;
        }

        const moTa = window.prompt('Mô tả', this.currentRoomDetail.mo_ta || '');
        const soPhongNgu = Number(window.prompt('Số phòng ngủ', this.currentRoomDetail.so_phong_ngu || 1) || 1);
        const soPhongTam = Number(window.prompt('Số phòng tắm', this.currentRoomDetail.so_phong_tam || 1) || 1);
        const sucChuaToiDa = Number(window.prompt('Sức chứa tối đa', this.currentRoomDetail.suc_chua_toi_da || 1) || 1);

        const weekdayInput = document.getElementById('manage-room-weekday-price');
        const weekendInput = document.getElementById('manage-room-weekend-price');
        const activeStatus = document.querySelector('[data-room-status].active-ready, [data-room-status].active-booked, [data-room-status].active-maintenance');

        await this.fetchJson(API_ENDPOINTS.owner_phong_cap_nhat, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: this.currentRoomId,
                ten_cho_o: tenChoO,
                loai_cho_o: this.currentRoomDetail.loai_cho_o || 'Homestay',
                dia_chi: diaChi,
                thanh_pho: thanhPho,
                mo_ta: moTa,
                anh_bia: this.currentRoomDetail.anh_bia || '',
                so_phong_ngu: soPhongNgu,
                so_phong_tam: soPhongTam,
                suc_chua_toi_da: sucChuaToiDa,
                gia_ngay_thuong: Number(weekdayInput?.value || this.currentRoomDetail.gia_ngay_thuong || 0),
                gia_cuoi_tuan: Number(weekendInput?.value || this.currentRoomDetail.gia_cuoi_tuan || 0),
                trang_thai: activeStatus?.dataset.roomStatus || this.currentRoomDetail.trang_thai || 'san_sang'
            })
        });

        await this.loadRoomDetail(this.currentRoomId);
        await this.loadDanhSachPhong();
        alert('Cập nhật phòng thành công');
    },

    collectWizardPayload() {
        return {
            ten_cho_o: document.getElementById('wizard-room-name')?.value?.trim() || '',
            loai_cho_o: document.getElementById('wizard-room-type')?.value?.trim() || 'Homestay',
            dia_chi: (document.getElementById('wizard-room-name')?.value?.trim() || '') + ' - Khu vực chủ nhà',
            thanh_pho: document.getElementById('wizard-room-city')?.value?.trim() || '',
            mo_ta: `Tiện nghi: ${Array.from(document.querySelectorAll('[data-amenity].active')).map((item) => item.dataset.amenity).join(', ')}`,
            anh_bia: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
            so_phong_ngu: Number(document.getElementById('wizard-room-bedrooms')?.value || 1),
            so_phong_tam: Number(document.getElementById('wizard-room-bathrooms')?.value || 1),
            suc_chua_toi_da: Number(document.getElementById('wizard-room-capacity')?.value || 1),
            gia_ngay_thuong: Number(document.getElementById('wizard-room-weekday-price')?.value?.replace(/[^\d]/g, '') || 0),
            gia_cuoi_tuan: Number(document.getElementById('wizard-room-weekend-price')?.value?.replace(/[^\d]/g, '') || 0),
            trang_thai: 'cho_duyet'
        };
    },

    async themPhong() {
        const payload = this.collectWizardPayload();
        if (!payload.ten_cho_o || !payload.thanh_pho || payload.gia_ngay_thuong <= 0) {
            alert('Vui lòng nhập tên phòng, thành phố và giá ngày thường');
            return false;
        }

        await this.fetchJson(API_ENDPOINTS.owner_phong_them, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        await this.loadDanhSachPhong();
        return true;
    },

    async loadDonDatPhong(page = 1, trangThai = this.currentBookingStatus, search = this.currentBookingSearch) {
        this.currentBookingPage = page;
        this.currentBookingStatus = trangThai;
        this.currentBookingSearch = search;

        const params = new URLSearchParams({
            page: String(page),
            limit: '10'
        });

        if (trangThai) {
            params.set('trang_thai', trangThai);
        }

        if (search) {
            params.set('search', search);
        }

        const result = await this.fetchJson(`${API_ENDPOINTS.owner_dat_phong_danh_sach}?${params.toString()}`);
        const body = document.getElementById('owner-booking-table-body');
        if (body) {
            body.innerHTML = result.data.map((booking) => {
                const status = this.formatBookingStatus(booking.trang_thai);
                const actionButtons = booking.trang_thai === 'cho_xac_nhan'
                    ? `
                        <div class="flex justify-end gap-2">
                            <button data-booking-action="da_xac_nhan" data-booking-id="${booking.id}" class="bg-teal-50 text-[#0d9488] p-2 rounded-lg hover:bg-[#0d9488] hover:text-white transition text-xs"><i class="fas fa-check"></i></button>
                            <button data-booking-action="da_huy" data-booking-id="${booking.id}" class="bg-red-50 text-red-500 p-2 rounded-lg hover:bg-red-500 hover:text-white transition text-xs"><i class="fas fa-times"></i></button>
                        </div>
                    `
                    : booking.trang_thai === 'da_xac_nhan'
                        ? `
                            <button data-booking-action="hoan_thanh" data-booking-id="${booking.id}" class="bg-blue-50 text-blue-500 p-2 rounded-lg hover:bg-blue-500 hover:text-white transition text-xs"><i class="fas fa-flag-checkered"></i></button>
                        `
                        : '<button class="text-gray-400 hover:text-[#0d9488] p-2 transition"><i class="fas fa-ellipsis-v"></i></button>';

                return `
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" class="w-9 h-9 rounded-full object-cover">
                                <div>
                                    <div class="text-sm font-bold text-gray-900">${booking.khach_hang_ten || 'Khách hàng'}</div>
                                    <div class="text-[11px] text-gray-400">${booking.ma_dat_phong || ''}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="text-sm font-medium text-gray-900 truncate max-w-[180px]">${booking.ten_cho_o || 'Chỗ ở'}</div>
                            <div class="text-[11px] text-gray-400 flex items-center gap-1"><i class="far fa-calendar-alt"></i> ${booking.ngay_nhan_phong} - ${booking.ngay_tra_phong}</div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="text-xs text-gray-600">${booking.ngay_nhan_phong}</div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="text-sm font-bold text-[#0d9488]">${this.formatCurrency(booking.tong_tien)}</div>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <span class="${status.className} text-[10px] font-bold px-2.5 py-1 rounded-md uppercase">${status.text}</span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            ${actionButtons}
                        </td>
                    </tr>
                `;
            }).join('') || '<tr><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">Không có đơn đặt phòng phù hợp.</td></tr>';
        }

        this.updateText('owner-booking-pagination-info', `Hiển thị ${result.data.length} trên ${result.pagination.total} đơn hàng`);
        this.updateText('owner-booking-current-page', String(result.pagination.page));
        this.updateText('owner-booking-total-pages', String(result.pagination.total_pages));

        const prevButton = document.getElementById('owner-booking-prev-page');
        const nextButton = document.getElementById('owner-booking-next-page');
        if (prevButton) {
            prevButton.disabled = result.pagination.page <= 1;
        }
        if (nextButton) {
            nextButton.disabled = result.pagination.page >= result.pagination.total_pages;
        }

        document.querySelectorAll('[data-booking-filter]').forEach((button) => {
            const filter = button.dataset.bookingFilter || '';
            const active = filter === trangThai;
            button.className = active
                ? 'bg-[#0d9488] text-white px-5 py-2 rounded-full text-sm font-bold shadow-sm whitespace-nowrap transition'
                : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200 px-5 py-2 rounded-full text-sm font-medium transition whitespace-nowrap shadow-sm';
        });

        const summary = result.summary || {};
        document.querySelectorAll('[data-booking-filter]').forEach((button) => {
            const filter = button.dataset.bookingFilter || '';
            const baseLabel = filter === '' ? 'Tất cả' : filter === 'cho_xac_nhan' ? 'Chờ xác nhận' : filter === 'da_xac_nhan' ? 'Đã xác nhận' : 'Hoàn thành';
            const count = filter === '' ? summary.tat_ca : filter === 'cho_xac_nhan' ? summary.cho_xac_nhan : filter === 'da_xac_nhan' ? summary.da_xac_nhan : summary.hoan_thanh;
            button.textContent = `${baseLabel} (${count || 0})`;
        });
    },

    async capNhatTrangThaiDatPhong(id, trangThaiMoi) {
        await this.fetchJson(API_ENDPOINTS.owner_dat_phong_cap_nhat_trang_thai, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id,
                trang_thai_moi: trangThaiMoi
            })
        });

        await this.loadDonDatPhong(this.currentBookingPage, this.currentBookingStatus, this.currentBookingSearch);
    },

    bindBookingsPageEvents() {
        const searchInput = document.getElementById('owner-booking-search');
        if (searchInput) {
            searchInput.addEventListener('input', (event) => {
                this.loadDonDatPhong(1, this.currentBookingStatus, event.target.value.trim());
            });
        }

        document.querySelectorAll('[data-booking-filter]').forEach((button) => {
            button.addEventListener('click', () => {
                this.loadDonDatPhong(1, button.dataset.bookingFilter || '', this.currentBookingSearch);
            });
        });

        const body = document.getElementById('owner-booking-table-body');
        if (body) {
            body.addEventListener('click', (event) => {
                const actionButton = event.target.closest('[data-booking-action]');
                if (!actionButton) {
                    return;
                }

                const bookingId = Number(actionButton.dataset.bookingId || 0);
                const action = actionButton.dataset.bookingAction || '';
                if (bookingId > 0 && action) {
                    this.capNhatTrangThaiDatPhong(bookingId, action);
                }
            });
        }

        document.getElementById('owner-booking-prev-page')?.addEventListener('click', () => {
            if (this.currentBookingPage > 1) {
                this.loadDonDatPhong(this.currentBookingPage - 1, this.currentBookingStatus, this.currentBookingSearch);
            }
        });

        document.getElementById('owner-booking-next-page')?.addEventListener('click', () => {
            const totalPages = Number(document.getElementById('owner-booking-total-pages')?.textContent || 1);
            if (this.currentBookingPage < totalPages) {
                this.loadDonDatPhong(this.currentBookingPage + 1, this.currentBookingStatus, this.currentBookingSearch);
            }
        });
    },

    bindRoomsPageEvents() {
        const saveButton = document.getElementById('manage-room-save-button');
        if (saveButton) {
            saveButton.addEventListener('click', () => this.saveRoomFromModal());
        }

        const refreshButton = document.getElementById('manage-room-refresh-button');
        if (refreshButton) {
            refreshButton.addEventListener('click', () => {
                if (this.currentRoomId) {
                    this.loadRoomDetail(this.currentRoomId);
                }
            });
        }

        document.querySelectorAll('[data-room-status]').forEach((button) => {
            button.addEventListener('click', () => {
                document.querySelectorAll('[data-room-status]').forEach((statusButton) => {
                    statusButton.classList.remove('active-ready', 'active-booked', 'active-maintenance');
                });

                if (button.dataset.roomStatus === 'san_sang') {
                    button.classList.add('active-ready');
                } else if (button.dataset.roomStatus === 'da_dat') {
                    button.classList.add('active-booked');
                } else {
                    button.classList.add('active-maintenance');
                }
            });
        });

        const originalNextStep = window.nextStep;
        if (typeof originalNextStep === 'function') {
            window.nextStep = async () => {
                const activeStepIndex = Array.from(document.querySelectorAll('.wizard-step')).findIndex((element) => !element.classList.contains('hidden')) + 1;
                if (activeStepIndex === 3) {
                    const success = await this.themPhong();
                    if (!success) {
                        return;
                    }
                }

                originalNextStep();
            };
        }

        const originalOpenManageModal = window.openManageModal;
        window.openManageModal = async (roomId) => {
            if (typeof originalOpenManageModal === 'function') {
                originalOpenManageModal();
            }

            if (roomId) {
                await this.loadRoomDetail(roomId);
            }
        };

        window.switchManageTab = (tabId, triggerElement) => {
            const targetButton = triggerElement || window.event?.target?.closest('.tab-btn');
            document.querySelectorAll('#manageRoomModal .tab-btn').forEach((button) => {
                button.classList.remove('active', 'border-b-2', 'border-[#0d9488]', 'text-[#0d9488]');
                button.classList.add('text-gray-500');
            });

            if (targetButton) {
                targetButton.classList.add('active', 'border-b-2', 'border-[#0d9488]', 'text-[#0d9488]');
                targetButton.classList.remove('text-gray-500');
            }

            document.querySelectorAll('#manageRoomModal .tab-content').forEach((content) => {
                content.classList.remove('active');
            });
            document.getElementById(`tab-${tabId}`)?.classList.add('active');
        };
    },

    updateText(id, value) {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = value;
        }
    },

    updateImage(id, src) {
        const element = document.getElementById(id);
        if (element && src) {
            element.src = src;
        }
    },

    async init() {
        this.setSidebarUser();

        const page = document.body.dataset.ownerPage || '';
        if (page === 'dashboard') {
            await this.loadDashboard();
            return;
        }

        if (page === 'rooms') {
            this.bindRoomsPageEvents();
            await this.loadDanhSachPhong();
            return;
        }

        if (page === 'bookings') {
            this.bindBookingsPageEvents();
            await this.loadDonDatPhong();
        }
    }
};

document.addEventListener('DOMContentLoaded', () => {
    if (!document.body?.dataset?.ownerPage) {
        return;
    }

    ownerPage.init().catch((error) => {
        console.error('owner page init error', error);
    });
});
