<!DOCTYPE html>
<html lang="en">
  <head>
	  <title>JUDUL</title>
	  <meta charset="utf-8">
	  <meta name="viewport" content="width=device-width, initial-scale=1">
	  <link rel="stylesheet" href="css/bootstrap.min.css" />
	  <link rel="stylesheet" href="js/bootstrap.min.css" />
	  <style>
	  .fakeimg {
		height: 200px;
		background: #aaa;
	  }
	  </style>
  </head>
  <body>
	<div class="p-5 bg-primary text-white text-center">
	  <h1>NAMA WEB</h1>
	  <p>Penjelasan</p> 
	</div>
	<div class="container mt-3">
	  <h1 align="center">EDIT</h1>
	</div>
	<div class="container mt-3">
	  <?php
		include('koneksi.php'); 
		$id = $_GET['id'];
		$select = mysqli_query($koneksi, "SELECT * FROM tb_buku WHERE id='$id'") or die(mysqli_error($koneksi));
		$data = mysqli_fetch_assoc($select);
	  ?>
		<form action="update.php" method="post" enctype="multipart/form-data">
		  <div class="mb-3 mt-3">
			<label for="id" class="form-label">ID :</label>
			<input type="text" class="form-control" id="id" placeholder="Masukan ID" name="id" value="<?php echo $data['id']?>" required readonly>
		  </div>
		  <div class="mb-3">
			<label for="judul_buku" class="form-label">Judul Buku :</label>
			<input type="text" class="form-control" id="judul_buku" placeholder="Masukan Judul Buku" name="judul_buku" value="<?php echo $data['judul_buku']?>" required>
		  </div>
		  <div class="mb-3 mt-3">
			<label for="penulis" class="form-label">Penulis :</label>
			<input type="text" class="form-control" id="penulis" placeholder="Masukan Penulis" name="penulis" value="<?php echo $data['penulis']?>" required>
		  </div>
		  <div class="mb-3">
			<label for="penerbit" class="form-label">Penerbit :</label>
			<input type="text" class="form-control" id="penerbit" placeholder="Masukan Penerbit" name="penerbit" value="<?php echo $data['penerbit']?>" required>
		  </div>
		  <div class="mb-3 mt-3">
			<label for="tahun_terbit" class="form-label">Tahun Terbit :</label>
			<input type="text" class="form-control" id="tahun_terbit" placeholder="Masukan Tahun Terbit" name="tahun_terbit" value="<?php echo $data['tahun_terbit']?>" required>
		  </div>
		  <div class="mb-3">
			<label for="sinopsis">Sinopsis :</label>
			<input type="text" class="form-control" id="sinopsis" placeholder="Masukan Sinopsis" name="sinopsis" value="<?php echo $data['sinopsis']?>" required> 
		  </div>
		  <button type="submit" class="btn btn-primary">Edit</button>
		  <button type="reset" class="btn btn-danger">Reset</button>
		</form> 
	</div>
	<div class="mt-5 p-4 bg-dark text-white text-center">
	  <p>2025</p>
	</div>
  </body>
</html>