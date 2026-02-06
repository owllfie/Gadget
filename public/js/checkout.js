const harga = parseInt(document.getElementById('harga').value);
const jumlahInput = document.getElementById('jumlah');
const totalEl = document.getElementById('total');
const tambahBtn = document.getElementById('tambah');
const kurangBtn = document.getElementById('kurang');

function updateTotal() {
    const jumlah = parseInt(jumlahInput.value);
    const total = harga * jumlah;
    totalEl.textContent = "Rp " + total.toLocaleString('id-ID');
}

tambahBtn.addEventListener('click', () => {
    jumlahInput.value = parseInt(jumlahInput.value) + 1;
    updateTotal();
});

kurangBtn.addEventListener('click', () => {
    if (parseInt(jumlahInput.value) > 1) {
        jumlahInput.value = parseInt(jumlahInput.value) - 1;
        updateTotal();
    }
});
jumlahInput.addEventListener('input', updateTotal);