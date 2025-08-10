<?php include 'database.php';?>
<?php include 'header_include.php';?>
<?php
if(isset($_GET['SNO'])){
	$SNO=$_GET['SNO'];
$sql="SELECT *FROM `inotes_table` WHERE `S_NO`='$SNO'";
$result=mysqli_query($conn,$sql);
if(!$result){
	die("query failed");
}
else{
$row=mysqli_fetch_assoc($result);
/*print_r($row);*/
}
}
?>
<?php 
if(isset($_POST['Edit'])){
  if(isset($_GET['NEW_SNO'])){
    $NEWSNO=$_GET['NEW_SNO'];
  }
 $notetitle=$_POST['note_title'];
$notedes=$_POST['note_description'];
$date=$_POST['note_date'];
$sql="UPDATE `inotes_table` set `TITLE`='$notetitle', `DESCRIPTION`='$notedes', `DATE_TIME`='$date' WHERE 
`S_NO`='$NEWSNO'";
$result=mysqli_query($conn,$sql);
if(!$result){
  die("query failed".mysqli_error($sql));
}
else{
  header("location:home.php?Edit_msg=Your data has been Successfully updated");
  exit();
}
}
?>



<h3> Edit your Note</h3>
<form action="Edit_page.php?NEW_SNO=<?php echo $SNO;?>" method="POST">
        <div class="mb-3">
          <label for="noteTitle" class="form-label">Note Title</label>
          <input type="text" class="form-control" id="noteTitle" name="note_title" placeholder="Enter note title" required value="<?php echo $row['TITLE'];?>">
        </div>

        <div class="mb-3">
          <label for="noteDescription" class="form-label">Note Description</label>
          <textarea class="form-control" id="noteDescription" name="note_description" rows="4" placeholder="Enter note description"  required> <?php echo $row['DESCRIPTION'];?></textarea>
        </div>

        <div class="mb-3">
          <label for="noteDate" class="form-label">Date</label>
          <input type="datetime-local" class="form-control" id="noteDate" name="note_date" required
          value="<?php echo $row['DATE_TIME'];?>">
        </div>
        <input type="submit" class="btn btn-primary" name="Edit" value="Edit Note">     
    </form>
