<?php
$conn=mysqli_connect("localhost","root","","inotes_app");
if(!$conn){
	die("connection failed");
}
else{

}
if(isset($_POST['submit'])){
$notetitle=$_POST['note_title'];
$notedes=$_POST['note_description'];
$date=$_POST['note_date'];
$sql="INSERT INTO `inotes_table`(TITLE,DESCRIPTION,DATE_TIME) Values('$notetitle','$notedes','$date')";
$result=mysqli_query($conn,$sql);
if(!$result){
	die("query failed");
}
else{
	header("location:home.php?addnote_msg=your Note has been successfully added");
	exit();
}
}

?>