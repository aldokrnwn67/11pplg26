<table border="1" cellspacing="0" cellspading="5px">
    <thead>
        <tr>
            <th>Kode Absen</th>
            <th>Tanggal</th>
            <th>Nis</th>
            <th>Jam masuk</th>
            <th>Jam keluar</th>
        </tr>
    </thead>
    <tbody>

        <?php
        $koneksi = mysqli_connect("localhost", "root", "", "absensi siswa");
        $query = $koneksi->query("SELECT * FROM absensi_siswa");    
        while($data = mysqli_fetch_assoc($query)){

            ?>
<tr>
    
    <td><?= $data["Kode_Absen"] ?></td>
    <td><?= $data["TANGGAL"] ?></td>
    <td><?= $data["NIS"] ?></td>
    <td><?= $data["Jam_Masuk"] ?></td>
    <td><?= $data["Jam_Keluar"] ?></td>
</tr>
<?php } ?>
    
    </tbody>

</table>