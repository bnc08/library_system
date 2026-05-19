<?php
session_start();
include __DIR__ . '/../../server/config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard | Library System</title>
<link rel="stylesheet" href="../assets/css/style.css?v=1">

<style>
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    margin: 0;
    font-family: 'DM Sans', sans-serif;
    background: #fff0f8;
    overflow-x: hidden;
    color: #1e1e1e;
    position: relative;
}

body::before {
    content: '';
    position: absolute;
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(245,11,148,0.12) 0%, transparent 70%);
    top: -100px; right: -100px;
    pointer-events: none;
}

body::after {
    content: '';
    position: absolute;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(99,102,241,0.1) 0%, transparent 70%);
    bottom: -50px; left: -50px;
    pointer-events: none;
}

.sidebar {
    width: 240px;
    background-color: pink;
    color: #6b033c;
    min-height: 100vh;
    padding: 20px;
    position: fixed;
    display: flex;
    flex-direction: column;
}

.brand-icon {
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

.brand-text {
    font-family: 'Playfair Display', serif;
    color: #6b033c;
    font-size: 24px;
    margin-bottom: 20px;
}

.sidebar a {
    text-decoration: none;
    color: #000000;
    padding: 10px 0;
    display: block;
    font-weight: 500;
    transition: 0.2s;
}

.sidebar a:hover {
    color: #fff;
    background-color: #6b033c;
}

.main {
    margin-left: 260px;
    padding: 40px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.topbar h2 {
    font-family: 'Playfair Display', serif;
    color: #6b033c;
    margin: 0;
}

.topbar p {
    color: #6b033c;
    font-size: 14px;
}

.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.card {
    background: pink;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.card-emoji {
    font-size: 24px;
    display: block;
    margin-bottom: 10px;
}

.card p {
    font-size: 14px;
    color: #1e1e1e;
    margin-bottom: 12px;
}

.card-link {
    text-decoration: none;
    background: #6b033c;
    color: #fff;
    font-weight: 600;
}

.card-link:hover {
    background: #fff;
    color: #6b033c;
}
</style>
</head>
<body>

<?php include '../partials/sidebar_user.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="page-title">
            <h2>User Dashboard</h2>
            <p>CPSU San Carlos Campus — Library Management System</p>
        </div>
       
    </div>

    <div class="cards-grid">

        <div class="card">
            <span class="card-emoji">Browse Books</span>
            <p>Search the full library catalog and borrow available titles.</p>
            <a href="search_books.php" class="card-link">Open</a>
        </div>

        <div class="card">
            <span class="card-emoji">My Borrowed Books</span>
            <p>View your active loans, due dates, and return books.</p>
            <a href="borrowed_books.php" class="card-link">Open</a>
        </div>

    </div>
</div>

</body>
</html>