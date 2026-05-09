<?php include"header.php";
$con = mysqli_connect("localhost","root","","reprice"); 
// Build the query to find total rows
$sql = "SELECT * from students_tbl";

if ($result = mysqli_query($con, $sql)) {

    // Return the number of rows in result set
    $rowcount = mysqli_num_rows( $result );
    
    
 }

?>

<?php 
$con = mysqli_connect("localhost","root","","reprice"); 
// Build the query to find total rows
$sql = "SELECT * from verification";

if ($result2 = mysqli_query($con, $sql)) {

    // Return the number of rows in result set
    $rowcount2 = mysqli_num_rows( $result2 );
    
    
 }

?>

<!-- Begin Page Content -->
<div class="container-fluid">
  <div id="content-wrapper" class="d-flex flex-column">
    <!-- Main Content -->
    <div id="content" >
      <!-- Begin Page Content -->
	  
	  
      <div class="container-fluid">
        <div class="card shadow mb-4">
          <div class="card-header">
		  
            <p>Dashboard</p>
          </div>
          <div class="card-body" >
                    
		  
		 <b> All Data to encode should not contain special character like " and ' otherwise data would not be recorded. Thanks</b>
            <div class="row" >
              <!-- // Display result -->
              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
					  <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Repriced Units</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $rowcount ?></div>
                      </div>
					  
					 
					  
                      <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                      </div>
                    </div>
					
					
					
                  </div>
                </div>
              </div>
			  
			  <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"> Verified Customers</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $rowcount2 ?></div>
                      </div>
					  
					 
					  
                      <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                      </div>
                    </div>
					
				
			  
			  
              <!-- Earnings (Monthly) Card Example -->
         
              <!-- Earnings (Monthly) Card Example -->
           
              <!-- Pending Requests Card Example -->
            
            </div>
          </div>
        </div>
      </div>
      <!-- /.container-fluid -->
    </div>
    <!-- End of Main Content -->
	</div>
	</div>
	</div>
	</div>
	</div>
<?php include "footer.php" ?>