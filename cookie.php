<?php

setcookie("fullname", "Mohamed Abdi", time() + 60);
setcookie("email", "mohamed@gmail.com", time() + 60);
setcookie("languages", "english", time() + 60);
setcookie("status", "true", time() + 60);


echo "Cookie User Information <br>";

if (isset($_COOKIE["fullname"])) {
    echo "Fullname: " . $_COOKIE["fullname"] . "<br>";
    echo "Email: " . $_COOKIE["email"] . "<br>";
    echo "Language: " . $_COOKIE["languages"] . "<br>";
    echo "Status: " . $_COOKIE["status"] . "<br>";
}


session_start();

if (!isset($_SESSION["name"])) {
$_SESSION["name"] = "Mohamed Ali";
$_SESSION["phone"] = "345345436";
$_SESSION["email"] = "moha@gmail.com";
}

echo "Session User Information <br>";


if (isset($_SESSION["name"])) {
    echo $_SESSION["name"];
    echo $_SESSION["phone"];
    echo $_SESSION["email"];
}



?>