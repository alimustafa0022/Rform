<?php
$success = ""; 
$allData = [];
$conn = new mysqli("localhost", "root", "", "registration");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); }
    
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $date  = $_POST['date'];
    $mail  = $_POST['mail'];
    $number = $_POST['number'];

    $sql = "INSERT INTO registration (fname, lname, date, mail, number)
            VALUES ('$fname', '$lname', '$date', '$mail', '$number')";
    if ($conn->query($sql) === TRUE) {
        $success = "Registration successful!";
    } else {
        $success = "Error: " . $conn->error;
    }}
$result = $conn->query("SELECT * FROM registration");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $allData[] = $row; }}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form</title>
</head>
<body style="background-image: url('images/background.jpg');
    background-size: cover;">
    <div style="border: solid; width: 370px; margin-left: 450px; background-color: aliceblue;
        padding: 20px; border-radius: 20px;">

        <form action="" method="post">
            <h1 style="color: black; font-family: Cambria; font-size: xx-large; text-align: center;">
                Registration Form
            </h1>
            <p style="color: red;">Enter your First Name:
                <input type="text" style="color: dimgray; margin-left: 30px;" pattern="[A-Za-z]+" title="only letters" name="fname" required> </p>
            <p style="color: red;">Enter your Last Name:
                <input type="text" style="color: dimgray; margin-left: 31px;" pattern="[A-Za-z]+" title="only letters" name="lname" required> </p>
            <p style="color: red;">Enter your Date of Birth:
                <input type="date" style="color: dimgray; margin-left: 77px" name="date" required></p>
            <p style="color: red;">Enter your Email:
                <input type="email" style="color: dimgray; margin-left: 61px;" title="only email with @" name="mail" required> </p>
            <p style="color: red;">Enter your Phone#:
                <input type="number" style="color: dimgray; margin-left: 52px;" title="only numbers" name="number" required></p>

            <button type="submit" style="color: green; margin-left: 100px;">Submit</button>
            <button type="reset" style="color: red; margin-left: 45px;">Reset</button>
        </form>

    </div>
    <?php if (!empty($success)): ?>
        <h2 style="text-align:center; color:black; border: solid black ; width: 390px; margin-left: 450px;
        padding: 10px;  "> Registration Successful!</h2>
        <h2 style="text-align:center; color:black; border: solid black ; width: 300px; margin-left: 500px;
        padding: 10px;  ">Submitted User Data & Previously Submitted Data</h2>
        <table>
        <style> table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid black; padding: 10px; text-align: center; background-color: lightblue }
        th { background-color: aqua ; } </style>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Date of Birth</th>
                <th>Email</th>
                <th>Phone</th>
            </tr>             
        <?php foreach ($allData as $row): ?>
            <tr>
    <td><?= $row['fname'] ?></td>
    <td><?= $row['lname'] ?></td>
    <td><?= $row['date'] ?></td>
    <td><?= $row['mail'] ?></td>
    <td><?= $row['number'] ?></td>
            </tr>
        <?php endforeach; ?>
        </table>
    <?php endif; ?>

</body>
</html>
