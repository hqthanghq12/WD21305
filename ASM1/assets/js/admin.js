/**
 * ASM1 Admin Panel - JavaScript Utilities
 */

// ---- Image Preview ----
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview) return;

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ---- Delete Confirmation ----
function confirmDelete(event, name) {
    const confirmed = window.confirm(
        `Bạn có chắc chắn muốn xóa "${name}"?\n\nHành động này không thể hoàn tác!`
    );
    if (!confirmed) {
        event.preventDefault();
        return false;
    }
    return true;
}

// ---- Auto-hide flash alerts ----
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-8px)';
            setTimeout(function () { alert.remove(); }, 500);
        }, 4000);
    });

    // Active nav highlight on sub-actions
    const links = document.querySelectorAll('.nav-item a');
    links.forEach(link => {
        link.addEventListener('mouseenter', () => {
            if (!link.classList.contains('active')) {
                link.style.color = '#fff';
            }
        });
        link.addEventListener('mouseleave', () => {
            if (!link.classList.contains('active')) {
                link.style.color = '';
            }
        });
    });
});
