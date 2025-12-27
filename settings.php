<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access Denied ❌ — Only Admin Can Change Settings'); window.location.href='dashboard.php';</script>";
    exit();
}
require('config.php');
$username_old = $_SESSION['username'];

// Fetch old data
$query = mysqli_prepare($conn, "SELECT firstname, lastname FROM login_info WHERE username = ?");
mysqli_stmt_bind_param($query, "s", $username_old);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$row = mysqli_fetch_assoc($result);
$firstname_old = $row["firstname"];
$lastname_old = $row["lastname"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - Budget Buddy</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class='main'>
    <div class='sub_main_rounded'>
        <div style='display:flex; '>
            <h2 style='margin-right: auto;'>User Settings</h2>
            <button type="button" onclick="logout()" class='standard_button logout_button' style='margin-left:auto'><i class="fa-solid fa-right-from-bracket"></i>Logout</button>
        </div>
        <hr>
        <form method='post' class='standard_form'>
            <h4>First Name</h4>
            <input type='text' id='firstname' name='firstname' value='<?php echo $firstname_old ?>' required>
            <h4>Last Name</h4>
            <input type='text' id='lastname' name='lastname' value='<?php echo $lastname_old ?>' required>
            <h4>Username</h4>
            <input type='text' id='username' name='username' value='<?php echo $username_old ?>' required>
            <h4>Password</h4>
            <input type='password' id='password' name='password' placeholder='Leave blank to keep old password'>
            <div class='save_and_cancel' style='margin-top:20px'>
                <button type="submit" class="standard_button save_button"><i class="fa-solid fa-upload"></i>Save</button>
                <button type="reset" class="standard_button print_button"><i class="fa-solid fa-upload"></i>Reset</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    if (!empty($password)) {
        // Password provided, hash it
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $query = mysqli_prepare($conn, "UPDATE login_info SET firstname = ?, lastname = ?, username = ?, password = ? WHERE username = ?");
        mysqli_stmt_bind_param($query, "sssss", $firstname, $lastname, $username, $hashedPassword, $username_old);
    } else {
        // No password change
        $query = mysqli_prepare($conn, "UPDATE login_info SET firstname = ?, lastname = ?, username = ? WHERE username = ?");
        mysqli_stmt_bind_param($query, "ssss", $firstname, $lastname, $username, $username_old);
    }

    if (mysqli_stmt_execute($query)) {
        $_SESSION['username'] = $username; // Update session username
        echo "<script>alert('✅ User Info Updated'); window.location.href = 'settings.php';</script>";
    } else {
        echo "<script>alert('❌ Failed to update info');</script>";
    }

    mysqli_stmt_close($query);
    mysqli_close($conn);
}
?>
