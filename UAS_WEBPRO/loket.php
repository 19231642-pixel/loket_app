<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Waterboom Festival</title> 
  <link rel="stylesheet" href="sytle.css"> 
</head>
<body>
  <nav> 
    <div class="wrapper"> 
      <div class="logo"><a href=''>Waterboom Festival</a></div> 
      <div class="menu"> 
        <ul>
          <li><a href="#home">Home</a></li> 
          <li><a href="#lineup">Line Up</a></li>
          <li><a href="#venue">Venue</a></li>
          <li><a href="#partners">Partners</a></li>
          <li><a href="#pesantiket">Pesan Tiket</a></li>
          <li><a href="" class="tbl-biru">Sign Up</a></li> 
        </ul>
       </div>
      </div>
  </nav>
<div class="wrapper">
  
<br> <br> <br>
<section id="home">
<img src="https://www.artandlife.gr/images/480x320/694402.jpg" width="90%"/> 
<div class="kolom">
<p class="deskripsi">Saksikan Waterboom Festival dan Tonton Idola Kamu</p>
<p>Hai chingudeul kenal Waterboom Festival? Jangan ngaku pecinta muasik kalau yeoreobun tidak mengenalnya.</p> 
<p>Waterboom Festival adalah Festival musik terbesar kebanggaan Indonesia. Berdiri sejak tahun 2002 dan bertahan hingga saat ini.</p> 
<h2>18 Juni 2024</h2>
<h2>Beli Tiketnya Sekarang!!!</h2>
<p>Jangan sampai lewatkan serunya berbagai special performance, eksklusif hanya disini.</p>
<p><a href="" class="tbl-pink">Pelajari Lebih Lanjut</a></p>
</div>
</section>


<br> <br>
<section id="lineup">
 <div class="tengah">
 <div class="kolom">
   <h2>Line Up</h2>
   <p>Inilah beberapa artis Korea yang akan menemani kamu dalam konser Soundreanaline Festival. Diantaranya yaitu:</p> </div>
</div>
<br>
<div class="lineup-list">
<div class="kartu-lineup">
<img src="https://lastfm.freetls.fastly.net/i/u/770x0/f53bf0af41f6baeca6a4aa8b5c4a9aae.jpg"/>
<p>EXO</p>
</div>
<div class="kartu-lineup">
<img src="https://static.promediateknologi.id/crop/0x0:0x0/750x500/webp/photo/p1/916/2024/02/16/Picsart_24-02-16_09-18-51-384-1492407712.jpg">
<p>ENHYPEN</p>
</div>
<div class="kartu-lineup">
<img src="https://kpoplife.com/wp-content/uploads/2024/02/treasure-2024-asia-tour.jpg">
<p>TREASURE</p>
</div>
<div class="kartu-lineup">
<img src="https://www.kpopmonster.jp/wp-content/uploads/2022/05/wt.jpg.webp"/>
<p>SEVENTEEN</p>
 </div>
</div>
</div>
   </section>


      <br> <br>
      <section id="venue">
<img src="https://s-light.tiket.photos/t/01E25EBZS3W0FY9GTG6C42E1SE/rsfit1440960gsm/events/2022/08/02/566539a4-f26e-4558-9804-56358750735b-1659440767077-04dd61e5ade8e4d46a40895c46799d1e.jpg" width="70%" />
<div class="kolom">
<h2>VENUE</h2>
<p class="deskripsi">Booking Seat mu Sekarang!!!</p>
<p>Syarat dan Ketentuan:</p>
<p>- Tiket harus ditukarkan H-1 konser akan dilaksanakan.</p>
<p>- Nanti akan mendapatkan gelang konser untuk masuk ke dalam venue.<p>
<p>- Apabila H-1 tidak datang untuk menukarkan tiket, maka akan hangus dan tidak bisa untuk masuk ke dalam venue pada hari konser dimulai<p> 
</div>
</section>


<br> <br>
<section id="partners">
<div class="kolom">
<h2>Media Partners</h2>
<p>Terima kasih kepada beberapa media partner yang telah bekerja sama dengan kami, sehingga acara kami dapat berlangsung dengan lancar</p> 
</div>

<img src="https://pbs.twimg.com/media/DHpKZgbUIAEy0Ci.jpg" width="70%"/> 
</section>
</div>
</body>
</html>
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_projek_uas";   

