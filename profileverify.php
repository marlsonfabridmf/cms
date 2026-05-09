<?php include "header.php";
$id=$_GET['id'];
//fetch student and course record
$sql="SELECT *
FROM verification
LEFT JOIN courses ON verification.course_id = courses.course_id WHERE verification.comsats_id = '$id'";
$query=mysqli_query($config,$sql);
$rows=mysqli_num_rows($query);
$result=mysqli_fetch_assoc($query);
// fetch fee record
$totalPaidAmount=0;
$sql2="SELECT *
FROM fee_tbl
WHERE fee_tbl.std_id = '$id'";
$query2=mysqli_query($config,$sql2);
$rows2=mysqli_num_rows($query2);
// Calculate the Paid Fee
$paid = "SELECT SUM(submit_fee) AS total FROM fee_tbl WHERE std_id = '$id'";
$sumResult = mysqli_query($config, $paid);
$amount = mysqli_fetch_assoc($sumResult);
$PaidAmount = $amount['total'];
if ($rows) { ?> 
<div class="container profile-page">
  <div class="row">
    <div class="col-12">
      <div class="text-center"> <?php 
          if(empty($result['std_photo'])) {?> 
            <img class="avatar rounded-circle" src="assets/img/user.png" alt="img"><?php
          } 
          else { ?> 
            <img src="assets/img/<?=$result['std_photo']?>" width="380px" height="500px" alt="img"><?php }?>
           <!-- <h4 class="card-title"> <?= ucwords($result['std_name']) ?> </h4>-->
          </div>
    </div>
  </div><br></br>
  <h3 class="text-center text-danger">Verify Information</h3>
				<div class="col-md-6">
				
             
				<h4><font-color="black">Branch:&nbsp;&nbsp;<?= strtoupper($result['branch']) ?> </font></h4></div>
               
             
 <center> <div class="row">
  
    <div class="col-md-6">
	
      <div class="card mb-3">
        
        <div class="card-body">
          <div class="table-responsive">
		  
            <table class="table table-bordered" width="100%" cellspacing="0">
              <tbody class="text-dark" >
                 
				
				 
				<tr>
                  <th>Maker</th>
                  <td> <?= strtoupper($result['namemaker']) ?> </td>
                </tr>
				
				 <tr>
                  <th>Remarks</th>
                  <td> <?= strtoupper($result['remarks1']) ?> </td>
                </tr>
				
				
				<tr>
                  <th>Date</th>
                  <td> <?= strtoupper($result['date']) ?> </td>
                </tr>
				
				
				
</tbody>
            </table>
          </div>
        </div>
      </div>
    </div>


<div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
              <tbody class="text-dark">
                <tr>
                  <th>Comaker</th>
                  <td> <?= strtoupper($result['namecomaker']) ?> </td>
                </tr>
                <tr>
                  <th>Remarks</th>
                  <td> <?= ($result['remarks2']) ?> </td>
                </tr>
                <tr>
                  <th>Additional Information</th>
                  <td> <?= strtoupper( $result['add_info'] )?> </td>
                </tr>
                
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
   
  </div>
  

  <div class="row mb-3">
	<div class="col-md-12">
      <div class="card">
       <div class="card-body d-flex justify-content-around">
       <!--   <div>
            <strong class="text-danger">Additional Information:<br></strong>
            <span class="text-success">New Admission</span>
          </div>
         -->


		 <div>
            <a href="verify.php" class="btn btn-outline-primary">Go Back</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  

</div> <?php }
else
{
  echo "No Page Found";
}?><!--
<div class="card m-2">
  <div class="card-header">
    <h5 class="text-center text-danger"></h5>
  </div>
<!--<div class="card-body">
    <div class="table-responsive">
  <table class="custom-table table-bordered" class="table" width="100%">
     <thead class="text-primary bg-light">
      <tr>
        <th class="p-2 text-center">Sr#</th>
        <th class="p-2">Paid Amount</th>
        <th class="p-2">Submission Date</th>
        <th class="p-2">Remarks</th>
      </tr>
     </thead>
    <tbody class="text-dark">
    <?php
    if ($rows2) {
      $count=0;
      while($row=mysqli_fetch_assoc($query2)){ ?>
      <tr>
        <td><?= ++$count;?></td>
        <td><?php echo $paidAmount=$row['submit_fee'];
        $totalPaidAmount += $paidAmount;
         ?></td>
        <td><?php
        $fee=$row['fee_date'];
       if ($fee!="0000-00-00") {
        echo date('d-M-Y',strtotime($fee));
        } else{
          echo "";
        } ?></td>
        <td><?= $row['remarks'] ?></td>
      </tr>
    <?php } }?>
    <tr class="text-success"><td colspan="5">Total Paid Amount: <?= $totalPaidAmount ?>&nbsp;Rupees</td></tr>
    </tbody>
  </table>
</div>
  </div>
  -->
  
</div>
<?php
include "footer.php";
?>