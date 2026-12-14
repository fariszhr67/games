<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

if ($username === "" || $password === "") {
    header("Location: login.php?error=" . urlencode("Username and password are required."));
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT userID, username, password, role FROM users WHERE username = ? LIMIT 1"
);

if (!$stmt) {
    http_response_code(500);
    exit("Unable to process login. Please try again later.");
}

mysqli_stmt_bind_param($stmt, "s", $username);

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    http_response_code(500);
    exit("Unable to process login. Please try again later.");
}

$userID = 0;
$storedUsername = "";
$storedPassword = "";
$role = "";
mysqli_stmt_bind_result($stmt, $userID, $storedUsername, $storedPassword, $role);
$found = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($found !== true || $role !== "admin") {
    header("Location: login.php?error=" . urlencode("Invalid username or password."));
    exit;
}

$passwordInfo = password_get_info($storedPassword);
$isHashedPassword = ($passwordInfo["algo"] ?? null) !== null;
$validPassword = $isHashedPassword
    ? password_verify($password, $storedPassword)
    : (strpos($storedPassword, "$") !== 0 && hash_equals($storedPassword, $password));

if (!$validPassword) {
    header("Location: login.php?error=" . urlencode("Invalid username or password."));
    exit;
}

if (!$isHashedPassword) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $updateStmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE userID = ?");

    if (!$hashedPassword || !$updateStmt) {
        http_response_code(500);
        exit("Unable to complete login. Please try again later.");
    }

    mysqli_stmt_bind_param($updateStmt, "si", $hashedPassword, $userID);
    $passwordUpdated = mysqli_stmt_execute($updateStmt);
    mysqli_stmt_close($updateStmt);

    if (!$passwordUpdated) {
        http_response_code(500);
        exit("Unable to complete login. Please try again later.");
    }
}

session_regenerate_id(true);
$_SESSION["userID"] = (int) $userID;
$_SESSION["username"] = $storedUsername;
$_SESSION["role"] = $role;

header("Location: admin.php");
exit;
