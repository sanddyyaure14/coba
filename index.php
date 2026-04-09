<!DOCTYPE html>
<html>
<head>
<title>Formulir Pendaftaran Siswa (Session)</title>
<link rel="stylesheet" href="index.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<?php include "koneksi.php"; ?>
</head>

<body>

<?php

$conn = connect();

if (isset($_POST['update_submit'])) {

$id = $_POST['id'];

$cek = pg_query($conn, "SELECT foto FROM peserta WHERE id = $id");
$data_lama = pg_fetch_assoc($cek);
$foto = $data_lama['foto'];

if (!empty($_FILES['foto']['name'])) {

$folder = "uploads/";

if ($foto != "" && file_exists($folder . $foto)) {
unlink($folder . $foto);
}

$foto = time() . "_" . $_FILES['foto']['name'];
move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $foto);
}

$kabko = $_POST["kabko"] != "" ? $_POST["kabko"] : NULL;

$user_data = [
'nama' => $_POST["nama"],
'tempatlahir' => $_POST["tempat"],
'tanggallahir' => $_POST["tanggal"],
'agama' => $_POST["agama"],
'alamat' => $_POST["alamat"],
'telepon' => $_POST["telp"],
'jk' => $_POST["jeniskelamin"],
'hobi' => $_POST["hobi"],
'id_provinsi' => $_POST["provinsi"],
'kabko_id' => $kabko,
'foto' => $foto,
'cita' => $_POST['cita']
];

$set_parts = [];

foreach ($user_data as $col => $val) {

if ($val === NULL) {
$set_parts[] = "$col = NULL";
} else {
$set_parts[] = "$col = '" . pg_escape_string($val) . "'";
}

}

$set_query = implode(", ", $set_parts);
$query = "UPDATE peserta SET $set_query WHERE id = $id";

$res = pg_query($conn, $query);

if ($res) {
header("Location: index.php");
exit;
}
}

if (isset($_POST["submit"])) {

$foto = "";

if (!empty($_FILES['foto']['name'])) {

$folder = "uploads/";
$foto = time() . "_" . $_FILES['foto']['name'];

move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $foto);
}

$kabko = $_POST["kabko"] != "" ? $_POST["kabko"] : NULL;

$user_data = [
'nama' => $_POST["nama"],
'tempatlahir' => $_POST["tempat"],
'tanggallahir' => $_POST["tanggal"],
'agama' => $_POST["agama"],
'alamat' => $_POST["alamat"],
'telepon' => $_POST["telp"],
'jk' => $_POST["jeniskelamin"],
'hobi' => $_POST["hobi"],
'id_provinsi' => $_POST["provinsi"],
'kabko_id' => $kabko,
'foto' => $foto,
'cita' => $_POST['cita']
];

$result = pg_insert($conn, 'peserta', $user_data);

if ($result) {
header("Location: index.php");
exit;
} else {
echo "Error inserting data: " . pg_last_error($conn);
}
}

if (isset($_GET['reset'])) {

pg_query($conn, "DELETE FROM peserta");

header("Location: index.php");
exit;
}

if (isset($_GET['hapus'])) {

$id = $_GET['hapus'];

$cek = pg_query($conn, "SELECT foto FROM peserta WHERE id = $id");
$data = pg_fetch_assoc($cek);

if ($data && $data['foto'] != "") {
unlink("uploads/" . $data['foto']);
}

pg_query($conn, "DELETE FROM peserta WHERE id = $id");

header("Location: index.php");
exit;
}

$update_data = null;

if (isset($_GET['update'])) {

$id = $_GET['update'];

$result = pg_query($conn, "SELECT * FROM peserta WHERE id = $id");
$update_data = pg_fetch_assoc($result);
}

?>

<div class="container">

<h1>Formulir Pendaftaran Siswa</h1>

<a href="?reset=1" class="reset-btn" onclick="return confirm('Hapus semua data ?')">
Reset Data
</a> 

<hr>

<form method="POST" enctype="multipart/form-data">

<?php if ($update_data): ?>
<input type="hidden" name="id" value="<?php echo $update_data['id']; ?>">
<?php endif; ?>

<div class="form-group">
Nama Calon Siswa :
<input type="text" name="nama" required
value="<?php echo $update_data['nama'] ?? ''; ?>">
</div>

<div class="form-group">
Tempat / Tanggal Lahir :
<input type="text" name="tempat" placeholder="Tempat" required
value="<?php echo $update_data['tempatlahir'] ?? ''; ?>">

<input type="date" name="tanggal" required
value="<?php echo $update_data['tanggallahir'] ?? ''; ?>">
</div>

<div class="form-group">
Agama :
<select name="agama">

<?php
$agama_list = ['Islam','Kristen','Hindu','Budha','Katolik','Konghucu'];

$selected_default = (!$update_data) ? 'selected' : '';

echo "<option value='' disabled $selected_default>-- Pilih Agama --</option>";

foreach($agama_list as $a){

$sel = ($update_data && $update_data['agama']==$a) ? 'selected' : '';
echo "<option value='$a' $sel>$a</option>";

}
?>

