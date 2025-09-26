<?php
session_start();

$message = '';

// Redirect with success message from register
if (isset($_SESSION['success_message'])) {
    $message = "<span style='color: green;'>" . $_SESSION['success_message'] . "</span>";
    unset($_SESSION['success_message']);
}

// DB config
$host = 'localhost';
$db   = 'vote_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        if (empty($username) || empty($password)) {
            $message = "<span style='color: red;'>❌ All fields are required.</span>";
        } else {
            $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user) {
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $username;
                    header("Location: vote.php");  // Redirect to vote.php after successful login
                    exit;
                } else {
                    $message = "<span style='color: red;'>❌ Invalid password.</span>";
                }
            } else {
                $message = "<span style='color: red;'>❌ Your username has not been found in the database.</span>";
            }
        }
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $message = "<span style='color: red;'>❌ Technical error. Please try again later.</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VoteVibe Login</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Arial', sans-serif;
      background: url('images/scc.jpg') no-repeat center center fixed;
      background-size: cover;
    }
    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-form {
      background: #fff;
      padding: 30px;
      border-top-left-radius: 10px;
      border-bottom-left-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      width: 320px;
      height: 345px;
    }
    .login-form h1 {
      margin-bottom: 20px;
      font-weight: bold;
      color: maroon;
    }
    .login-form input {
      display: block;
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 20px;
      border: 1px solid #800000;
      font-size: 14px;
    }
    .login-form button {
      width: 105%;
      padding: 10px;
      border-radius: 20px;
      border: none;
      background-color: maroon;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .login-form button:hover {
      background-color: #E8B5B8;
      color: #800000;
      font-weight: bold;
      border: 1px solid #800000;
    }
    .logo {
      background: maroon;
      padding: 30px;
      border-top-right-radius: 10px;
      border-bottom-right-radius: 10px;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .logo img {
      height: 340px;
      object-fit: contain;
    }
    .message {
      margin-bottom: 10px;
      font-size: 14px;
      min-height: 18px;
      text-align: center;
    }
    .error {
      color: red;
    }
    .register-link {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: black;
      font-weight: bold;
    }
    .register-link a {
      color: #800000;
      text-decoration: none;
    }
    .register-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="login-form">
      <h1>Login</h1>
      <div class="message"><?= $message ?></div>
      <form method="POST" action="login.php" novalidate>
        <input type="text" name="username" placeholder="Username" required autocomplete="username" />
        <input type="password" name="password" placeholder="Password" required autocomplete="current-password" />
        <button type="submit">Login</button>
      </form>
      <div class="register-link">
        Don't have an account? <a href="register.php">Register here</a>
      </div>
    </div>
    <div class="logo">
      <img src="images/Scc.png" alt="School Logo" />
    </div>
  </div>
</body>
</html>
