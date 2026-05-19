<?php
include __DIR__ . '/../../server/config/db.php';

$sql    = "SELECT users.username,books.title,borrowed_books.borrow_date,borrowed_books.due_date
           FROM borrowed_books
           JOIN users ON borrowed_books.user_id=users.user_id
           JOIN books ON borrowed_books.book_id=books.book_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Borrow Records | Library System</title>
<link rel="stylesheet" href="../assets/css/style.css?v=1">

<style>
body {
    display: flex;
    min-height: 100vh;
    font-family: 'DM Sans', sans-serif;
    background: #fff0f8;
    margin: 0;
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

.table-wrap {
    overflow-x: auto;
    width: 138%;          
    min-width: 900px;      
}

table {
    width: 100%;
    border-collapse: collapse;
    background: pink;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    overflow: hidden;
}

thead {
    background: pink;
    color: #6b033c;
}

thead th {
    color: #6b033c;
    font-weight: 600;
    padding: 14px 16px;
    text-align: left;
}

tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    vertical-align: middle;
}


.user-cell span {
    color: #000 !important;
}

.avatar {
    width: 32px; height: 32px;
    background: #6b033c;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
}

.book-dot {
    width: 10px; height: 10px;
    background: #6b033c;
    border-radius: 50%;
}

.date-tag {
    background: rgba(0,0,0,0.05); 
    color: #000 !important;       
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 12px;
    display: inline-block;
}

.due-tag {
    background: rgba(0,0,0,0.08); 
    color: #000 !important;       
}

@media (max-width: 700px) {
    .main {
        margin-left: 20px;
        padding: 20px;
    }
    table, thead, tbody, th, td, tr {
        display: block;
    }
    thead tr {
        display: none;
    }
    tbody tr {
        margin-bottom: 20px;
        background: #fff0f8;
        padding: 15px;
        border-radius: 16px;
    }
    tbody td {
        display: flex;
        justify-content: space-between;
        padding: 8px 12px;
        border-bottom: none;
    }
}
</style>
</head>
<body>

<?php include '../partials/sidebar_admin.php'; ?>

<div class="main">

    <div class="topbar">
        <div class="page-title">
            <h2>Borrow Records</h2>
            <p>All active and historical book loans</p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Borrower</th>
                    <th>Book Title</th>
                    <th>Borrow Date</th>
                    <th>Due Date</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="avatar"><?php echo strtoupper(substr($row['username'],0,1)); ?></div>
                            <span><?php echo htmlspecialchars($row['username']); ?></span>
                        </div>
                    </td>
                    <td>
                        <div style="color: #000;display:flex;align-items:center;gap:8px;">
                            <div class="book-dot"></div>
                            <?php echo htmlspecialchars($row['title']); ?>
                        </div>
                    </td>
                    <td><span class="date-tag"> <?php echo $row['borrow_date']; ?></span></td>
                    <td><span class="date-tag due-tag"> <?php echo $row['due_date']; ?></span></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>