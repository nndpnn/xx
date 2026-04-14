<?php
	include('koneksi.php');
	$id				=	$_POST['id'];
	$judul_buku		=	$_POST['judul_buku'];
	$penulis		=	$_POST['penulis'];
	$penerbit		=	$_POST['penerbit'];
	$tahun_terbit	=	$_POST['tahun_terbit'];
	$sinopsis		=	$_POST['sinopsis'];
	
	$sql = mysqli_query($koneksi, "UPDATE tb_buku SET id='$id', judul_buku='$judul_buku', penulis='$penulis', penerbit='$penerbit', tahun_terbit='$tahun_terbit', sinopsis='$sinopsis' WHERE id='$id'") or die(mysqli_error($koneksi));
	
	if($sql) //berhasil
	{
		echo '<script>alert("Berhasil mengedit data."); document.location="dashboard.php";</script>';
	}
		else //gagal
	{
		echo '<div class="alert alert-warning">Gagal melakukan proses edit data.</div>';
	}
?>