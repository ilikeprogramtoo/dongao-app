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
	$sql = "SELECT * 
	        FROM `运动员`,`参加（运-小-冬）`,`所属（运-代-冬）`,`代表团` 
			WHERE `参加（运-小-冬）`.`运动员姓名`=`所属（运-代-冬）`.`运动员姓名` 
			AND `参加（运-小-冬）`.`运动员姓名`= `运动员`.`运动员姓名` 
			AND `代表团`.`代表团名称`=`所属（运-代-冬）`.`代表团名称` 
			AND `运动员`.`序号`=$parm";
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
