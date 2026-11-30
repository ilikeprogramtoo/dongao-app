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
	$sql = "SELECT `比赛场地图片`
	        FROM `分项目（15）`,`小项目（109）` 
	        WHERE `分项目（15）`.`项目名`=`小项目（109）`.`分项目名` AND `分项目（15）`.`项目序号`=$parm";
	$result = mysqli_query($conn, $sql);
	if (!$result) {
	    printf("Error: %s\n", mysqli_error($conn));
	    exit();
	}
	$row = mysqli_fetch_array($result);
	header("Content-type: image/jpeg");
	echo $row["比赛场地图片"];
	mysqli_close($conn);
	exit();
?>
