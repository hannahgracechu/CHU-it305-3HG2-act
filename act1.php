<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "it305";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM profile";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; text-align:center;'>
            <tr style='background-color:#f2f2f2;'>
                <th>Profile ID</th>
                <th>Student ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Posted By</th>
                <th>Posted Date</th>
                <th>Modified By</th>
                <th>Modified Date</th>
            </tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["profile_id"] . "</td>
                <td>" . $row["student_id"] . "</td>
                <td>" . $row["student_name"] . "</td>
                <td>" . $row["address"] . "</td>
                <td>" . $row["posted_by"] . "</td>
                <td>" . $row["posted_date"] . "</td>
                <td>" . $row["modified_by"] . "</td>
                <td>" . $row["modified_date"] . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>
