<?php include 'database.php'?>
<?php include 'header_include.php'; ?>
		<h3 class="form-title">Add a New Note</h3>
      <form action="home.php" method="POST">
        <div class="mb-3">
          <label for="noteTitle" class="form-label">Note Title</label>
          <input type="text" class="form-control" id="noteTitle" name="note_title" placeholder="Enter note title" required>
        </div>

        <div class="mb-3">
          <label for="noteDescription" class="form-label">Note Description</label>
          <textarea class="form-control" id="noteDescription" name="note_description" rows="4" placeholder="Enter note description" required></textarea>
        </div>

        <div class="mb-3">
          <label for="noteDate" class="form-label">Date</label>
          <input type="datetime-local" class="form-control" id="noteDate" name="note_date" required>
        </div>
        <input type="submit" class="btn btn-primary" name="submit" value="Add note">     
    </form>
      <br><br>
	<h2>ALL NOTES</h2>
<table class="table table-hover table-bordered table-striped">
	<tr>
		<th>S.NO</th>
		<th>TITLE</th>
		<th>DESCRIPTION</th>
		<th>DATE</th>
		<th>EDIT</th>
		<th>DELETE</th>
	</tr>
<?php 
$sql="SELECT *FROM `inotes_table`";
$result=mysqli_query($conn,$sql);
$sno=0;
while($row=mysqli_fetch_assoc($result)) {
?>
<tr>
	<td><?php echo $sno=$sno+1;?></td>
	<td><?php echo $row['TITLE'];?></td>
	<td><?php echo $row['DESCRIPTION'];?></td>
	<td><?php echo $row['DATE_TIME'];?></td>
	<td><a class="btn btn-primary" href="Edit_page.php?SNO=<?php echo $row['S_NO'];?>"> Edit</a>
    </td>
	<td><a class="btn btn-danger" href="Delete_page.php?SNO=<?php echo$row['S_NO'];?>" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a></td>
</tr>
<?php
}
?>
</table>
<?php
if(isset($_GET['addnote_msg']))
	echo "<h6 style='color:green; text-align:center;'>".$_GET['addnote_msg']."</h6>";
?>
<?php
if(isset($_GET['Edit_msg'])){
  echo "<h6 style='color:green; text-align:center;'>".$_GET['Edit_msg']."</h6>";
}
?>
<?php
if(isset($_GET['Delete_msg'])){
  echo "<h6 style='color:Red; text-align:center;'>".$_GET['Delete_msg']."</h6>";
}
?>
</div>
</body>
</html>