<?php

$conn = new mysqli('localhost', 'root', '', 'ca221');

if($conn->connect_error) {
    die("Connection Error!");
}

if(isset($_GET["id"])) {

$sql = "DELETE FROM contacts WHERE id = " . $_GET["id"];

if($conn->query($sql)) {
    echo "<script>alert('Contact has been deleted successfully')</script>";
} else {
    echo "<script>alert('Contact has not been deleted!')</script>";
}

}

$sql = "SELECT * FROM contacts";

$result = $conn->query($sql);

if($result->num_rows > 0) {
    // $data = '';
    // while ($row = $result->fetch_assoc()) {
    // $data .= "<tr>";
    // $data .= "<td>" . $row["id"] . "</td>";
    // $data .= "<td>" . $row["name"] . "</td>";
    // $data .= "<td>" . $row["gender"] . "</td>";
    // $data .= "<td>" . $row["email"] . "</td>";
    // $data .= "<td>" . $row["contact_method"] . "</td>";
    // $data .= "<td>" . $row["message"] . "</td>";
    // $data .= "<td>" . $row["date"] . "</td>";
    // $data .= "<td><a href='#' class='btn btn-info'>Edit</a> &nbsp; <a href='#' class='btn btn-danger'>Delete</a></td>";
    // $data .= "</tr>";
    // }

} else {
    $info = "<font color='red'>No Contact Data Found!</font>";
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact List</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/main.css">
</head>

<body>

<?php include "header.php" ?>
    <!-- Contact Form -->
    <div class="container mt-3">
        <h1 class="text-center">Contacts List</h1>
        <hr class="my-4">

        <div id="info"><?php if (isset($info)) echo $info; ?></div>

        <table class="table table-bordered table-striped">
            <thead>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Contact Method</th>
                <th>Message</th>
                <th>Date</th>
                <th>Action</th>
            </thead>
            <tbody>
            <!-- <?php if(isset($data)) echo $data; ?> -->

            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["name"] . "</td>";
                echo "<td>" . $row["gender"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["contact_method"] . "</td>";
                echo "<td>" . $row["message"] . "</td>";
                echo "<td>" . $row["date"] . "</td>";
                echo "<td><a href='index.php?id=" . $row["id"] . "' class='btn btn-info'><i class='fa fa-pencil'></i></a> &nbsp; <a href='?id=" . $row["id"] . "' class='btn btn-danger'>Delete</a></td>";
                echo "</tr>";
                }
            }
            
            ?>
            </tbody>
        </table>

    </div>

    <br class="my-4">

    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>


