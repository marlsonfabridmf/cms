<?php include "header.php";
// GET Student ID
$comsats_id=$_GET['id'];
if (empty($comsats_id)) {
  header("location:verify.php");
}
$sql="SELECT * FROM verification LEFT JOIN courses ON verification.course_id=courses.course_id WHERE comsats_id='$comsats_id'";
$query=mysqli_query($config,$sql);
$rows=mysqli_num_rows($query);
$result=mysqli_fetch_assoc($query);
?>
<!-- Begin Page Content -->
<div class="container-fluid">
  <div id="content-wrapper" class="d-flex flex-column">
    <!-- Main Content -->
    <div id="content">
      <!-- Begin Page Content -->
      <div class="container-fluid">
        <div class="card shadow mb-4">
          <div class="card-header pb-1 d-flex justify-content-between">
            <span class="text-success">Edit Verify Record</span>
			         <?php if (isset($_SESSION['error'])){
              $error=$_SESSION['error'];?>
              <span class="text-danger font-weight-bold"><?= $error ?></span>
              <?php
              unset($_SESSION['error']);
            } elseif (isset($_SESSION['success'])) {
              $success=$_SESSION['success'];?>
              <span class="text-success font-weight-bold"><?= $success ?></span>
              <?php
              unset($_SESSION['success']);
            }?>
          </div>
          <div class="card-body text-primary">
            <div class="table-responsive">
              <form class="row px-2" action="" method="POST" enctype="multipart/form-data">
                
				
				<div class="col-md-6 my-1">
                  <label class="form-label">Maker <sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="Father Name" name="namemaker" value="<?= strtoupper ($result['namemaker']) ?>" style="text-transform:uppercase">
                </div>
				
				<div class="col-md-6 my-1">
                  <label class="form-label">Remarks <sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="Remarks" name="remarks1" value="<?= $result['remarks1'] ?>" maxlength="19" style="text-transform:uppercase">
                </div>
				
               
                <!-- <div class="col-md-6 my-1">
                  <label class="form-label">ID Card</label>
                  <input type="text" class="form-control" placeholder="13 Digit ID" name="id_card" value="<?= ucwords($result['id_card']) ?>" maxlength="15">
                </div>
                <div class="col-md-6 my-1">
                  <label class="form-label">Qualification</label>
                  <input type="text" class="form-control" placeholder="Qualification" value="<?= ucwords($result['qualification']) ?>" name="qualification">
                </div> -->
                <!--<div class="col-md-6 my-1">
                  <label class="form-label">Area <sup class="text-danger">*</sup></label>
                  <select class="form-control" required name="course_id">
                    <option value="<?= $result['course_id'] ?>"><?= ucwords($result['course_name']) ?></option>
                    <?php
                    $sql="SELECT * FROM courses";
                    $query=mysqli_query($config,$sql);
                     while ($courses=mysqli_fetch_assoc($query)) { ?>
                <option value="<?= $courses['course_id'] ?>"><?= $courses['course_name'] ?></option>
            <?php } ?>
                  </select>
                </div>-->
				 <div class="col-md-6 my-1">
                  <label class="form-label">Comaker</label>
                  <input type="text" class="form-control" placeholder="Comaker" name="namecomaker" maxlength="135" value="<?=  $result['namecomaker'] ?>" style="text-transform:uppercase" maxlength="13">
                </div>
				 
				
                <div class="col-md-6 my-1">
                  <label class="form-label">Remarks <sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="Remarks" name="remarks2" value="<?= $result['remarks2'] ?>" maxlength="139" style="text-transform:uppercase" >
                </div>
				
				
				
               
               <!-- <div class="col-md-6 my-1">
                  <label class="form-label">Photo</label>
                  <input type="file" class="form-control-file" name="std_photo">
                  <div style="width:80px;margin: 5px;border: 1px solid #ddd;padding: 5px;border-radius: 50%;">
                    <img src="assets/img/<?= $result['std_photo'] ?>" style="width: 100%;height: 100%; object-fit: fill;border-radius: 50%;">
                  </div>
                </div>-->
                
				
				<div class="col-md-6 my-1">
                  <label class="form-label">Date<sup class="text-danger">*</sup></label>
                  <input type="date" class="form-control" placeholder="Name" name="date" value="<?= ucwords($result['date']) ?>" required>
                </div>
				
				<div class="col-md-6 my-1">
                  <label class="form-label">Branch<sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="Branch" name="branch" value="<?= strtoupper($result['branch']) ?>" style="text-transform:uppercase" required>
                </div>
                
                <div class="col-md-6 my-1">
                  <label class="form-label">Additional Information</label>
                  <textarea class="form-control" name="add_info" placeholder="Additional Information" rows="1" style="text-transform:uppercase"><?= strtoupper ($result['add_info']) ?> </textarea>
                </div>
				
				
                <div class="col-12 mt-1 mb-2">
                  <input type="submit" class="btn btn-primary btn-sm" name="update_btn" value="Update">
                  <a href="verify.php" class="btn btn-secondary btn-sm">Go Back</a>                 
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- /.container-fluid -->
    </div>
    <!-- End of Main Content --> 
