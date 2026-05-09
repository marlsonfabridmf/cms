<?php include "header.php" ?>
<!-- Main Content -->
  <div id="content">
    <!-- Begin Page Content -->
    <div class="container-fluid">
      <div class="card shadow mb-4">
        <div class="card-header pb-1 d-flex justify-content-between">
          <span>Reprice Record</span>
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
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <td colspan="4">
                    <input type="text" id="search" placeholder="Search..." class="form-control">
                  </td>
                  <td align="center" colspan="3">
                    <a href="add_reprice.php" class="btn btn-primary btn-sm">Add New Reprice</a>
                  </td>
                  <td align="center" colspan="3">
                    <a href="#down" class="text-secondary"><i class="fas fa-angle-down fa-2x"></i></a>
                  </td>
                </tr>
                <tr class="text-primary" style="background-color: #f8f9fc;">
				 <th colspan="2" >Action</th>
				<th>Acct. No.</th>
                    <th>Name</th>
                    <th>Brand</th>
					<th>Branch</th>
					<th>Model</th>
                    <th>New LCP</th>
                    <th>COD</th>
                    <th>New DP</th>
                    <th>Term</th>
                   
                </tr>
              </thead>
              <tbody id="table-data" class="text-dark">
               
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <!-- /.container-fluid -->
  </div>
  <!-- End of Main Content -->
<?php include "footer.php";?>
<!-- for delete student -->
<?php
if (isset($_POST['delete_btn'])) {
    $id = $_POST['comsats_id'];
    $photo = "assets/img/" . $_POST['std_photo'];
    $delete = "DELETE FROM students_tbl WHERE comsats_id='$id'";
    $run = mysqli_query($config, $delete);
    if ($run) {
        unlink($image);
        $_SESSION['success']="Reprice Record Deleted Successfully";
          header("location:reprice.php");
        exit; // Add an exit statement to stop executing further code
    } else {
        $_SESSION['error']="Failed,please try again";
        header("location:reprice.php");
        exit; // Add an exit statement to stop executing further code
    }
}
?>
<script type="text/javascript">
  $(document).ready(function() {
    //load data
    function loadTable() {
      $.ajax({
        url: "load_reprice.php",
        type: "POST",
        success: function(data) {
          $("#table-data").html(data);
        }
      });
    }
    loadTable();

    // live search
    $("#search").on("keyup",function() {
      var search_term=$(this).val();
      $.ajax({
        url: "search_reprice.php",
        type: "POST",
        data: {search:search_term},
        success: function(data) {
          $("#table-data").html(data);
        }
      });
    });
  });
</script>
<script type="text/javascript">
  function loadPage(page) {
    $.ajax({
      url: "load_reprice.php",
      type: "POST",
      data: { page: page },
      success: function(data) {
        $("#table-data").html(data);
      }
    });
  }
</script>