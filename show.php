<!DOCTYPE html>
<html>
<head>
<title>Show Employees</title>
<style>
table, th, td {
    padding: 10px;
    border: 1px solid black;
    border-collapse: collapse;
    
}
th {
    background-color:FFF4F4;
}
h2{
    text-align: center;
}
button {
    background-color: #4CAF50;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background-color: #182738;
}
</style>
</head>
<body>
<h2>Employees</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Employee ID</th>
        <th>Designation</th>
        <th>Experience</th>
        <th>Present Address</th>
        <th>Personal Address</th>
        <th>Phone Number</th>
        <th>NID Number</th>
        <th>Bank Account Number</th>
        <th>Working Department</th>
        <th>Action</th>
    </tr>
    <?php
    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $dbname = "xioami"; 
    $con = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    $sql = "SELECT * FROM xioami_employee";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>" . $row["name"] . "</td>
                <td>" . $row["emp_id"] . "</td>
                <td>" . $row["designation"] . "</td>
                <td>" . $row["experience"] . "</td>
                <td>" . $row["present_address"] . "</td>
                <td>" . $row["personal_address"] . "</td>
                <td>" . $row["phone_number"] . "</td>
                <td>" . $row["nid_number"] . "</td>
                <td>" . $row["bankaccount_number"] . "</td>
                <td>" . $row["working_department"] . "</td>
                <td>
                    <button><a href='delete.php?name= $row[name]'>Delete</a></button>
                    <button><a href='update.php?name= $row[name]'>Update</a></button>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='11'>No employees found</td></tr>";
    }
    $con->close();
    ?>
</table>

</body>
</html>

