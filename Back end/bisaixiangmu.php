<?php  
header("content-Type: text/html; charset=utf-8");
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
	$sql = "SELECT `项目名`, `定义`, `起源与历史`, `比赛场地文字`,  `运动装备文字`, `项目设置`, `比赛规则`,  `奖牌榜文字`, `类别`, `欣赏点`, `冬奥人物故事`,`小项目名`
	        FROM `分项目（15）`,`小项目（109）` 
	        WHERE `分项目（15）`.`项目名`=`小项目（109）`.`分项目名` AND `分项目（15）`.`项目序号`=$parm";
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
