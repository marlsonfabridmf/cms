<?php
$search_value = $_POST['search'];
include "config.php";

// Pagination variables
$recordsPerPage = 50;
$page = isset($_POST['page']) ? $_POST['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

$sql = "SELECT * FROM verification WHERE comsats_id LIKE '{$search_value}%' OR date LIKE '{$search_value}%' OR branch LIKE '%{$search_value}%' OR namemaker LIKE '%{$search_value}%' OR remarks1 LIKE '%{$search_value}%' OR namecomaker LIKE '%{$search_value}%' OR remarks2 LIKE '%{$search_value}%' ORDER BY verification.date DESC LIMIT $offset, $recordsPerPage";

                                  
$query = mysqli_query($config, $sql);
$output = "";
$rows = mysqli_num_rows($query);

if ($rows) {
    while ($result = mysqli_fetch_assoc($query)) {
        $output .= "<tr>";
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
                   
                </td>
            </tr>";
        $output .= "</tr>";
    }
    echo $output;
} else {
    echo "<tr><td colspan='9'>No Record Found</td></tr>";
}

// Get total number of search results
$sqlTotal = "SELECT COUNT(*) AS total FROM verification LEFT JOIN courses ON verification.course_id=courses.course_id WHERE comsats_id LIKE '{$search_value}%' OR date LIKE '%{$search_value}%' OR branch LIKE '%{$search_value}%' OR namemaker LIKE '%{$search_value}%' OR remarks1 LIKE '%{$search_value}%' OR namecomaker LIKE '%{$search_value}%' OR remarks2 LIKE '%{$search_value}%'";
$queryTotal = mysqli_query($config, $sqlTotal);
$rowTotal = mysqli_fetch_assoc($queryTotal);
$totalRecords = $rowTotal['total'];

// Calculate total number of pages
$totalPages = ceil($totalRecords / $recordsPerPage);

// Pagination links
echo "<tr><td colspan='9' class='text-center'>";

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