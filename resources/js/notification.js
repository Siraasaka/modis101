// resources/js/notification.js
document.addEventListener("DOMContentLoaded", function () {
    // Auto-dismiss alerts after 5 seconds
    setTimeout(function () {
        const alerts = document.querySelectorAll(
            ".alert:not(.alert-persistent)"
        );
        alerts.forEach(function (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Inisialisasi tooltips dan popovers jika ada
    const tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    const popoverTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="popover"]')
    );
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});

// Fungsi untuk menampilkan notifikasi dinamis melalui JavaScript
function showNotification(message, type = "info", autoDismiss = true) {
    const alertContainer = document.getElementById("notification-container");
    if (!alertContainer) {
        console.error("Notification container not found");
        return;
    }

    // Buat element alert
    const alertElement = document.createElement("div");
    alertElement.classList.add(
        "alert",
        `alert-${type}`,
        "alert-dismissible",
        "fade",
        "show"
    );
    if (!autoDismiss) {
        alertElement.classList.add("alert-persistent");
    }
    alertElement.setAttribute("role", "alert");

    // Tentukan ikon berdasarkan tipe
    let icon = "";
    switch (type) {
        case "success":
            icon = '<i class="bi bi-check-circle-fill me-2"></i>';
            break;
        case "danger":
        case "error":
            icon = '<i class="bi bi-exclamation-triangle-fill me-2"></i>';
            type = "danger"; // Pastikan tipe selalu 'danger' bukan 'error'
            break;
        case "warning":
            icon = '<i class="bi bi-exclamation-circle-fill me-2"></i>';
            break;
        case "info":
        default:
            icon = '<i class="bi bi-info-circle-fill me-2"></i>';
            break;
    }

    // Tambahkan konten
    alertElement.innerHTML = `
        ${icon}
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    // Tambahkan ke container
    alertContainer.appendChild(alertElement);

    // Auto dismiss jika diperlukan
    if (autoDismiss) {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alertElement);
            bsAlert.close();
        }, 5000);
    }

    // Hapus setelah ditutup
    alertElement.addEventListener("closed.bs.alert", function () {
        alertElement.remove();
    });
}

// Fungsi untuk menampilkan konfirmasi sebelum menghapus atau melakukan tindakan penting
function confirmAction(
    event,
    message = "Apakah Anda yakin ingin melakukan tindakan ini?"
) {
    if (!confirm(message)) {
        event.preventDefault();
        return false;
    }
    return true;
}
