<?php include "header.php";
$sql="SELECT * FROM courses";
$query=mysqli_query($config,$sql);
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
            <span class="text-success">New Reprice Entry </span>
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
                  <label class="form-label">Account No.<sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="Acct. No." name="std_name" required>
                </div>

                <div class="col-md-6 my-1">
                  <label class="form-label">Full Name <sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="Full Name" name="father_name" style="text-transform:uppercase" required>
                </div>
            <!--      <div class="col-md-6 my-1">
                  <label class="form-label">ID Card</label>
                  <input type="text" class="form-control" placeholder="13 Digit ID" name="id_card" autocomplete="off" maxlength="15">
                </div>
                <div class="col-md-6 my-1">
                  <label class="form-label">Qualification</label>
                  <input type="text" class="form-control" placeholder="Qualification" name="qualification">
                </div> / -->
                <div class="col-md-6 my-1">
                  <label class="form-label">Area <sup class="text-danger">*</sup></label>
                  <select class="form-control" required name="course_id">
                    <option value="">Select Area</option>
                    <?php while ($courses=mysqli_fetch_assoc($query)) { ?>
                <option value="<?= $courses['course_id'] ?>"><?= $courses['course_name'] ?></option>
            <?php } ?>
                  </select>
                </div>
				<div class="col-md-6 my-1">
                  <label class="form-label">Branch<sup class="text-danger">*</sup></label>
                  <textarea class="form-control" name="branch" placeholder="Branch" rows="1" style="text-transform:uppercase"></textarea>
                </div>
				
                <div class="col-md-6 my-1">
                  <label class="form-label">Date of Purchase <sup class="text-danger">*</sup></label>
                  <input type="date" class="form-control" placeholder="Date of Purchase." name="qualification" maxlength="12" required>
                </div>

                <div class="col-md-6 my-1">
                  <label class="form-label">Brand<sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="Brand" name="id_card" style="text-transform:uppercase" required>
                </div>
                <div class="col-md-6 my-1">
                  <label class="form-label">Photo<sup class="text-danger">*</sup></label>
                  <input type="file" class="form-control-file" name="std_photo" required>
                </div>
                <div class="col-6 my-1">
                  <label class="form-label">Model <sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="Model" name="phone_I" style="text-transform:uppercase" required>
                </div>
                <div class="col-6 my-1">
                  <label class="form-label">Date Deposit<sup class="text-danger">*</sup></label>
                  <input type="date" class="form-control" placeholder="Date Deposit" name="phone_II" required>
                </div>
                <div class="col-md-6 my-1">
                  <label class="form-label">Date Repriced <sup class="text-danger">*</sup></label>
                  <input type="date" class="form-control" name="p_address" required>
                </div>
                <div class="col-md-6 my-1">
                  <label class="form-label">Old LCP<sup class="text-danger">*</sup></label>
                  <input type="number" class="form-control" name="t_address" required>
                </div>
                <div class="col-md-6 my-1">
                  <label class="form-label">New LCP<sup class="text-danger">*</sup></label>
                  <input type="number" name="start_date" class="form-control" placeholder="New LCP" required>
                </div>
				<div class="col-md-6 my-1">
                  <label class="form-label">New DP<sup class="text-danger">*</sup></label>
                  <input type="number" name="end_date" class="form-control" placeholder="New Down" required>
                </div>
				
				<div class="col-md-6 my-1">
                  <label class="form-label">New Term<sup class="text-danger">*</sup></label>
                  <input type="number" name="total_fee" class="form-control" placeholder="New Term" required>
                </div>
				
				<div class="col-md-6 my-1">
                  <label class="form-label">New Cash Price<sup class="text-danger">*</sup></label>
                  <input type="number" name="new_cod" class="form-control" placeholder="New Cash Price" >
                </div>
				
				<div class="col-md-6 my-1">
                  <label class="form-label">Engine<sup class="text-danger">*</sup></label>
                  <input type="text" name="engine" class="form-control" placeholder="Engine" style="text-transform:uppercase" required>
                </div>
				
                <div class="col-md-6 my-1">
                  <label class="form-label">Additional Remarks<sup class="text-danger"></sup></label>
                  <textarea class="form-control" name="add_info" placeholder="Additional Information" rows="1" style="text-transform:uppercase"></textarea>
                </div>
				
                <div class="col-12 mt-1 mb-2">
                  <input type="submit" class="btn btn-primary btn-sm" name="register" value="Register">
                  <a href="reprice.php" class="btn btn-secondary btn-sm">Go Back</a>                 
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
if (isset($_POST['register'])) {
  $std_name=mysqli_real_escape_string($config,$_POST['std_name']);
  $father_name=mysqli_real_escape_string($config,$_POST['father_name']);
  $id_card=mysqli_real_escape_string($config,$_POST['id_card']);
  $qualification=mysqli_real_escape_string($config,$_POST['qualification']);
  $course_id=mysqli_real_escape_string($config,$_POST['course_id']);
  $phone_I=mysqli_real_escape_string($config,$_POST['phone_I']);
  $phone_II=mysqli_real_escape_string($config,$_POST['phone_II']);
  $new_cod=mysqli_real_escape_string($config,$_POST['new_cod']);
  $engine=mysqli_real_escape_string($config,$_POST['engine']);
  $branch=mysqli_real_escape_string($config,$_POST['branch']);
  $filename=$_FILES['std_photo']['name'];
  //if user do not upload img
  if (empty($filename)) {
  $p_address=mysqli_real_escape_string($config,$_POST['p_address']);
  $t_address=mysqli_real_escape_string($config,$_POST['t_address']);
  $start_date=$_POST['start_date'];
  $branch=$_POST['branch'];
  $end_date = $_POST['end_date'];
  $total_fee=$_POST['total_fee'];
  $add_info=$_POST['add_info'];
    $sql2="INSERT INTO students_tbl(std_name,new_cod,engine,father_name,id_card,qualification,course_id,phone_I,phone_II,std_photo,p_address,t_address,start_date,end_date,total_fee,add_info,branch) VALUES('$std_name','$new_cod','$engine','$father_name','$id_card','$qualification','$course_id','$phone_I','$phone_II','','$p_address','$t_address','$start_date','$end_date','$total_fee','$add_info','$branch')";
      $query2=mysqli_query($config,$sql2);
      if ($query2) {
        $_SESSION['success']="Repriced enrolled successfully";
          header("location:reprice.php");
        }
      else
      {
        $_SESSION['error']="Failed,please try again";
          header("location:add_reprice.php");
      }
    }
  else { 
  $tmp_name=$_FILES['std_photo']['tmp_name'];
  $size=$_FILES['std_photo']['size'];
  $image_ext=strtolower(pathinfo($filename,PATHINFO_EXTENSION));
  $image_name=strtolower(pathinfo($filename,PATHINFO_FILENAME));
  $newfilename=$image_name.date('sidmY').".".$image_ext;
  $stdPhoto=preg_replace('/\s+/','', $newfilename);
  $allow_type=['jpg','png','jpeg','jfif'];
  $destination="assets/img/".$stdPhoto;
  $p_address=mysqli_real_escape_string($config,$_POST['p_address']);
  $t_address=mysqli_real_escape_string($config,$_POST['t_address']);
  $start_date=$_POST['start_date'];
  $end_date = $_POST['end_date'];
  $total_fee=$_POST['total_fee'];
  $add_info=$_POST['add_info'];
  $branch=$_POST['branch'];
  if (in_array($image_ext, $allow_type)) {
    if ($size <= 1000000) {
      move_uploaded_file($tmp_name, $destination);
      $sql2="INSERT INTO students_tbl(std_name,new_cod,engine,father_name,id_card,qualification,course_id,phone_I,phone_II,std_photo,p_address,t_address,start_date,end_date,total_fee,add_info,branch) VALUES('$std_name','$new_cod','$engine','$father_name','$id_card','$qualification','$course_id','$phone_I','$phone_II','$stdPhoto','$p_address','$t_address','$start_date','$end_date','$total_fee','$add_info','$branch')";
      $query2=mysqli_query($config,$sql2);
      if ($query2) {
        $_SESSION['success']="Repriced enrolled successfully";
          header("location:reprice.php");
      }
      else
      {
        $_SESSION['error']="Failed,please try again";
          header("location:add_reprice.php");
      }
    }
    else
    {
      $_SESSION['error']="image size should not be greater than 1mb";
        header("location:add_reprice.php");
    }
  }
  else
  {
    $_SESSION['error']="File type is not allowed (only jpg,png,jpeg and jfif)";
    header("location:add_reprice.php");
  }
}}
?>