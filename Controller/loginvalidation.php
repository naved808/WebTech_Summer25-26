<?php
$name = "";
$email = "";
$gender = "";
$website = "";
$comment = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $website = trim($_POST["website"] ?? "");
    $comment = trim($_POST["comment"] ?? "");
    
    if (!empty($name) && strlen($name) >= 5) {
        echo "User Name: " . $name . "<br>";
    } else {
        echo "";
    }
    
    if (!empty($email)) {
        echo "Email: " . $email . "<br>";
    } else {
        echo "";
    }
    
    if (!empty($website)) {
        echo "Website: " . $website . "<br>";
    } else {
        echo "";
    }
    
    if (!empty($comment)) {
        echo "Comment: " . $comment . "<br>";
    } else {
        echo "";
    }
      if (!empty($gender)) {
        echo "Gender: " . $gender . "<br>";
    } else {
        echo "";
    }
}
?>