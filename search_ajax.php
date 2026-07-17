<?php
include "koneksi.php";

if(!isset($_GET['q'])) exit;

// Menggunakan $conn sesuai dengan isi file koneksi.php kamu
$q = mysqli_real_escape_string($conn, $_GET['q']);

$query = "
    SELECT * FROM barang14
    WHERE nmbrg LIKE '%$q%'
    OR deskripsi LIKE '%$q%'
    OR kdbrg LIKE '%$q%'
    LIMIT 6
";

// Jalankan query menggunakan $conn
$sql = mysqli_query($conn, $query);

if (!$sql) {
    echo "<div style='padding:15px; color:red;'>Error Query: " . mysqli_error($conn) . "</div>";
    exit;
}

if(mysqli_num_rows($sql) == 0){
    echo "<div style='padding:15px'>Produk tidak ditemukan</div>";
    exit;
}

while($row = mysqli_fetch_assoc($sql)){
?>
<a href="TRANSAKSI/detail_barang.php?idbrg=<?= $row['idbrg'] ?>" style="text-decoration:none;color:#000">
    <div class="search-item">
        <img src="ADMIN/GAMBAR/<?= htmlspecialchars($row['gambar']) ?>">
        <div class="search-info">
            <h4><?= htmlspecialchars($row['nmbrg']) ?></h4>
            <p>Rp<?= number_format($row['hrgbrg'],0,',','.') ?></p>
        </div>
    </div>
</a>
<?php } ?>