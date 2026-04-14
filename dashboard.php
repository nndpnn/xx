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
	  <h1 align="center">DATA</h1>
	</div>
	<div class="container mt-3">
	
		<form action="dashboard.php" method="GET" class="">
		  <div class="input-group mb-3">
			<input type="text" class="form-control" name="kata_cari" placeholder="Search">
			<button class="btn btn-primary btn-block" type="submit">Cari</button>
		  </div>
		</form>
		<BR>
		<table border=1 width="90%" align="center" class="table table-striped">
		  <thead align="center">
			<tr>
			  <th>Id</th>
			  <th>Judul Buku</th>
			  <th>Penulis</th>
			  <th>Penerbit</th>
			  <th>Tahun Terbit</th>
			  <th>Sinopsis</th>
			  <th>Aksi</th>
			</tr>
		  </thead>
		  <tbody>
			<?php
				include('koneksi.php');
					if(isset($_GET['kata_cari'])) {
						$kata_cari = $_GET['kata_cari'];
						$query = "SELECT * FROM tb_buku WHERE judul_buku like '%".$kata_cari."%' ORDER BY id ASC";
					} else {
						$query = "SELECT * FROM tb_buku ORDER BY id ASC";
					}
						
					$result = mysqli_query($koneksi, $query);

					if(!$result) {
						die("Query Error : ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
					}
					while ($data = mysqli_fetch_assoc($result)) {
				?>
				<tr>
				  <td><?php echo $data['id']; ?></td>
				  <td><?php echo $data['judul_buku']; ?></td>
				  <td><?php echo $data['penulis']; ?></td>
				  <td><?php echo $data['penerbit']; ?></td>
				  <td><?php echo $data['tahun_terbit']; ?></td>
				  <td><?php echo $data['sinopsis']; ?></td>
				  <td><?php echo '
					  <a href="edit.php?id='.$data['id'].'" class="btn btn-warning">Edit</a>
					  <a href="delete.php?id='.$data['id'].'" class="btn btn-danger" onclick="return confirm(\'Yakin ingin menghapus data ini?\')">Hapus</a>
					  ';?>
					</td>
				</tr>
				<?php
				  }
				?>
		  </tbody>
		</table>
		<div class="d-grid">
		  <a href="tambah.php" type="button" class="btn btn-primary btn-block">+ Tambah Koleksi Buku</a>
		</div> 
	</div>
	<div class="mt-5 p-4 bg-dark text-white text-center">
	  <p>2025</p>
	</div>
  </body>
</html>