<?php
session_start();
include __DIR__ . '/../../server/config/db.php';

if (isset($_GET['borrow'])) {
    $user_id     = $_SESSION['user_id'];
    $book_id     = $_GET['borrow'];
    $borrow_date = date("Y-m-d");
    $due_date    = date("Y-m-d", strtotime("+7 days"));

    $conn->query("INSERT INTO borrowed_books(user_id,book_id,borrow_date,due_date)
                  VALUES('$user_id','$book_id','$borrow_date','$due_date')");
    $conn->query("UPDATE books SET quantity=quantity-1 WHERE book_id='$book_id'");

    header("Location: borrowed_books.php");
    exit;
}

$result = $conn->query("SELECT * FROM books");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Browse Books | Library System</title>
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

.search-bar {
    background-color: #fff;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 10px;
}

.search-bar input {
    color: #000;
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #000000;
    flex: 1;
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

.card-author, .card-genre {
    font-size: 14px;
    margin-bottom: 6px;
}

.card-qty {
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 12px;
}

.btn-amber {
    background: #6b033c;
    color: #fff;
    padding: 8px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    text-align: center;
    transition: 0.2s;
}

.btn-amber:hover {
    background: #fff;
    color: #6b033c;
}

.btn-disabled {
    background: #ccc;
    color: #666;
    padding: 8px 12px;
    border-radius: 8px;
    text-align: center;
    cursor: not-allowed;
}
</style>
</head>
<body>

<?php include '../partials/sidebar_user.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="page-title">
            <h2>Available Books</h2>
            <p>Browse and borrow books from the library collection</p>
        </div>
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Search by title, author…">
        </div>
    </div>

    <div class="cards-grid">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="card">
                <div>
                    <div class="card-title"><?php echo htmlspecialchars($row['title']); ?></div>
                    <div class="card-author">Author: <?php echo htmlspecialchars($row['author']); ?></div>
                    <div class="card-genre">Genre: <?php echo htmlspecialchars($row['genre']); ?></div>
                    <div class="card-qty">Qty: <?php echo $row['quantity']; ?></div>
                </div>
                <div>
                    <?php if ($row['quantity'] > 0) { ?>
                        <a class="btn-amber" href="search_books.php?borrow=<?php echo $row['book_id']; ?>">Borrow </a>
                    <?php } else { ?>
                        <span class="btn-disabled">Unavailable</span>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.cards-grid .card').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(q) ? '' : 'none';
    });
});
</script>
</body>
</html>