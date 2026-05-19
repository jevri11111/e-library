<?php

require '../dompdf/autoload.inc.php';

use Dompdf\Dompdf;

include '../config/koneksi.php';

$dompdf = new Dompdf();

$html = '
<style>

body{
    font-family:Arial;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#2563eb;
    color:white;
    padding:10px;
}

table td{
    padding:10px;
    border:1px solid #ddd;
}

</style>

<h2>Data Buku Perpustakaan</h2>

<table>

<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Tahun</th>
    <th>Stok</th>
</tr>
';

$no = 1;

$query = mysqli_query($conn,"SELECT * FROM buku");

while($data = mysqli_fetch_array($query)){

$html .= '

<tr>

    <td>'.$no++.'</td>

    <td>'.$data['judul'].'</td>

    <td>'.$data['penulis'].'</td>

    <td>'.$data['id_kategori'].'</td>

    <td>'.$data['tahun'].'</td>

    <td>'.$data['stok'].'</td>

</tr>

';

}

$html .= '</table>';

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

$dompdf->stream("data-buku.pdf", array("Attachment"=>false));

?>