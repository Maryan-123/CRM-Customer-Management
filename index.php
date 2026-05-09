<?php

$conn = new mysqli('localhost', 'root', '', 'c1220606');

if($conn->connect_error) {
    die("Connection Error!");
}


if (isset($_POST["btn_submit"]) && !isset($_GET["id"])) {

    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $gender = $_POST["gender"];
    $email = $_POST["email"];
    $contact_method = isset($_POST["contact_method"]) ? $_POST["contact_method"] : "";
    $message = $_POST["message"];

    if ($first_name == "" || $last_name == "" || $email == "") {
        $info = "<font color='red'>Please fill all required fields</font>";
    }
    elseif ($gender == "0") {
        $info = "<font color='red'>Please select gender</font>";
    }
    // elseif (empty($contact_method)) {
    //     $info = "<font color='red'>Please select contact method</font>";
    // }

$name = $first_name . " " . $last_name;
$contact_methods = implode(",", $contact_method);
$date = date('Y-m-d');

$sql = "INSERT INTO `contacts`(`name`, `gender`, `email`, `contact_method`, `message`, `date`) VALUES ('$name', '$gender', '$email', '$contact_methods', '$message', '$date')";

if($conn->query($sql)) {
    echo "<script>alert('Contact has been registered successfully')</script>";
} else {
    echo "<script>alert('Contact has not been registered!')</script>";
}
    
}


if (isset($_POST["btn_submit"]) && isset($_GET["id"])) {

    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $gender = $_POST["gender"];
    $email = $_POST["email"];
    $contact_method = isset($_POST["contact_method"]) ? $_POST["contact_method"] : "";
    $message = $_POST["message"];

    if ($first_name == "" || $last_name == "" || $email == "") {
        $info = "<font color='red'>Please fill all required fields</font>";
    }
    elseif ($gender == "0") {
        $info = "<font color='red'>Please select gender</font>";
    }
    // elseif (empty($contact_method)) {
    //     $info = "<font color='red'>Please select contact method</font>";
    // }

$fullname = $first_name . " " . $last_name;
$contact_methods = implode(",", $contact_method);
$date = date('Y-m-d');

$sql = "UPDATE contacts SET name = '$fullname', gender = '$gender', email = '$email', contact_method = '$contact_methods', message = '$message' WHERE id = " . $_GET["id"];

if($conn->query($sql)) {
    echo "<script>alert('Contact has been updated successfully')</script>";
    header("Location: contact_list.php");
} else {
    echo "<script>alert('Contact has not been updated!')</script>";
}
    
}

if(isset($_GET["id"])) {

$sql = "SELECT * FROM contacts WHERE id = " . $_GET["id"];

$result = $conn->query($sql);

if($result->num_rows > 0) {
$row = $result->fetch_assoc();
$name = explode(" ", $row["name"]);
$contact_methods = explode(",", $row["contact_method"]);
}

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact Form</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/main.css">
</head>

<body>

    <?php include "header.php" ?>
    <!-- Contact Form -->
    <div class="container mt-3">
        <h1 class="text-center">Contact Form</h1>
        <hr class="my-4">

        <div id="info"><?php if (isset($info)) echo $info; ?></div>

        <form id="form-contact" action="" method="post">
            <div class="row">
                <div class="col-md mb-3">
                    <label for="first_name">First Name</label>
                    <input type="text" class="form-control" name="first_name" id="first_name" value="<?php if(isset($name[0])) echo $name[0]; ?>">
                </div>
                <div class="col-md mb-3">
                    <label>Last Name</label>
                    <input type="text" class="form-control" name="last_name" id="last_name" value="<?php if(isset($name[1])) echo $name[1]; ?>">
                </div>
                <div class="col-md mb-3">
                    <label>Gender</label>
                    <select class="form-control" id="gender" name="gender">
                        <option value="0">Select Gender</option>
                        <option value="M" <?php if(isset($row["gender"]) && $row["gender"] == "M") echo 'selected'; ?>>Male</option>
                        <option value="F" <?php if(isset($row["gender"]) && $row["gender"] == "F") echo 'selected'; ?>>Female</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">@</span>
                    </div>
                    <input type="email" class="form-control" name="email" id="email" value="<?php if(isset($row["email"])) echo $row["email"]; ?>">
                </div>
            </div>
            <label>Contact Method</label>
            <div class="row">
                <div class="col-md mb-3">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="phone_method" name="contact_method[]"
                            value="Telephone" <?php if(isset($contact_methods) && in_array("Telephone", $contact_methods)) echo 'checked'; ?>>
                        <label class="custom-control-label" for="phone_method">Call Phone</label>
                    </div>
                </div>
                <div class="col-md mb-3">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="email_method" name="contact_method[]"
                            value="Email" <?php if(isset($contact_methods) && in_array("Email", $contact_methods)) echo 'checked'; ?>>
                        <label class="custom-control-label" for="email_method">Send Email</label>
                    </div>
                </div>
                <div class="col-md mb-3">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="message_method" name="contact_method[]"
                            value="Message" <?php if(isset($contact_methods) && in_array("Message", $contact_methods)) echo 'checked'; ?>>
                        <label class="custom-control-label" for="message_method">Text Message</label>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label>Message</label>
                <textarea class="form-control" rows="5" id="message"
                    name="message"><?php if(isset($row["message"])) echo $row["message"]; ?></textarea>
            </div>
            <div class="row">
                <div class="col">
                    <button type="reset" id="btn_reset" name="btn_reset"
                        class="btn btn-light btn-lg btn-fw">Clear</button>
                </div>
                <div class="col text-right">
                    <input type="submit" id="btn_submit" name="btn_submit" class="btn btn-success btn-lg btn-fw"
                        value="<?php isset($_GET["id"]) ? print 'Update' : print 'Register'; ?>">
                </div>
            </div>

        </form>
    </div>

    <br class="my-4">

    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>


