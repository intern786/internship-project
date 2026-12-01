 <?php
$result = "";

if ($_POST) {
    $a = $_POST["a"];
    $b = $_POST["b"];
    $op = $_POST["op"];

    if ($op == "+")
        $result = $a + $b;
    elseif ($op == "-")
        $result = $a - $b;
    elseif ($op == "*")
        $result = $a * $b;
    elseif ($op == "/") {
        if ($b == 0)
            $result = "Cannot divide by zero";
        else
            $result = $a / $b;
    }
}
?>

<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    Number 1:
    <input type="number" name="a" required><br><br>

    Number 2:
    <input type="number" name="b" required><br><br>

    Operation:
    <select name="op">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select><br><br>

    <input type="submit" value="Calculate">
</form>

<?php
echo "Result: " . $result;
?>