<?php
	include('koneksi.php'); 
	$id         	= $_POST['id'];
	$judul_buku     = $_POST['judul_buku'];
	$penulis		= $_POST['penulis']; 
	$penerbit		= $_POST['penerbit'];
	$tahun_terbit	= $_POST['tahun_terbit'];
	$sinopsis		= $_POST['sinopsis'];
				
	$sql = mysqli_query($koneksi, "INSERT INTO tb_buku(id, judul_buku, penulis, penerbit, tahun_terbit, sinopsis) VALUES('$id', '$judul_buku', '$penulis', '$penerbit', '$tahun_terbit', '$sinopsis')") or die(mysqli_error($koneksi));
					
	if($sql)
	  {
		echo '<script>alert("Berhasil menambahkan data."); document.location="dashboard.php";</script>';
	  }
		else
	  {
		echo '<script>alert("Gagal melakukan proses tambah data"); document.location="tambah.php";</script>';
	  }
	?>