</select>
</div>

<div class="form-group">
Alamat :
<input type="text" name="alamat" required
value="<?php echo $update_data['alamat'] ?? ''; ?>">
</div>

<div class="form-group">
Provinsi :
<select name="provinsi" id="provinsi" onchange="loadKabupaten(this.value)" required>

<option value="" disabled selected>-- Pilih Provinsi --</option>

<?php

$res = pg_query($conn,"SELECT * FROM provinsi ORDER BY nama");

while($row = pg_fetch_assoc($res)){

$selected = ($update_data && $update_data['id_provinsi']==$row['id_provinsi']) ? 'selected' : '';

echo "<option value='{$row['id_provinsi']}' $selected>{$row['nama']}</option>";
}

?>

</select>
</div>

<div class="form-group">
Kabupaten / Kota :
<select name="kabko" id="kabko" required>
<option value="">-- Pilih Kabupaten/Kota --</option>
</select>
</div>

<div class="form-group">
No Telp / HP :
<input type="text" name="telp" required
value="<?php echo $update_data['telepon'] ?? ''; ?>">
</div>

<div class="form-group">
Jenis Kelamin :
<input type="radio" name="jeniskelamin" value="1"
<?php echo ($update_data && $update_data['jk']==1)?'checked':''; ?>> Pria

<input type="radio" name="jeniskelamin" value="0"
<?php echo ($update_data && $update_data['jk']==0)?'checked':''; ?>> Wanita
</div>

<div class="form-group">
Hobi :
<input type="text" name="hobi" required
value="<?php echo $update_data['hobi'] ?? ''; ?>">
</div>

<div class="form-group">
Foto :
<input type="file" name="foto">

<div class="form-group">
    Cita: :
    <input type="text" name="cita" required
    value="<?php echo $update_data['cita'] ?? ''; ?>">

<?php if ($update_data && $update_data['foto']) { ?>
<br>
<img src="uploads/<?php echo $update_data['foto']; ?>" width="80">
<?php } ?>
</div>

<input type="submit"
name="<?php echo $update_data ? 'update_submit' : 'submit'; ?>"
value="<?php echo $update_data ? 'Update Data' : 'SUBMIT DATA'; ?>"
class="btn">

</form>

<h2>Data Pendaftaran Siswa</h2>

<table>

<tr>
<th rowspan="2">Nama</th>
<th colspan="2">Lahir</th>
<th rowspan="2">Provinsi</th>
<th rowspan="2">Kabupaten</th>
<th rowspan="2">No Telp</th>
<th rowspan="2">Agama</th>
<th rowspan="2">Alamat</th>
<th rowspan="2">Jenis Kelamin</th>
<th rowspan="2">Hobi</th>
<th rowspan="2">Foto</th>
<th rowspan="2">Aksi</th>
<th rowspan="2">Cita-Cita</th>
</tr>

<tr>
<th>Tempat</th>
<th>Tanggal</th>
</tr>

<?php

$query = "
SELECT
peserta.*,
provinsi.nama AS provinsi,
kabko.nama AS kabko
FROM peserta
LEFT JOIN provinsi
ON peserta.id_provinsi = provinsi.id_provinsi
LEFT JOIN kabko
ON peserta.kabko_id = kabko.id

";

$result = pg_query($conn, $query);

while($row = pg_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['nama']; ?></td>
<td><?php echo $row['tempatlahir']; ?></td>
<td><?php echo $row['tanggallahir']; ?></td>
<td><?php echo $row['provinsi']; ?></td>
<td><?php echo $row['kabko']; ?></td>
<td><?php echo $row['telepon']; ?></td>
<td><?php echo $row['agama']; ?></td>
<td><?php echo $row['alamat']; ?></td>


<td>
<?php echo ($row['jk']==1) ? "Pria" : "Wanita"; ?>
</td>

<td><?php echo $row['hobi']; ?></td>

<td>
<?php if ($row['foto']) { ?>
<img src="uploads/<?php echo $row['foto']; ?>" width="70">
<?php } ?>
</td>

<td>
<a href="?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus data ini?')">🗑️</a>
<a href="?update=<?php echo $row['id']; ?>">✏️</a>
</td>

<td><?php echo $row['cita']; ?></td>

</tr>

<?php } ?>

</table>
  
</div>


<script>
function loadKabupaten(id_provinsi){

if(id_provinsi===""){
$("#kabko").html("<option value=''>-- Pilih Kabupaten/Kota --</option>");
return;
}

$.ajax({
url:"kabko.php",
type:"GET",
data:{
    id_provinsi:id_provinsi,
    selected_kabko:"<?php echo $update_data['kabko_id'] ?? ''; ?>"
},
success:function(response){
$("#kabko").html(response);
}
});
}

$(document).ready(function(){

<?php if($update_data){ ?>

loadKabupaten(<?php echo $update_data['id_provinsi']; ?>);

<?php } ?>
});
</script>

</body>
</html>