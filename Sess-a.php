<?php session_start();?>
<html>
	<head>
		<title>PHP Session Test</title>
		</head>
	<body>
		<?php
			$x = 2;
			$_SESSION['x']=$x;
			?>
		<p>Nilai Variabel $x adalah: <?php echo $x; ?></p>
		<p>Nilai Variabel $_SESSION adalah: <?php echo $_SESSION['x'];?></p>
	</body>
</html>	