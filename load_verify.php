<?php
include "config.php";

// Pagination variables
$recordsPerPage = 50;
$page = isset($_POST['page']) ? $_POST['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

// Query to retrieve limited records
$sql = "SELECT * FROM verification  WHERE verification.comsats_id = verification.comsats_id ORDER BY comsats_id DESC LIMIT $offset, $recordsPerPage";
$query = mysqli_query($config, $sql);
$rows = mysqli_num_rows($query);

if ($rows) {
    while ($result = mysqli_fetch_assoc($query)) {
        $output = ""; // Move the declaration and initialization inside the loop
        $date = ucwords($result['date']);
        
		$branch = ucwords($result['branch']);
		$namemaker = ucwords($result['namemaker']);
		$remarks1 = ucwords($result['remarks1']);
        $namecomaker = ucwords($result['namecomaker']);
		$remarks2 = ucwords($result['remarks2']);
        $output .= "
            <tr>
              <td> <a href='profileverify.php?id={$result['comsats_id']}' class='text-primary'>
                    <i class='fas fa-eye'></i></a>&nbsp;&nbsp;&nbsp;&nbsp;
                <a href='edit_verify.php?id={$result['comsats_id']}' class='text-success'>
                    <i class='fas fa-edit'></i></a></B></td>

                
                 <td><B>{$result['branch']}</td>
                <td><B>{$result['namemaker']}</td>
                <td><B>{$result['remarks1']}</td>
                <td><B>{$result['namecomaker']}</td>
				<td><B>{$result['remarks2']}</td>
                <td><B>{$date}</td>
                   
                
            </tr>";
        echo $output;
    }
} else {
    echo "<tr><td colspan='9'>No Record Found</td></tr>";
}

// Get total number of records
$sqlTotal = "SELECT COUNT(*) AS total FROM verification";
$queryTotal = mysqli_query($config, $sqlTotal);
$rowTotal = mysqli_fetch_assoc($queryTotal);
$totalRecords = $rowTotal['total'];

// Calculate total number of pages
$totalPages = ceil($totalRecords / $recordsPerPage);

// Pagination links
echo "<tr><td colspan='7' class='text-center'>";

if ($page > 1) {
    echo "<a href='#' class='btn btn-sm btn-primary' onclick='loadPage(" . ($page - 1) . ")'>Previous</a>&nbsp;";
}

for ($i = 1; $i <= $totalPages; $i++) {
    echo "<a href='#' class='btn btn-sm btn-primary' onclick='loadPage($i)'>$i</a> ";
}

if ($page < $totalPages) {
    echo "<a href='#' class='btn btn-sm btn-primary' onclick='loadPage(" . ($page + 1) . ")'>Next</a>";
}

echo "</td></tr>";
?>