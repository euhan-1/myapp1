<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// Always sanitize input!
$name = htmlspecialchars(trim($_POST['username']));
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
if (empty($name)) {
echo "Name is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
echo "Invalid email address.";
} else {
echo "Welcome, " . $name . " (" . $email . ")";
}
}