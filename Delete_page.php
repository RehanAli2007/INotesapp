<?php include 'database.php';?>
<?php
if(isset($_GET['SNO'])){
$SNO=$_GET['SNO'];
$sql="DELETE FROM `inotes_table` WHERE `S_NO`=$SNO";
$result=mysqli_query($conn,$sql);
if(!$result){
		die("query failed");
}
else{
	header("location:home.php?Delete_msg=Your Note has been Deleted Successfully!");
	exit();
}

}

?>