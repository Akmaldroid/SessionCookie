<?php session_start();?>
<html>
	<head>
		<title> PHP Session Test B </title>
		</head>
	<body>
		Nilai Variabel $x dalam session adalah : <?php echo $_SESSION['x'];session_destroy();?>
	</body>
</html>