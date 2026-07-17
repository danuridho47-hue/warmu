<html>
<head>
    <title>Dashboard Transaksi</title>

    <style>
        *{box-sizing:border-box;font-family:Arial, Helvetica, sans-serif;}

        body{
            margin:0;
            background:#f4f6fb;
            color:#1f2937;
        }

        .header{
            background:#fff;
            padding:18px 30px;
            border-bottom:1px solid #e5e7eb;
        }

        .header h2{
            margin:0;
            color:#4f46e5;
        }

        .content{
            padding:30px;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:25px;
        }

        .stat-card{
            background:#fff;
            padding:20px;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        .stat-title{
            font-size:13px;
            color:#6b7280;
        }

        .stat-value{
            font-size:22px;
            font-weight:bold;
            margin-top:5px;
        }

        .blue{color:#4f46e5;}
        .green{color:#16a34a;}
        .purple{color:#7c3aed;}

        .header-buttons{
            text-align:right;
            margin-bottom:15px;
        }

        .header-buttons button{
            background:#4f46e5;
            color:#fff;
            border:none;
            padding:8px 14px;
            border-radius:8px;
            cursor:pointer;
            margin-left:6px;
        }

        .card{
            background:#fff;
            border-radius:12px;
            padding:20px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        thead{
            background:#6366f1;
            color:#fff;
        }

        th, td{
            padding:12px;
            font-size:14px;
            text-align:center;
        }

        tbody tr{
            border-bottom:1px solid #e5e7eb;
        }

        tbody tr:hover{
            background:#f9fafb;
        }

        .badge{
            background:#e0e7ff;
            color:#4338ca;
            padding:4px 8px;
            border-radius:6px;
            font-size:12px;
            font-weight:bold;
        }

        .total{
            color:#16a34a;
            font-weight:bold;
        }

        .aksi-btn{
            border:none;
            padding:6px 10px;
            border-radius:6px;
            cursor:pointer;
            font-size:13px;
            margin:2px;
        }

        .btn-cetak{
            background:#22c55e;
            color:#fff;
        }

        .btn-hapus{
            background:#ef4444;
            color:#fff;
        }

        .footer{
            margin-top:15px;
            text-align:center;
            color:#374151;
        }
    </style>
</head>

<body>

<?php
include "../koneksi.php";

/* STATISTIK */
$q_transaksi = mysqli_query($conn, "SELECT COUNT(*) AS total_transaksi FROM transaksi69");
$d_transaksi = mysqli_fetch_assoc($q_transaksi);

$q_pendapatan = mysqli_query($conn, "SELECT SUM(total) AS total_pendapatan FROM transaksi69");
$d_pendapatan = mysqli_fetch_assoc($q_pendapatan);

$q_barang = mysqli_query($conn, "SELECT SUM(jmlbeli) AS total_barang FROM transaksi69");
$d_barang = mysqli_fetch_assoc($q_barang);
?>

<div class="header">
    <h2>Dashboard Transaksi</h2>
</div>

<div class="content">

    <!-- STAT -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-title">Total Transaksi</div>
            <div class="stat-value blue"><?= $d_transaksi['total_transaksi']; ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Total Pendapatan</div>
            <div class="stat-value green">
                Rp <?= number_format($d_pendapatan['total_pendapatan'],0,',','.'); ?>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Total Barang Terjual</div>
            <div class="stat-value purple"><?= $d_barang['total_barang']; ?></div>
        </div>
    </div>

    <div class="header-buttons">
        <a href="/danu69/admin/index.php"><button>Data Barang</button></a>
        <a href="/danu69/admin/data_user.php"><button>Data User</button></a>
    </div>

    <!-- RIWAYAT -->
    <div class="card">
        <strong>Riwayat Transaksi</strong>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $sqln = mysqli_query($conn, "
                SELECT t.idtrans,t.tgltrans,t.nama,t.alamat,t.nohp,
                       t.jmlbeli,t.total,t.bayar,b.nmbrg
                FROM transaksi69 t
                INNER JOIN transaksi_detail69 d ON t.idtrans = d.idtrans
                INNER JOIN barang69 b ON d.idbrg = b.idbrg
                ORDER BY t.tgltrans DESC
            ");

            $no = 1;
            while($rn = mysqli_fetch_assoc($sqln)){
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $rn['idtrans']; ?></td>
                    <td><?= $rn['tgltrans']; ?></td>
                    <td><?= $rn['nmbrg']; ?></td>
                    <td><?= $rn['nama']; ?></td>
                    <td><?= $rn['alamat']; ?></td>
                    <td><?= $rn['nohp']; ?></td>
                    <td><span class="badge"><?= $rn['jmlbeli']; ?>x</span></td>
                    <td class="total">Rp <?= number_format($rn['total'],0,',','.'); ?></td>
                    <td>Rp <?= number_format($rn['bayar'],0,',','.'); ?></td>
                    <td>
                        <a href="../TRANSAKSI/transaksi_cetak.php?id=<?= $rn['idtrans']; ?>" target="_blank">
                            <button class="aksi-btn btn-cetak">Cetak</button>
                        </a>

                        <a href="../TRANSAKSI/transaksi-hapus.php?idk=<?= $rn['idtrans']; ?>&from=admin"
                           onclick="return confirm('Yakin hapus transaksi ini?')">
                            <button class="aksi-btn btn-hapus">Hapus</button>
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        Total Transaksi: <strong><?= mysqli_num_rows($sqln); ?></strong>
    </div>

</div>

</body>
</html>
