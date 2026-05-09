<?php include "header.php";
$sql="SELECT * FROM verification";
$query=mysqli_query($config,$sql);
?>
<?php 

				$month = date('m');
				$day = date('d');
				$year = date('Y');
	
				$today = $year . '-' . $month . '-' . $day;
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
            <span class="text-success">New Verification Entry </span>
            
          </div>
          <div class="card-body text-primary">
            <div class="table-responsive">
              <form class="row px-2" action="insert.php" method="POST" enctype="multipart/form-data">
			 
			  
                <div class="col-md-6 my-1">
                  <label class="form-label">Date<sup class="text-danger">*</sup></label>
                  <input type="date" class="form-control" placeholder="" name="date" value="<?php echo $today; ?>" required>
                </div>
				
				
			
				
				
				
				

                <div class="col-md-6 my-1">
                  <label class="form-label">Branch <sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="" name="branch" style="text-transform:uppercase" required>
                </div>
            <!--      <div class="col-md-6 my-1">
                  <label class="form-label">ID Card</label>
                  <input type="text" class="form-control" placeholder="13 Digit ID" name="id_card" autocomplete="off" maxlength="15">
                </div>
                <div class="col-md-6 my-1">
                  <label class="form-label">Qualification</label>
                  <input type="text" class="form-control" placeholder="Qualification" name="qualification">
                </div> / -->
               <!-- <div class="col-md-6 my-1">
                  <label class="form-label">Area <sup class="text-danger">*</sup></label>
                  <select class="form-control" required name="course_id">
                    <option value="">Select Area</option>
                    
                  </select>
                </div>-->
                <div class="col-md-6 my-1">
                  <label class="form-label">Maker<sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="" name="namemaker" maxlength="100" style="text-transform:uppercase" >
                </div>
                <div class="col-md-6 my-1">
                  <label class="form-label">Remarks<sup class="text-danger">*</sup></label>
                  <select id="remarks1"  class="form-control" placeholder="" name="remarks1" >
						<option></option>
						<option>NPD</option>
						<option>SATISFACTORY</option>
						<option>UNSATISFACTORY</option></select>
				</div>
				  
				<div class="col-md-6 my-1">
                  <label class="form-label">Comaker<sup class="text-danger">*</sup></label>
                  <input type="text" class="form-control" placeholder="" name="namecomaker" maxlength="100" style="text-transform:uppercase" >
                </div>
                
                
				
				
                <div class="col-6 my-1">
                  <label class="form-label">Remarks<sup class="text-danger">*</sup></label>
                  <select id="remarks2" class="form-control" placeholder="" name="remarks2" >
				  <option></option>
						<option>NPD</option>
						<option>SATISFACTORY</option>
						<option>UNSATIFACTORY</option></select>
                </div>
               
                <div class="col-md-6 my-1">
                  <label class="form-label">Additional Remarks<sup class="text-danger">*</sup></label>
                  <textarea class="form-control" name="add_info" placeholder="Additional Information" style="text-transform:uppercase" ></textarea>
                </div>
                <div class="col-12 mt-1 mb-2">
				     <input type="submit" class="btn btn-primary btn-sm" onclick="myFunction" name="register" value="Submit">
                  <a href="verify.php" class="btn btn-secondary btn-sm">Go Back</a>                 
                </div>
			
		
              </form>
			  <script>
function myFunction() {
  let text;
  if (confirm("Press a button!") == true) {
    window.location.href = 'add_verify.php';
  } else {
    text = "You canceled!";
  }
  document.getElementById("demo").innerHTML = text;
}
</script>
            </div>
          </div>
		  
		  
        </div>
      </div>
      <!-- /.container-fluid -->
    </div>
	</div>
	</div>
					<script>
function openNav() {
  document.getElementById("myNav").style.height = "100%";
}

function closeNav() {
  document.getElementById("myNav").style.height = "0%";
}
</script>
    <!-- End of Main Content --> 
</body>
<?php include "footer.php";

?>