$koneksi = mysqli_connect($host, $user, $pass, $db);
if(!$koneksi){ 
   die("Gagal Koneksi");
}
$nama_penonton            ="";
$tanggal_lahir            ="";
$jenis_tiket              ="";
$harga_tiket              ="";
$jumlah_tiket             ="";
$total_harga              ="";
$sukses                   ="";
$error                    ="";

if(isset($_GET['op'])){
  $op = $_GET['op'];
}else{
 $op = "";
}
if($op == 'delete'){
    $id = $_GET['id'];
    $sql1 = "delete from tiket_konser where id = '$id'";
    $q1 = mysqli_query($koneksi,$sql1);
    if($q1){
        $sukses = "Berhasil menghapus data";
}else {
}
        $error = "Gagal menghapus data";

}

if($op== 'edit'){
  $id               = $_GET['id'];
  $sql1             = "select * from tiket_konser where id = $id";
  $q1               = mysqli_query($koneksi, $sql1);
  $r1               = mysqli_fetch_array($q1);
  $nama_penonton             = $r1['nama_penonton'];
  $tanggal_lahir             = $r1['tanggal_lahir'];
  $jenis_tiket               = $r1['jenis_tiket'];
  $harga_tiket               = $r1['harga tiket'];
  $jumlah_tiket              = $r1['jumlah_tiket'];
  $total_harga               = $r1['total_harga'];

 if($nama_penonton == ''){
    $error= "Data tidak ditemukan";
 } 

}

