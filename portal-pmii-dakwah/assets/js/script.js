function konfirmasiHapus(namaItem) {
    return confirm("Hapus data: " + namaItem + "?");
}

function previewFoto(input) {
    const preview = document.getElementById("previewGambar");
    if (input.files && input.files[0] && preview) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = "block";
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchKader");
    const statusFilter = document.getElementById("filterStatus");
    const rows = document.querySelectorAll(".kader-row");

    if (searchInput && statusFilter) {
        function filterTable() {
            const keyword = searchInput.value.toLowerCase();
            const status = statusFilter.value.toLowerCase();

            rows.forEach((row) => {
                const text = row.textContent.toLowerCase();
                const rowStatus = row.getAttribute("data-status").toLowerCase();
                const matchKeyword = text.includes(keyword);
                const matchStatus = status === "" || rowStatus === status;

                row.style.display = matchKeyword && matchStatus ? "" : "none";
            });
        }

        searchInput.addEventListener("keyup", filterTable);
        statusFilter.addEventListener("change", filterTable);
    }
});
