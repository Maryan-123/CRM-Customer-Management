<?php


// Insert Data

if (isset($_POST['submit']) && !isset($_GET['id'])) {

    $name = $_POST["name"];
    $gender = $_POST["gender"];
    $email = $_POST["email"];
    $email = $_POST["email"];
    $address = $_POST["address"];

    $query = "INSERT INTO customers (`name`, `gender`, `phone`, `email`, `address`) VALUES ('$name', '$gender', '$phone', '$email', '$address')";

    if ($conn->query($query)) {
        $info = "<div class='alert alert-success'> Customer has been registered successfully </div>"; 
    }
    else {
        $info = "<div class='alert alert-danger'> Customer has not been registered: " . $conn->error . "</div>"; 
    }

}

// Update Data

if (isset($_POST['submit']) && isset($_GET['id'])) {

    extract($_POST);

    $query = "UPDATE customers SET `name` = '$name', gender = '$gender', phone = '$phone', email = '$email', `address` = '$address' WHERE id = '" . $_GET['id'] . "'";

    if ($conn->query($query)) {
        $info = "<div class='alert alert-success'> Customer has been updated successfully </div>";
    }
    else {
        $info = "<div class='alert alert-danger'> Customer has not been updated: " . $conn->error . " </div>";
    }

}

// Delete Data

if (isset($_GET['deleted_id'])) {

    $query = "DELETE FROM customers WHERE id = '" . $_GET['deleted_id'] . "'";

    if ($conn->query($query)) {
        $info = "<div class='alert alert-success'> Customer has been deleted successfully";
    }
    else {
        $info = "<div class='alert alert-danger'> Customer has not been deleted: " . $conn->error;
    }

}

// Read Data

$query = "SELECT * FROM customers";

$result = $conn->query($query);

$data = '';

while ($row = $result->fetch_assoc()) {

    $id = $row['id'];

    $data .= "<tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td>";
    $data .= "<td>" . $row['gender'] . "</td><td>" . $row['phone'] .  "</td>";
    $data .= "<td>" . $row['email'] . "</td><td>" . $row['address'] . "</td><td>" . $row['date'] . "</td>";
    $data .= "<td><a href='customer.php?id=$id' class='btn btn-sm btn-info'><i class='fa fa-pencil'></i></a>";
    $data .= "<a href='customer.php?deleted_id=$id' class='btn btn-sm btn-danger'>Delete</a>";
    $data .= "</td></tr>";

}

// Fetch Data

if (isset($_GET['id'])) {

    $query = "SELECT * FROM customers WHERE id = '" . $_GET['id'] . "'";

    $result = $conn->query($query);

    $row = $result->fetch_assoc();

}


?>