<?php
require_once __DIR__ . '/../vendor/autoload.php';
require '../koneksi2.php';

$query = mysqli_query($conn, "SELECT * FROM siswa2");
$no = 1;

$html = '
<h2 style="text-align:center;">Daftar Siswa</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>No</th>
    <th>NISN</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Jurusan</th>
    <th>Foto</th>
</tr>';

while ($data = mysqli_fetch_assoc($query)) {
    $html .= '
    <tr>
        <td>' . $no++ . '</td>
        <td>' . $data['NISN'] . '</td>
        <td>' . $data['NAMA'] . '</td>
        <td>' . $data['EMAIL'] . '</td>
        <td>' . $data['JURUSAN'] . '</td>
        <td><img src="uploads/'. $data['GAMBAR'] .'" height="80px"></td>
    </tr>';
}

$html .= '</table>';

$mpdf = new \Mpdf\Mpdf();
$mpdf->WriteHTML($html);
$mpdf->Output('daftar-siswa.pdf', 'I');