if(isset($_POST['simpan'])){ 
  $nama_penonton           = $_POST['nama_penonton'];
  $tanggal_lahir           = $_POST['tanggal_lahir'];
  $jenis_tiket             = $_POST['jenis_tiket'];
  $harga_tiket             = $_POST['harga_tiket'];
  $jumlah_tiket            = $_POST['jumlah_tiket'];
  $total_harga             = $_POST['total_harga'];

  if($nama_penonton && $tanggal_lahir && $jenis_tiket && $harga_tiket && $jumlah_tiket && $total_harga){
      if($op == 'edit'){ 
          $sql1 = "update tiket_konser set nama_penonton = '$nama_penonton',tanggal_lahir='$tanggal_lahir',jenis_tiket='$jenis_tiket',harga_tiket='$harga_tiket',jumlah_tiket='$jumlah_tiket',total_harga='$total_harga'";
          $q1 = mysqli_query($koneksi,$sql1);
          if($q1){
              $sukses = "Data berhasil diupdate";
          }else{
              $error = "Data gagal diupdate";
          }
      }else{ 
          $sql1 = "insert into tiket_konser(nama_penonton,tanggal_lahir,jenis_tiket,harga_tiket,jumlah_tiket,total_harga) values('$nama_penonton','$tanggal_lahir','$jenis_tiket','$harga_tiket','$jumlah_tiket','$total_harga')";
      $q1 = mysqli_query($koneksi,$sql1);
      if($q1){
          $sukses = "Berhasil memasukkan data baru";
      }else{
         
       $error = "Gagal memasukkan data";
      }
      }
  }else{
      $error="Silahkan input semua data";
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Tiket Konser</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <style>
        .mx-auto { width:1000px }
        .card {margin-top: 10px}
    </style>
</head>

<body>
    <br><br><br><br>
    <div class="mx-auto"> 
    <div class="card">
  <div class="card-header">
    Lakukan Pemesanan Tiket Konser Disini
  </div>
  <div class="card-body">
      <?php
        if($error){
            ?>
            <div class="alert alert-danger" role="alert">
  <?php echo $error ?>
</div>
            <?php
            header("refresh:5;url=loket.php");
          }
        ?>
      <?php
      if($sukses){
        ?>
        <div class="alert alert-success" role="alert">
<?php echo $sukses ?>
</div>
<?php
        header("refresh:5;url=loket.php"); 
      }
    ?>
<form action="" method="POST">
<div class="mb-3 row">
<label for="nama" class="col-sm-2 col-form-label">Nama</label>
<div class="col-sm-10">
  <input type="text" class="form-control" id="nama_penonton" name="nama_penonton"value="<?php echo $nama_penonton ?>">
</div>
</div>
<div class="mb-3 row">
<label for="tanggal_lahir" class="col-sm-2 col-form-label">Tanggal Lahir</label>
<div class="col-sm-10">
  <input type="text" class="form-control" id="tanggal_lahir" name="tanggal_lahir"value="<?php echo $tanggal_lahir ?>">
</div>
</div>
<div class="mb-3 row">
<label for="jenis_tiket" class="col-sm-2 col-form-label">Jenis Tiket</label>
<div class="col-sm-10">
  <select class="form-control" name="jenis_tiket" id="jenis_tiket">
      <option value="">- Pilih Jenis Tiket -</option>
      <option value="Pink Soundcheck" <?php if($jenis_tiket == "Pink Soundcheck") echo "selected" ?>>pink Soundcheck</option>
      <option value="Pink" <?php if($jenis_tiket == "Pink") echo "selected" ?>>pink</option>
      <option value="Blue" <?php if($jenis_tiket == "Blue") echo "selected" ?>>Blue</option>
      <option value="Green" <?php if($jenis_tiket == "Green") echo "selected" ?>>Green</option>
      <option value="Purple" <?php if($jenis_tiket == "Purple") echo "selected" ?>>Purple</option>
      <option value="Orange" <?php if($jenis_tiket == "Orange") echo "selected" ?>>Orange</option>
      <option value="Yellow" <?php if($jenis_tiket == "Yellow") echo "selected" ?>>Yellow</option>
      <option value="Gray" <?php if($jenis_tiket == "Gray") echo "selected" ?>>Gray</option>
  </select>
</div>
</div>
<div class="mb-3 row">
<label for="harga_tiket" class="col-sm-2 col-form-label">Harga Tiket</label>
<div class="col-sm-10">
  <input type="text" class="form-control" id="harga_tiket" name="harga_tiket"value="<?php echo $harga_tiket ?>">
</div>
</div>
<div class="mb-3 row">
<label for="jumlah_tiket" class="col-sm-2 col-form-label">Jumlah Tiket</label>
<div class="col-sm-10">
  <input type="text" class="form-control" id="jumlah_tiket" name="jumlah_tiket"value="<?php echo $jumlah_tiket ?>">
</div>
</div>
<div class="mb-3 row">
<label for="total_harga" class="col-sm-2 col-form-label">Total Harga</label>
<div class="col-sm-10">
  <input type="text" class="form-control" id="total_harga" name="total_harga"value="<?php echo $total_harga ?>">
</div>
</div>
<div class="col-12">
  <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary"/>
</div>
</form>
</div>
</div>


<div class="card">
  <div class="card-header text-white bg-black">
    Lihat Data Anda Disini
  </div>
  <div class="card-body">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">nama penonton</th>
                <th scope="col">Tanggal Lahir</th>
                <th scope="col">jenis Tiket</th>
                <th scope="col">Harga Tiket</th>
                <th scope="col">Jumlah Tiket</th>
                <th scope="col">Total Harga</th>
                <th scope="col">Aksi</th>
            </tr>
    </thead>

    <tbody>
                <?php
                $sql2   = "select * from tiket_konser order by id desc";
                $q2     = mysqli_query($koneksi,$sql2);
                $urut   = 1;
                while($r2 = mysqli_fetch_array($q2)){
                    $id                      = $r2['id'];
                    $nama_penonton           = $r2['nama_penonton'];
                    $tanggal_lahir           = $r2['tanggal_lahir'];
                    $jenis_tiket             = $r2['jenis_tiket'];
                    $harga_tiket             = $r2['harga_tiket'];
                    $jumlah_tiket            = $r2['jumlah_tiket'];
                    $total_harga             = $r2['total_harga'];

                    ?>
                    <tr>
                        <th scope="row"><?php echo $urut++ ?></th>
                        <td scope="row"><?php echo $nama_penonton ?></td>
                        <td scope="row"><?php echo $tanggal_lahir ?></td>
                        <td scope="row"><?php echo $jenis_tiket ?></td>
                        <td scope="row"><?php echo $harga_tiket ?></td>
                        <td scope="row"><?php echo $jumlah_tiket ?></td>
                        <td scope="row"><?php echo $total_harga ?></td>
                        <td scope="row">
                        <a href="loket.php?op=edit&id=<?php echo $id?>"><button type="button" class="btn btn-secondary">Edit</button></a>
                            <a href="loket.php?op=delete&id=<?php echo $id?>" onclick="return confirm('Yakin mau hapus data?')"><button type="button" class="btn btn-danger">Delete</button></a>
                        </td>
                    </tr>
                    <?php

                }
                ?>
            </tbody>
    </table>
  </div>
</div>
    </div>
</body>
</html>
