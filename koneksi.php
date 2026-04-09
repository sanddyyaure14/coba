<?php
function connect(){
$host = "localhost";
$port = "5432";
$dbname = "kuliah_pemweb";
$user = "postgres";
$password = "1234";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if(!$conn){
    echo "Koneksi ke PostgreSQL gagal";
} else {
    //echo "Koneksi berhasil";
    return $conn;
} 
}


//$query = 'SELECT * FROM peserta';
//$result = pg_exec($conn, $query);

//while ($row = pg_fetch_assoc(result)){
//echo $row["nama"];
//}

?>