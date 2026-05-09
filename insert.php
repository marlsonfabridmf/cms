<!DOCTYPE html>
<html>

<head>
    <title>Insert Page page</title>
</head>

<body>
    <center>
        <?php

        // servername => localhost
        // username => root
        // password => empty
        // database name => staff
        $conn = mysqli_connect("localhost", "root", "", "reprice");
        
        // Check connection
        if($conn === false){
            die("ERROR: Could not connect. " 
                . mysqli_connect_error());
        }
        
       // Taking all 5 values from the form data(input)
		$comsats_id =  $_REQUEST['comsats_id'];
        $date =  $_REQUEST['date'];
        $branch = strtoupper($_POST['branch']);
        $namemaker =  strtoupper($_REQUEST['namemaker']);
       $remarks1 =  strtoupper($_REQUEST['remarks1']);
          $namecomaker =  strtoupper($_REQUEST['namecomaker']);
		$remarks2 = strtoupper($_REQUEST['remarks2']);
		$course_id =  $_REQUEST['course_id'];
		$add_info =  strtoupper($_REQUEST['add_info']);
        
        // Performing insert query execution
        // here our table name is college
        $sql = "INSERT INTO verification  VALUES  ('$comsats_id','$date','$branch','$namemaker','$remarks1','$namecomaker','$remarks2','$course_id','$add_info')";
        
        
        if(mysqli_query($conn, $sql)){
            echo "<h3>data stored in a database successfully.";
               header("location:confirmation.php"); 

           
        } else{
            echo "ERROR: Hush! Sorry $sql. " 
                . mysqli_error($conn);
        }
        
        // Close connection
        mysqli_close($conn);
        ?>
    </center>
</body>

</html>