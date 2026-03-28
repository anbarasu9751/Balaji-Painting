<?php

$conn = new mysqli("localhost", "root", "", "painting_db");

$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Booking View</title>
    <style>
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 12px;
            text-align: center;
        }

        th {
            background: orange;
            color: white;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Customer Bookings</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Service</th>
        <th>Address</th>
    </tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['name']."</td>
            <td>".$row['phone']."</td>
            <td>".$row['service']."</td>
            <td>".$row['address']."</td>
          </tr>";
}
?>

</table>

</body>
</html>