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
	  <h1 align="center">TAMBAH</h1>
	</div>
	<div class="container mt-3">
		<form action="simpan.php" method="post" enctype="multipart/form-data">
		  <div class="mb-3 mt-3">
			<label for="id" class="form-label">ID :</label>
			<input type="text" class="form-control" id="id" placeholder="Masukan ID" name="id">
		  </div>
		  <div class="mb-3">
			<label for="judul_buku" class="form-label">Judul Buku :</label>
			<input type="text" class="form-control" id="judul_buku" placeholder="Masukan Judul Buku" name="judul_buku" required>
		  </div>
		  <div class="mb-3 mt-3">
			<label for="penulis" class="form-label">Penulis :</label>
			<input type="text" class="form-control" id="penulis" placeholder="Masukan Penulis" name="penulis" required>
		  </div>
		  <div class="mb-3">
			<label for="penerbit" class="form-label">Penerbit :</label>
			<input type="text" class="form-control" id="penerbit" placeholder="Masukan Penerbit" name="penerbit" required>
		  </div>
		  <div class="mb-3 mt-3">
			<label for="tahun_terbit" class="form-label">Tahun Terbit :</label>
			<input type="text" class="form-control" id="tahun_terbit" placeholder="Masukan Tahun Terbit" name="tahun_terbit" required>
		  </div>
		  <div class="mb-3">
			<label for="sinopsis">Sinopsis :</label>
			<textarea class="form-control" rows="5" id="sinopsis" name="sinopsis" required></textarea> 
		  </div>
		  <button type="submit" class="btn btn-primary">Tambah</button>
		  <button type="reset" class="btn btn-danger">Reset</button>
		</form> 
	</div>
	<div class="mt-5 p-4 bg-dark text-white text-center">
	  <p>2025</p>
	</div>
  </body>
</html>