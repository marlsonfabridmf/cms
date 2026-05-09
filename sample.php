<html lang="en">
   <head>
      <title>Sample Form</title>
   </head>
   <body>
      <center>
         <h1>Storing Form data in Database</h1>
         <form action="insert.php" method="post">
            <p>
               <label for="date">Date:</label>
               <input type="text" name="date" id="date">
            </p>
            <p>
               <label for="branch">Branch:</label>
               <input type="text" name="branch" id="branch">
            </p>
            <p>
               <label for="maker">Maker:</label>
               <input type="text" name="name-maker" id="name-maker">
            </p>
            <p>
               <label for="remarks1">Remarks:</label>
               <input type="text" name="remarks1" id="remarks1">
            </p>
            <p>
               <label for="name-comaker">Comaker:</label>
               <input type="text" name="name-comaker" id="name-comaker">
            </p>
			<p>
               <label for="remarks2">Remarks:</label>
               <input type="text" name="remarks2" id="remarks2">
            </p>
			<p>
               <label for="add_info">Additional Info:</label>
               <input type="text" name="add_info" id="add_info">
            </p>
            <input type="submit" value="Submit">
         </form>
      </center>
   </body>
</html>
