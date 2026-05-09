

   <script>
    function confirmRedirect() {
  if (window.confirm("Do you want to add more verification?")) {
    // Redirect to a specific URL if user clicks "Yes"
    window.location.href = ("add_verify.php");
  } else {
    // Optionally, do nothing or redirect to another URL if user clicks "No"
     window.location.href = ("http://192.168.1.186/cms/verify.php");
 
  }
}

// Call the function to trigger the popup
confirmRedirect();
   </script>