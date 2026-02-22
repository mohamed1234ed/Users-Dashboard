<?php
$file = "users.txt";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['delete_index'])) {
        $delete_index = $_POST['delete_index'];

        $all_users = file($file);
        unset($all_users[$delete_index]);
        file_put_contents($file, implode("", $all_users));
    }

    if (isset($_POST['first_name'])) {
        $first_name = $_POST["first_name"];
        $last_name  = $_POST["last_name"];
        $age        = $_POST["age"];
        $height     = $_POST["height"];

        $user_data = $first_name . "," . $last_name . "," . $age . "," . $height . "\n";

        file_put_contents($file, $user_data, FILE_APPEND);
    }
}

$users = file_exists($file) ? file($file) : [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<h2>Users Dashboard</h2>

<form method="POST" name="userForm" onsubmit="return validateForm()">
    First Name: <input type="text" name="first_name"><br>
    Last Name: <input type="text" name="last_name"><br>
    Age: <input type="number" name="age"><br>
    Height (cm): <input type="number" name="height"><br>
    <input type="submit" value="Add User">
</form>

<hr>

<h3>All Users:</h3>

<?php
foreach ($users as $index => $user) {
    $data = explode(",", trim($user));

        echo "<div class='user-box'>";
        echo "<div class='user-info'>";
        echo "<strong>User " . ($index + 1) . "</strong><br>";
        echo "Name: " . $data[0] . " " . $data[1] . "<br>";
        echo "Age: " . $data[2] . "<br>";
        echo "Height: " . $data[3] . "<br>";
        echo "</div>";
        
        echo "<form method='POST' class='delete-form'>
                <input type='hidden' name='delete_index' value='$index'>
                <input type='submit' value='Delete User'>
              </form>";
        
        echo "</div>";
}

echo "<div class='total-users'>Total Users: " . count($users) . "</div>";
?>

</body>
</html>