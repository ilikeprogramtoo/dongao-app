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
	$parm=$_GET['type'];
	if($parm==1)
	{
		$sql1 = "select uuid,app,trans_num,title,pubtime,datasource,pictures from app,app_picture where app._id=app_picture._id ";
		$sql2 = "select webnew.uuid,trans_num,site,pubtime,title,datasource,pictures from webnew,webnew_picture where webnew.uuid=webnew_picture.uuid";
		$sql3 = "select uuid,source_url,pubtime,datasource,content,share_num,pictures from facebook";
		$sql4 = "select uuid,datasource,pubtime,content,share_num,pictures from microblog";
		$sql5 = "select uuid,pubtime,datasource,source_url,content,share_num,cover from shortvideo";
		$sql6 = "select twitter.uuid,datasource,pubtime,title,source_url,share_num,pictures from twitter,twitter_picture where twitter.uuid=twitter_picture.uuid";
		$sql7 = "select weichat.uuid,datasource,title,pubtime,trans_num,pictures from weichat,weichat_picture where weichat.uuid=weichat_picture.uuid";
		$sql8 = "select enewspaper.uuid,datasource,title,pubtime,site,trans_num,pictures from enewspaper,enewspaper_picture where enewspaper.uuid=enewspaper_picture.uuid";
		$result1 = mysqli_query($conn, $sql1);
		$result2 = mysqli_query($conn, $sql2);
		$result3 = mysqli_query($conn, $sql3);
		$result4 = mysqli_query($conn, $sql4);
		$result5 = mysqli_query($conn, $sql5);
		$result6 = mysqli_query($conn, $sql6);
		$result7 = mysqli_query($conn, $sql7);
		$result8 = mysqli_query($conn, $sql8);
		$arr=array();//开始转换
		while ($row = mysqli_fetch_array($result1)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "app"=>$row["app"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
			"pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
			echo 1;
			echo $row;
		}
		while ($row = mysqli_fetch_array($result2)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "site"=>$row["site"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result3)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result4)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result5)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"cover"=>$row["cover"]
		    );
		}
		while ($row = mysqli_fetch_array($result6)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result7)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result8)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "site"=>$row["site"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
	}
	else if($parm==2)
	{
		$sql1 = "select uuid,app,trans_num,title,pubtime,datasource,pictures from app,app_picture where app._id=app_picture._id ";
		$sql2 = "select webnew.uuid,trans_num,site,pubtime,title,datasource,pictures from webnew,webnew_picture where webnew.uuid=webnew_picture.uuid";
		$sql3 = "select uuid,source_url,pubtime,datasource,content,share_num,pictures from facebook";
		$sql4 = "select uuid,datasource,pubtime,content,share_num,pictures from microblog";
		$sql5 = "select uuid,pubtime,datasource,source_url,content,share_num,cover from shortvideo";
		$sql6 = "select twitter.uuid,datasource,pubtime,title,source_url,share_num,pictures from twitter,twitter_picture where twitter.uuid=twitter_picture.uuid";
		$sql7 = "select weichat.uuid,datasource,title,pubtime,trans_num,pictures from weichat,weichat_picture where weichat.uuid=weichat_picture.uuid";
		$sql8 = "select enewspaper.uuid,datasource,title,pubtime,site,trans_num,pictures from enewspaper,enewspaper_picture where enewspaper.uuid=enewspaper_picture.uuid";
		$result1 = mysqli_query($conn, $sql1);
		$result2 = mysqli_query($conn, $sql2);
		$result3 = mysqli_query($conn, $sql3);
		$result4 = mysqli_query($conn, $sql4);
		$result5 = mysqli_query($conn, $sql5);
		$result6 = mysqli_query($conn, $sql6);
		$result7 = mysqli_query($conn, $sql7);
		$result8 = mysqli_query($conn, $sql8);
		$arr=array();//开始转换
		while ($row = mysqli_fetch_array($result1)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "app"=>$row["app"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
			"pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result2)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "site"=>$row["site"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result3)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result4)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result5)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"cover"=>$row["cover"]
		    );
		}
		while ($row = mysqli_fetch_array($result6)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result7)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result8)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "site"=>$row["site"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
	}
	else if($parm==3)
	{
		$sql1 = "select uuid,app,trans_num,title,pubtime,datasource,pictures from app,app_picture where app._id=app_picture._id ";
		$sql2 = "select webnew.uuid,trans_num,site,pubtime,title,datasource,pictures from webnew,webnew_picture where webnew.uuid=webnew_picture.uuid";
		$sql3 = "select uuid,source_url,pubtime,datasource,content,share_num,pictures from facebook";
		$sql4 = "select uuid,datasource,pubtime,content,share_num,pictures from microblog";
		$sql5 = "select uuid,pubtime,datasource,source_url,content,share_num,cover from shortvideo";
		$sql6 = "select twitter.uuid,datasource,pubtime,title,source_url,share_num,pictures from twitter,twitter_picture where twitter.uuid=twitter_picture.uuid";
		$sql7 = "select weichat.uuid,datasource,title,pubtime,trans_num,pictures from weichat,weichat_picture where weichat.uuid=weichat_picture.uuid";
		$sql8 = "select enewspaper.uuid,datasource,title,pubtime,site,trans_num,pictures from enewspaper,enewspaper_picture where enewspaper.uuid=enewspaper_picture.uuid";
		$result1 = mysqli_query($conn, $sql1);
		$result2 = mysqli_query($conn, $sql2);
		$result3 = mysqli_query($conn, $sql3);
		$result4 = mysqli_query($conn, $sql4);
		$result5 = mysqli_query($conn, $sql5);
		$result6 = mysqli_query($conn, $sql6);
		$result7 = mysqli_query($conn, $sql7);
		$result8 = mysqli_query($conn, $sql8);
		$arr=array();//开始转换
		while ($row = mysqli_fetch_array($result1)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "app"=>$row["app"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
			"pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result2)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "site"=>$row["site"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result3)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result4)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result5)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"cover"=>$row["cover"]
		    );
		}
		while ($row = mysqli_fetch_array($result6)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result7)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result8)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "site"=>$row["site"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
	}
	else if($parm==4)
	{
		$sql1 = "select uuid,app,trans_num,title,pubtime,datasource,pictures from app,app_picture where app._id=app_picture._id ";
		$sql2 = "select webnew.uuid,trans_num,site,pubtime,title,datasource,pictures from webnew,webnew_picture where webnew.uuid=webnew_picture.uuid";
		$sql3 = "select uuid,source_url,pubtime,datasource,content,share_num,pictures from facebook";
		$sql4 = "select uuid,datasource,pubtime,content,share_num,pictures from microblog";
		$sql5 = "select uuid,pubtime,datasource,source_url,content,share_num,cover from shortvideo";
		$sql6 = "select twitter.uuid,datasource,pubtime,title,source_url,share_num,pictures from twitter,twitter_picture where twitter.uuid=twitter_picture.uuid";
		$sql7 = "select weichat.uuid,datasource,title,pubtime,trans_num,pictures from weichat,weichat_picture where weichat.uuid=weichat_picture.uuid";
		$sql8 = "select enewspaper.uuid,datasource,title,pubtime,site,trans_num,pictures from enewspaper,enewspaper_picture where enewspaper.uuid=enewspaper_picture.uuid";
		$result1 = mysqli_query($conn, $sql1);
		$result2 = mysqli_query($conn, $sql2);
		$result3 = mysqli_query($conn, $sql3);
		$result4 = mysqli_query($conn, $sql4);
		$result5 = mysqli_query($conn, $sql5);
		$result6 = mysqli_query($conn, $sql6);
		$result7 = mysqli_query($conn, $sql7);
		$result8 = mysqli_query($conn, $sql8);
		$arr=array();//开始转换
		while ($row = mysqli_fetch_array($result1)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "app"=>$row["app"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
			"pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result2)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "site"=>$row["site"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result3)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result4)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result5)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "content"=>$row["content"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"cover"=>$row["cover"]
		    );
		}
		while ($row = mysqli_fetch_array($result6)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "source_url"=>$row["source_url"],
		    "share_num"=>$row["share_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result7)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
		while ($row = mysqli_fetch_array($result8)) {
		    $arr[] =array(
		    "uuid"=>$row["uuid"],
		    "site"=>$row["site"],
		    "trans_num"=>$row["trans_num"],
		    "title"=>$row["title"],
		    "datasource"=>$row["datasource"],
		    "pubtime"=>$row["pubtime"],
			"pictures"=>$row["pictures"]
		    );
		}
	}
	echo json_encode($arr);
	mysqli_close($conn);
	exit();
?>
