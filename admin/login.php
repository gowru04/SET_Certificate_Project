<?php
session_start();
include '../includes/db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$err = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "" || $password === "") {
        $err = "Both fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 1) {
            $row = $res->fetch_assoc();
            if ($password === $row['password']) {
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_username'] = $row['username'];
                $_SESSION['role'] = $row['role'];
                header("Location: dashboard.php");
                exit();
            } else {
                $err = "Invalid credentials.";
            }
        } else {
            $err = "Invalid credentials.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - SET Certificate</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background:#eef2f7; padding:50px; }
        .box { max-width: 420px; margin:auto; background:#fff; padding:25px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.08); }
        h2 { text-align:center; color:#004080; margin-bottom:10px; }
        label { display:block; margin-top:15px; font-weight:bold; }
        .input-wrapper { position: relative; }
        input[type="text"], input[type="password"] {
            width:100%;
            padding:12px 45px 12px 12px;
            border:1px solid #bbb;
            border-radius:5px;
            margin-top:5px;
            box-sizing: border-box;
        }
        .toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 0.8em;
            padding: 6px;
            color: #004080;
        }
        .btn { margin-top:25px; width:100%; background:#004080; color:#fff; padding:12px; border:none; border-radius:5px; cursor:pointer; font-size:16px; }
        .error { color: crimson; margin-top:15px; }
        .hint { font-size:0.85em; color:#555; margin-top:8px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Admin Login</h2>
        <form method="POST" action="">
            <label>Username</label>
            <div class="input-wrapper">
                <input type="text" name="username" required autocomplete="off" value="<?php echo isset($_POST['username'])?htmlspecialchars($_POST['username']):''; ?>">
            </div>

            <label>Password</label>
            <div class="input-wrapper">
                <input type="password" name="password" id="password" required>
                <button type="button" class="toggle-btn" onclick="togglePassword()" aria-label="Show or hide password">Show</button>
            </div>
            <br>
            <button class="btn" type="submit">Login</button>
        </form>
        <?php if ($err): ?>
            <div class="error"><?php echo htmlspecialchars($err); ?></div>
        <?php endif; ?>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const btn = document.querySelector('.toggle-btn');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                btn.textContent = 'Hide';
            } else {
                pwd.type = 'password';
                btn.textContent = 'Show';
            }
        }
    </script>
</body>
</html>