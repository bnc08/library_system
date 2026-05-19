<?php
session_start();
include __DIR__ . '/../../server/config/db.php';

if(isset($_GET['return'])){
    $borrowed_id=$_GET['return'];
    $res=$conn->query("SELECT book_id FROM borrowed_books WHERE borrowed_id='$borrowed_id'");
    $record=$res->fetch_assoc();
    $conn->query("INSERT INTO returns(borrowed_id,return_date) VALUES('$borrowed_id',NOW())");
    $conn->query("DELETE FROM borrowed_books WHERE borrowed_id='$borrowed_id'");
    if($record){
        $conn->query("UPDATE books SET quantity=quantity+1 WHERE book_id='{$record['book_id']}'");
    }
    header("Location: borrowed_books.php");
    exit;
}

$user=$_SESSION['user_id'];
$sql="SELECT borrowed_books.*,books.title 
FROM borrowed_books 
JOIN books ON borrowed_books.book_id=books.book_id
WHERE borrowed_books.user_id='$user'";
$result=$conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Borrowed Books | Library System</title>
<link rel="stylesheet" href="../assets/css/style.css?v=1">

<style>
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    margin: 0;
    font-family: 'DM Sans', sans-serif;
    background: #fff0f8;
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
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.card {
    background: pink;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.card-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 6px;
}

.card-dates {
    font-size: 14px;
    margin-bottom: 12px;
}

.btn-return {
    display: inline-block;
    background: #6b033c;
    color: #fff;
    padding: 8px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    text-align: center;
    transition: 0.2s;
}

.btn-return:hover {
    background: #fff;
    color: #6b033c;
}

.empty-state {
    text-align: center;
    padding: 40px;
    background: pink;
    border-radius: 15px;
    grid-column: 1 / -1;
}

.empty-state p {
    margin-top: 10px;
    font-size: 16px;
    color: #6b033c;
}
</style>
</head>
<body>

<?php include '../partials/sidebar_user.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="page-title">
            <h2>My Borrowed Books</h2>
            <p>Books currently checked out on your account</p>
        </div>
       
    </div>

    <div class="cards-grid">
        <?php 
        $count=0;
        while($row=$result->fetch_assoc()){
            $count++;
        ?>
            <div class="card">
                <div>
                    <div class="card-title"><?php echo htmlspecialchars($row['title']); ?></div>
                    <div class="card-dates">Borrow:  <?php echo $row['borrow_date']; ?></div>
                    <div class="card-dates">Due:  <?php echo $row['due_date']; ?></div>
                </div>
                <a class="btn-return" href="borrowed_books.php?return=<?php echo $row['borrowed_id']; ?>">Return</a>
            </div>
        <?php } ?>

        <?php if($count===0){ ?>
            <div class="empty-state">
                <p>No borrowed books at the moment — go explore the library!</p>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>