<?php
include "config.php";

// Pagination variables
$recordsPerPage = 100;
$page = isset($_POST['page']) ? $_POST['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

// Query to retrieve limited records
$sql = "SELECT * FROM students_tbl LEFT JOIN courses ON students_tbl.course_id = courses.course_id ORDER by comsats_id DESC LIMIT $offset, $recordsPerPage";
$query = mysqli_query($config, $sql);
$rows = mysqli_num_rows($query);

if ($rows) {
    while ($result = mysqli_fetch_assoc($query)) {
        $output = ""; // Move the declaration and initialization inside the loop
         $std_name = strtoupper($result['std_name']);
		$id_card = strtoupper($result['id_card']);
		$father_name = strtoupper($result['father_name']);
		
		$branch = strtoupper($result['branch']);
		$phone_I = strtoupper($result['phone_I']);
        $start_date = number_format(($result['start_date']),2);
		$new_cod = number_format(($result['new_cod']),2);
		
		$total_fee = strtoupper($result['total_fee']);
		$end_date = number_format(($result['end_date']),2);
		
        $output .= "
            <tr>
			
                <td><a href='profile.php?id={$result['comsats_id']}' class='text-primary'>
                    <i class='fas fa-eye'></i></a></td>
                <td><a href='edit_reprice.php?id={$result['comsats_id']}' class='text-success'>
                    <i class='fas fa-edit'></i></a></td>
                

                <td border=''>{$std_name}</td>
				<td>{$father_name}</td>
				<td>{$id_card}</td>
				<td> {$branch}</td>
                <td> {$phone_I}</td>
                <td>{$start_date}</td>
                <td> {$new_cod}</td>
                <td>{$end_date}</td>
				<td>&nbsp;&nbsp;{$result['total_fee']} mos.</td>
				
			
                </td>
            </tr>";
        echo $output;
    }
} else {
    echo "<tr><td colspan='9'>No Record Found</td></tr>";
}

// Get total number of records
$sqlTotal = "SELECT COUNT(*) AS total FROM students_tbl";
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