<?php

echo "Check Cookie Exists <br>";

if (count($_COOKIE) > 0) {
    echo "Yes, There are number of cookies: " . count($_COOKIE) . "<br>";
} else {
    echo "No, There are no cookies: <br>";
    exit;
}

// foreach ($_COOKIE as $key=>$value) {
//     echo "Cookie name: " . $key . "<br>";
//     echo "Cookie value: " . $value . "<br>";
//     echo "<br>";
// }


echo "Cookie User Information <br>";

if (isset($_COOKIE["fullname"])) {
    echo "Fullname: " . $_COOKIE["fullname"] . "<br>";
    echo "Email: " . $_COOKIE["email"] . "<br>";
    echo "Language: " . $_COOKIE["languages"] . "<br>";
    echo "Status: " . $_COOKIE["status"] . "<br>";
}