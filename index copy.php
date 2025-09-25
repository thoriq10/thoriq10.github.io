<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pencapaian Karyawan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background:#f8f9fa; }
        .container { max-width:1000px; margin:0 auto; background:white; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08); }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        table, th, td { border: 1px solid #dee2e6; padding: 8px; text-align:left; }
        th { background: #e9ecef; }
        .low { background-color: #ffe5e5; }
        h2 { margin-top:0; }
        .chart-wrap { width:100%; margin-top: 20px; }
    </style>
</head>
<body>
<div class="container">
<h2>Tabel Pencapaian Karyawan</h2>
<p>Data diurutkan berdasarkan persentase pencapaian tertinggi.</p>

<?php
// Ambil data dan urutkan berdasarkan persen (desc)
$q = "SELECT *, (output/target)*100 AS persen FROM karyawan ORDER BY persen DESC";
$res = mysqli_query($conn, $q);

$labels = [];
$data = [];
$rows = [];
$no = 1;
while ($r = mysqli_fetch_assoc($res)) {
    $persen = round($r['persen'], 2);
    $rows[] = [
        'no' => $no++,
        'nama' => $r['nama'],
        'target' => $r['target'],
        'output' => $r['output'],
        'persen' => $persen
    ];
    $labels[] = $r['nama'];
    $data[] = $persen;
}
?>

<table>
    <tr>
        <th>No</th><th>Nama</th><th>Target</th><th>Output</th><th>Pencapaian (%)</th>
    </tr>
    <?php foreach ($rows as $row): 
        $cls = ($row['persen'] <= 50) ? 'low' : '';
    ?>
    <tr class="<?php echo $cls; ?>">
        <td><?php echo $row['no']; ?></td>
        <td><?php echo htmlspecialchars($row['nama']); ?></td>
        <td><?php echo number_format($row['target']); ?></td>
        <td><?php echo number_format($row['output']); ?></td>
        <td><?php echo $row['persen']; ?>%</td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="chart-wrap">
    <canvas id="myChart" width="800" height="300"></canvas>
</div>

<script>
const labels = <?php echo json_encode($labels); ?>;
const data = <?php echo json_encode($data); ?>;

const ctx = document.getElementById('myChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Persentase Pencapaian (%)',
            data: data,
            borderWidth: 1,
            backgroundColor: 'rgba(75, 192, 192, 0.6)'
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                max: 150
            }
        }
    }
});
</script>

<hr>
<p>Untuk mengirim notifikasi email untuk karyawan yang ≤ 50% buka <code>notifikasi.php</code> (jalankan melalui command line / cron).</p>

</div>
</body>
</html>
