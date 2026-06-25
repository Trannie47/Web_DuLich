document.addEventListener('DOMContentLoaded', function () {
    function getSelectedChoOId() {
        const params = new URLSearchParams(window.location.search);
        return params.get('cho_o_id') || '';
    }

    function resolveChoOId(button) {
        return button.dataset.choId || button.dataset.choOId || getSelectedChoOId();
    }

    function initializeBookingButtons() {
        const buttons = Array.from(document.querySelectorAll('button, a')).filter(function (element) {
            const label = (element.textContent || '').trim().toLowerCase();
            if (element.dataset.bookingAction === 'book') {
                return true;
            }

            return label === 'đặt phòng' || label === 'đặt ngay' || label === 'chọn phòng này';
        });

        buttons.forEach(function (button) {
            if (!button.dataset.bookingAction) {
                button.dataset.bookingAction = 'book';
            }

            button.addEventListener('click', function (event) {
                event.preventDefault();

                const choOId = resolveChoOId(button);
                if (!choOId) {
                    if (!auth.isLoggedIn()) {
                        alert('Vui lòng đăng nhập để đặt phòng');
                        window.location.href = auth.getLoginUrl(window.location.href);
                        return;
                    }

                    alert('Vui lòng chọn một chỗ ở trước khi đặt phòng.');
                    return;
                }

                auth.handleBookingAction(choOId);
            });
        });
    }

    initializeBookingButtons();
});
