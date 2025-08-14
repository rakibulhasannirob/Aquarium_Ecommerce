<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees Form</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "xioami"; 

$con = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
if (isset($_POST['name'])) {
    $name = $_POST['name'];
    $employeeId = $_POST['employeeId'];
    $designation = $_POST['designation'];
    $experience = $_POST['experience'];
    $presentAddress = $_POST['presentAddress'];
    $personalAddress = $_POST['personalAddress'];
    $phoneNumber = $_POST['phoneNumber'];
    $nidNumber = $_POST['nidNumber'];
    $bankAccountNumber = $_POST['bankAccountNumber'];
    $workingDepartment = $_POST['workingDepartment'];

    $insertQuery = "INSERT INTO xioami_employee (name, emp_id, designation, experience, present_address, personal_address, phone_number, nid_number, bankaccount_number, working_department) VALUES ('$name', '$employeeId', '$designation', '$experience', '$presentAddress', '$personalAddress', '$phoneNumber', '$nidNumber', '$bankAccountNumber', '$workingDepartment')";

    if ($con->query($insertQuery) === TRUE) {
        echo "Data Inserted successfully";
    } else {
        echo "Error: " . $insertQuery . "<br>" . $con->error;
    }
}
$con->close();
?>

<h2>Employee Form</h2>
    <form method="post">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" required><br>
        
        <label for="employeeId">Employee ID</label>
        <input type="text" id="employeeId" name="employeeId" required><br>
        
        <label for="designation">Designation</label>
        <input type="text" id="designation" name="designation" required><br>
        
        <label for="experience">Experience</label>
        <input type="text" id="experience" name="experience"><br>
        
        <label for="presentAddress">Present Address</label>
        <input type="text" id="presentAddress" name="presentAddress" required><br>
        
        <label for="personalAddress">Personal Address</label>
        <input type="text" id="personalAddress" name="personalAddress" required><br>
        
        <label for="phoneNumber">Phone Number</label>
        <input type="tel" id="phoneNumber" name="phoneNumber" required><br>
        
        <label for="nidNumber">NID Number</label>
        <input type="text" id="nidNumber" name="nidNumber" required><br>
        
        <label for="bankAccountNumber">Bank Account Number</label>
        <input type="text" id="bankAccountNumber" name="bankAccountNumber"><br>
        
        <label for="workingDepartment">Working Department</label>
        <input type="text" id="workingDepartment" name="workingDepartment" required><br>
        
        <button type="submit">Submit</button>
    </form>
</body>
</html>
