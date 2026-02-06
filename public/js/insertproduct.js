document.addEventListener("DOMContentLoaded", function () {
    const tableBody = document.getElementById("produkBody");
    const paginate = document.getElementById("paginate");
    const form = document.getElementById("productForm");

    if (!tableBody || !paginate || !form) return;

    function loadAndRenderData() {
        fetch("/api/produk")
            .then(response => {
                if (!response.ok) throw new Error("Gagal memuat data produk");
                return response.json();
            })
            .then(data => {
                console.log("Data produk:", data);
            })
            .catch(error => {
                console.error("Error:", error);
                tableBody.innerHTML = "<tr><td colspan='7'>Gagal memuat data</td></tr>";
            });
    }

    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        const photoInput = document.getElementById('productPhotoInput');
        const finalPhotoData = document.getElementById('finalPhotoData');

        if (photoInput.files.length > 0 && !finalPhotoData.value) {
            alert("Please click 'Confirm Crop' before inserting the data.");
            return;
        }

        const formData = new FormData(form);

        try {
            const response = await fetch("/api/produk", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            const hasil = await response.json();

            if (!response.ok) {
                alert("Gagal: " + (hasil.message || "Server error"));
                return;
            }

            alert(hasil.message);
            form.reset();
            
            document.dispatchEvent(new Event("reset-image-uploader"));

            document.dispatchEvent(new Event("produkUpdated"));

        } catch (error) {
            console.error("Network error:", error);
            alert("Terjadi kesalahan jaringan.");
        }
    });
});
