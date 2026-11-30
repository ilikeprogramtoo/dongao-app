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
	$sql = "SELECT `冬奥会届数`, `举办时间`, `结束时间`, `吉祥物文字`,  `会徽文字`, `场馆`, `举办国家`, `举办城市`, 
	`参赛国数`, `参赛人数`, `开设项目数` 
	FROM `冬奥会届数` 
	where `冬奥会届数`='$parm' ";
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
