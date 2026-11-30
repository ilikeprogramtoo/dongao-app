<?php  
	$servername = "localhost";
	$username = "root";
	$password = "root";
	$dbname = "dongao";
	 
	// 创建连接
	$conn = mysqli_connect($servername, $username, $password, $dbname);
	// Check connection
	if (!$conn) {
	    die("连接失败: " . mysqli_connect_error());
	}
	$parm=$_GET['id'];
	$sql = "SELECT `吉祥物图片`
	FROM `冬奥会届数` 
	where `冬奥会届数`='$parm'";
	$result = mysqli_query($conn, $sql);
	if (!$result) {
	    printf("Error: %s\n", mysqli_error($conn));
	    exit();
	}
	$row = mysqli_fetch_array($result);
    header("Content-type: image/jpeg");
    echo $row["吉祥物图片"];
	mysqli_close($conn);
	exit();
?>
