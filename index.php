<!DOCTYPE html>
<html>
<head>
	<title>PHP + MySQL: Cara Menampilkan Data ke Web</title>
	<link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>
<body>
	<div class="container">
	  <div class="col-md-12 row justify-content-center">
	  	<div class="col-md-8 mt-5">
	  		<div class="col-md-12 mt-5 text-center">
	  			<h3>PHP + MySQL : Cara Menampilkan Data ke Web</h3>
	  			By : <a href="https://www.rullystudio.web.id">Rully Studio</a>
	  		</div>
	  		<div class="col-md-12 mt-3 p-5 h5">
	  			
				<table class="table table-bordered">
					
					<tr>
						<td style="width:2%;">
							Nama
						</td>
						<td >
							Email
						</td>
					</tr>

				  	<?php 
				  		include "koneksi.php" ;
				  		$no = 1 ;
				  		$data = mysqli_query($koneksi, 
				  							  "SELECT * FROM user ORDER BY id DESC"
				  							) ;
				  		while($row = mysqli_fetch_array($data))
				  		{
				  	?>
					<tr>
						<td>
							<?php echo $row['nama'] ; ?>
						</td>
						<td>
							<?php echo $row['email'] ; ?>
						</td>
					</tr>
				    <?php } ?>
				</table>
				
	  		</div>
	  	</div>
	  </div>
	</div>
</body>
</html>
