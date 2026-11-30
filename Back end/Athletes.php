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
	$parm=$_GET['name'];
	$parm1=$_GET['select'];
	if($parm1=='国籍')
	  $sql = "SELECT * FROM `运动员` where `国籍` like '%$parm%'";
	else if($parm1=='姓名')
	  $sql = "SELECT * FROM `运动员` where `姓名` like '%$parm%'";
	else if($parm1==null)
	  $sql = "SELECT * FROM `运动员` ORDER BY `国籍`='中国' DESC ";
	$result = mysqli_query($conn, $sql);
	if (!$result) {
	    printf("Error: %s\n", mysqli_error($conn));
	    exit();
	}
	$arr=array();//开始转换
	while ($row = mysqli_fetch_array($result)) {
	    $arr[] = $row;
	    }
	echo json_encode($arr);
	mysqli_close($conn);
	exit();
?>