<?php include "footer.php";
if (isset($_POST['update_btn'])) {
  $date=mysqli_real_escape_string ($config,$_POST['date']);
  $branch=mysqli_real_escape_string  ($config,$_POST['branch']); 
 
  $namemaker=mysqli_real_escape_string($config,$_POST['namemaker']);
  $remarks1=mysqli_real_escape_string($config,$_POST['remarks1']);
  $namecomaker=mysqli_real_escape_string($config,$_POST['namecomaker']);
  $remarks2=mysqli_real_escape_string($config,$_POST['remarks2']);
  $course_id=mysqli_real_escape_string($config,$_POST['course_id']);
  $add_info=mysqli_real_escape_string($config,$_POST['add_info']);
  
  $filename=$_FILES['std_photo']['name'];
  //if user do not upload img
  
  
  
  if (empty($filename)) {
  $date=mysqli_real_escape_string($config,$_POST['date']);
  $branch=mysqli_real_escape_string($config,$_POST['branch']);
  $namemaker=$_POST['namemaker'];
  $remarks1=$_POST['remarks1'];
  $namecomaker=$_POST['namecomaker'];
   $remarks2=$_POST['remarks2'];
 $add_info=$_POST['add_info'];
  $sql2="UPDATE verification SET date='$date',branch='$branch',namemaker='$namemaker',remarks1='$remarks1',namecomaker='$namecomaker',remarks2='$remarks2',course_id='$course_id',add_info='$add_info' WHERE comsats_id='$comsats_id'";
      $query2=mysqli_query($config,$sql2);
      if ($query2) {
        $_SESSION['success']="Verification Record Updated Successfully";
          header("location:verify.php");
        }
      else
      {
        $_SESSION['error']="Failed,please try again";
          header("location:edit_verify.php");
      }
    }
  else { 
  $tmp_name=$_FILES['std_photo']['tmp_name'];
  $size=$_FILES['std_photo']['size'];
  $image_ext=strtolower(pathinfo($filename,PATHINFO_EXTENSION));
  $image_name=strtolower(pathinfo($filename,PATHINFO_FILENAME));
  $newfilename=$image_name.date('sidmY').".".$image_ext;
  $stdPhoto=preg_replace('/\s+/','', $newfilename);
  $allow_type=['jpg','png','jpeg'];
  $destination="assets/img/".$stdPhoto;
  $date=mysqli_real_escape_string($config,$_POST['date']);
  $branch=mysqli_real_escape_string($config,$_POST['branch']);
  $remarks1=$_POST['remarks1'];
  $namecomaker=$_POST['namecomaker'];
  $remarks2=$_POST['remarks2'];
  $add_info=$_POST['add_info'];
  if (in_array($image_ext, $allow_type)) {
    if ($size <= 1000000) {
      move_uploaded_file($tmp_name, $destination);
      $sql2="UPDATE verification SET date='$date',branch='$branch',namemaker='$namemaker',remarks1='$remarks1',namecomaker='$namecomaker',remarks2='$remarks2',add_info='$add_info' WHERE comsats_id='$comsats_id'";
      $query2=mysqli_query($config,$sql2);
      if ($query2) {
        $_SESSION['success']="Reprice Record Updated Successfully";
          header("location:reprice.php");
      }
      else
      {
        $_SESSION['error']="Failed,please try again";
          header("location:edit_verify.php");
      }
    }
    else
    {
      $_SESSION['error']="image size should not be greater than 1mb";
        header("location:edit_verify.php");
    }
  }
  else
  {
    $_SESSION['error']="File type is not allowed (only jpg,png and jpeg)";
    header("location:edit_verify.php");
  }
}
}
?>