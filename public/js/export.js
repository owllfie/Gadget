function exportToExcel() {
    var table = document.getElementById("laporantabel");
    
    var wb = XLSX.utils.table_to_book(table, {sheet: "Sheet1"});
    
    XLSX.writeFile(wb, "laporan_penjualan.xlsx");
}
