 <?php

if (!isset($_POST["name"]) || !isset($_POST["email"])) {
    echo "Please submit the form first.";
    exit();
}

$name = $_POST["name"];
$email = $_POST["email"];

if ($name == "" || $email == "" || !isset($_POST["terms"])) {

    echo "Error!<br>";

    if ($name == "")
        echo "Name is required.<br>";

    if ($email == "")
        echo "Email is required.<br>";

    if (!isset($_POST["terms"]))
        echo "Please accept the terms and conditions.<br>";

} else {

    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>Name</td><td>$name</td></tr>";
    echo "<tr><td>Email</td><td>$email</td></tr>";
    echo "<tr><td>Course</td><td>{$_POST['course']}</td></tr>";
    echo "<tr><td>Rating</td><td>{$_POST['Rating']}</td></tr>";
    echo "<tr><td>Comments</td><td>{$_POST['comments']}</td></tr>";
    echo "</table>";
}
?>
