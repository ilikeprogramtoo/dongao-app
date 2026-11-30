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
	$parm=$_GET['username'];
    $parm1=$_GET['password'];
	$sql = "INSERT INTO `用户` (`id`, `用户名`, `密码`) VALUES (NULL, '$parm', '$parm1') ";
	$result = mysqli_query($conn, $sql);
	if (!$result) {
	    printf("Error: %s\n", mysqli_error($conn));
	    exit();
	}
	$arr=array();//开始转换
	/*while ($row = mysqli_fetch_array($result)) {
	    $arr[] = $row;
	    }*/
	echo json_encode($arr);
	mysqli_close($conn);
	exit();
?>
