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
	$parm1=$_GET['type'];
	if($parm1==1)
	{
		$sql = "SELECT * FROM webnew where title like '%$parm%' order by pubtime DESC" ;
		$sql1 = "SELECT * FROM shortvideo where content like '%$parm%' order by pubtime DESC " ;
		$result = mysqli_query($conn, $sql);
		$result1 = mysqli_query($conn, $sql1);
		$arr=array();//开始转换
		while ($row = mysqli_fetch_array($result)) 
			$arr[] = $row;
	    while ($row = mysqli_fetch_array($result1))
	    {
	        $arr[] =array(
	    	"content"=>$row["content"],
	    	"cover"=>$row["cover"],
	    	"datasource"=>$row["datasource"],
	    	"source_url"=>$row["source_url"],
	    	"pubtime"=>$row["pubtime"]
	    	);
	    }	    
	}   
	else if($parm1==2)
	{
		$sql = "SELECT * FROM webnew where title like '%$parm%' order by pubtime DESC" ;
		$result = mysqli_query($conn, $sql);
	    if (!$result) 
		{
	          printf("Error: %s\n", mysqli_error($conn));
	          exit();
	    }
		$arr=array();//开始转换
        while ($row = mysqli_fetch_array($result)) 
		 	    $arr[] = $row;
	} 
	else if($parm1==3)
	{
		$sql = "SELECT * FROM shortvideo where content like '%$parm%' order by pubtime DESC " ;
		$result = mysqli_query($conn, $sql);
		$arr=array();
		while ($row = mysqli_fetch_array($result)) 
		{
	        $arr[] =array(
			"content"=>$row["content"],
			"cover"=>$row["cover"],
			"datasource"=>$row["datasource"],
			"source_url"=>$row["source_url"],
			"pubtime"=>$row["pubtime"]
			);
	    }
	}
	else if($parm1==4)
	{
		$sql = "SELECT * FROM webnew where title like '%$parm%' order by trans_num DESC,pubtime DESC" ;
		$sql1 = "SELECT * FROM shortvideo where content like '%$parm%' order by share_num DESC,pubtime DESC " ;
		$result = mysqli_query($conn, $sql);
		$result1 = mysqli_query($conn, $sql1);
		$arr=array();//开始转换
		while ($row = mysqli_fetch_array($result)) 
			$arr[] = $row;
		while ($row = mysqli_fetch_array($result1))
		{
		    $arr[] =array(
			"content"=>$row["content"],
			"cover"=>$row["cover"],
			"datasource"=>$row["datasource"],
			"source_url"=>$row["source_url"],
			"pubtime"=>$row["pubtime"],
			"share_num"=>$row["share_num"]
			);
		}
	}
	else if($parm1==5)
	{
		$sql = "SELECT * FROM webnew where title like '%$parm%' order by trans_num DESC,pubtime DESC" ;
		$result = mysqli_query($conn, $sql);
		if (!$result) 
		{
		      printf("Error: %s\n", mysqli_error($conn));
		      exit();
		}
		$arr=array();//开始转换
		while ($row = mysqli_fetch_array($result)) 
		 	    $arr[] = $row;
	}
	else if($parm1==6)
	{
		$sql = "SELECT * FROM shortvideo where content like '%$parm%' order by share_num DESC,pubtime DESC " ;
		$result = mysqli_query($conn, $sql);
		$arr=array();
		while ($row = mysqli_fetch_array($result)) 
		{
	        $arr[] =array(
			"content"=>$row["content"],
			"cover"=>$row["cover"],
			"datasource"=>$row["datasource"],
			"source_url"=>$row["source_url"],
			"pubtime"=>$row["pubtime"]
			);
	    }
	}
	echo json_encode($arr);
	mysqli_close($conn);
	exit();
?>
