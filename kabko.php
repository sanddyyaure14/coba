<?php
include "koneksi.php";

$conn = connect();

$id_provinsi = $_GET['id_provinsi'];
$selected_kabko = $_GET['selected_kabko'] ?? '';

$query = "SELECT * FROM kabko
        WHERE id_provinsi = $1
        ORDER BY nama";

$result = pg_query_params($conn,$query,array($id_provinsi));

echo "<option value='' disabled selected>-- Pilih Kabupaten/Kota --</option>";

while ($row = pg_fetch_assoc($result)) {

$selected = ($row['id'] == $selected_kabko) ? 'selected' : '';

echo "<option value='".$row['id']."' $selected>".$row['nama']."</option>";

}
?>
