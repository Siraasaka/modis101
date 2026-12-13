// File: public/js/custom.js

$(document).ready(function () {
    // Tambahkan tombol Reset untuk form pencarian dan filter
    $(".filter-form").each(function () {
        var form = $(this);
        var submitButton = form.find('button[type="submit"]');

        // Tambahkan tombol reset di sebelah tombol submit
        var resetButton = $(
            '<button type="button" class="btn btn-secondary" id="resetFilter"><i class="fas fa-undo fa-sm"></i> Reset</button>'
        );
        submitButton.after(resetButton);

        // Fungsi untuk mereset form
        resetButton.on("click", function () {
            form.find('input[type="text"], select').val("");
            form.submit();
        });
    });

    // Inisialisasi select2 untuk meningkatkan pengalaman dropdown
    if ($.fn.select2) {
        $(".select2").select2({
            width: "100%",
            placeholder: "Pilih...",
        });
    }

    // Inisialisasi datepicker untuk tanggal
    if ($.fn.datepicker) {
        $(".datepicker").datepicker({
            format: "yyyy-mm-dd",
            autoclose: true,
            todayHighlight: true,
        });
    }

    // Konfirmasi hapus data
    $(".btn-delete").on("click", function (e) {
        e.preventDefault();

        if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
            $(this).closest("form").submit();
        }
    });

    // Pengelolaan tampilan tabel untuk layar kecil
    function adjustTableResponsive() {
        if ($(window).width() < 768) {
            $(".table-responsive table").addClass("table-sm");
        } else {
            $(".table-responsive table").removeClass("table-sm");
        }
    }

    // Panggil fungsi saat halaman dimuat dan saat ukuran layar berubah
    adjustTableResponsive();
    $(window).resize(adjustTableResponsive);
});
