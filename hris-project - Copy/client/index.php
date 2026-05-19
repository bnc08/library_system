<?php
session_start();

$error = "";

if (isset($_POST['login'])) {
    include __DIR__ . '/../server/config/db.php';

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql    = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['role']    = $row['role'];

        $conn->query("INSERT INTO system_logs(user_id,logtime) VALUES('{$row['user_id']}',NOW())");

        if ($row['role'] === 'admin') {
            header("Location: views/admin_dashboard.php");
        } else {
            header("Location: views/user_dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Library Management System</title>
<link rel="stylesheet" href="assets/css/style.css?v=1">

<style>
body {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    overflow: hidden;
    position: relative;
}

body::before {
    content: '';
    position: absolute;
    width: 600px; 
    height: 600px;
    background: radial-gradient(circle, rgba(245, 11, 148, 0.12) 0%, transparent 70%);
    top: -100px; 
    right: -100px; 
    pointer-events: none;
}

body::after {
    content: '';
    position: absolute;
    width: 400px; 
    height: 400px;
    background: radial-gradient(circle, rgba(99,102,241,0.1) 0%, transparent 70%);
    bottom: -50px; 
    left: -50px; 
    pointer-events: none;
}

.page-wrapper {
    display: flex;
    width: 900px; 
    max-width: 95vw; 
    min-height: 540px;
    border-radius: 20px; 
    overflow: hidden;
    box-shadow: 0 40px 80px rgba(0,0,0,0.5);
    position: relative; 
    z-index: 1;
    animation: fadeUp 0.6s ease forwards;
}

.panel-left {
    flex: 1;
    background-color: pink !important;
    padding: 60px 50px;
    display: flex; 
    flex-direction: column; 
    justify-content: center;
    border-right: 1px solid var(--border);
    position: relative; 
    overflow: hidden;
}

.panel-left::before {
    content: '📖'; 
    position: absolute;
    font-size: 180px; 
    opacity: 0.04;
    bottom: -20px; 
    right: -20px; 
    line-height: 1;
}

.panel-brand-icon {
    width: 52px; 
    height: 52px;
    background: #6b033c; 
    border-radius: 12px;
    display: flex; 
    align-items: center; 
    justify-content: center;
    font-size: 24px; 
    margin-bottom: 28px;
    box-shadow: 0 8px 24px rgba(135, 5, 57, 0.35);
}

.panel-left h1 {
    font-family: 'Playfair Display', serif;
    font-size: 32px; 
    color: #7b0404; 
    line-height: 1.2; 
    margin-bottom: 14px;
}

.panel-left p {
    color: var(--text-muted); 
    font-size: 14px;
    font-weight: 300; 
    line-height: 1.7; 
    max-width: 280px;
}

.divider {  
    width: 40px; 
    height: 3px; 
    background: #6b033c; 
    border-radius: 2px; 
    margin: 22px 0; 
}

.campus-badge {
    display: inline-flex; 
    align-items: center; 
    gap: 8px;
    background: #6b033c; 
    border: 1px solid #fff;
    padding: 7px 14px; 
    border-radius: 50px; 
    color: #fff;
    font-size: 12px; 
    font-weight: 500; 
    letter-spacing: 0.5px; 
    margin-top: 30px;
}

.panel-right {
    width: 400px;
    background: #6b033c;
    padding: 60px 50px;
    display: flex; 
    flex-direction: column; 
    justify-content: center;
}

.panel-right h2 {
    font-family: 'Playfair Display', serif;
    color: pink; 
    font-size: 26px; 
    margin-bottom: 6px;
}

.panel-right .subtitle { 
    color: var(--text-muted); 
    font-size: 13px; 
    margin-bottom: 36px; 
}

.login-input-group { 
    margin-bottom: 18px; 
}

.login-input-group label {
    display: block; 
    color: var(--text-muted);
    font-size: 12px; 
    font-weight: 500;
    letter-spacing: 0.8px; 
    text-transform: uppercase; 
    margin-bottom: 8px;
}

.login-input-group input {
    width: 100%; 
    padding: 13px 16px;
    background: pink; 
    border: 1px solid var(--border);
    border-radius: 10px; 
    color: #000;
    font-family: 'DM Sans', sans-serif; 
    font-size: 14px;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.login-input-group input::placeholder { 
    color: #475569; 
}

.login-input-group input:focus {
    outline: none; 
    border-color: #d964a4;
    box-shadow: 0 0 0 3px rgba(245,158,11,0.15);
}

.login-btn {
    width: 100%; 
    padding: 14px;
    background: pink; 
    color: #6b033c;
    border: none; 
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 15px; 
    font-weight: 600; 
    cursor: pointer;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    margin-top: 6px; 
    letter-spacing: 0.3px;
}

.login-btn:hover { 
    background: #fff; 
    color: #6b033c; 
    transform: translateY(-1px); 
    box-shadow: 0 8px 24px rgba(241, 241, 241, 0.3); 
}

.login-btn:active { 
    transform: translateY(0); 
}

@media (max-width: 700px) {
    .panel-left { display: none; }
    .panel-right { width: 100%; border-radius: 20px; }
}
</style>
</head>

<body>

<div class="page-wrapper">

    <div class="panel-left">
        <div class="panel-brand-icon">📚</div>
        <h1>Library<br><span>Management</span><br>System</h1>
        <div class="divider"></div>
        <p>Access your personalized library portal. Search, borrow, and manage books with ease.</p>
        <div class="campus-badge"> CPSU San Carlos Campus</div>
    </div>

    <div class="panel-right">
        <h2>Welcome back</h2>
        <p class="subtitle">Sign in to your account to continue</p>

        <?php if ($error !== "") { ?>
            <div class="msg-error">⚠️ <?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="login-input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required>
            </div>
            <div class="login-input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button class="login-btn" name="login" type="submit">Sign In </button>
        </form>
    </div>

</div>

</body>
</html>
