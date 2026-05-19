<?php
include __DIR__ . '/../../server/config/db.php';

$message = "";

if (isset($_POST['add'])) {
    $title    = $_POST['title'];
    $author   = $_POST['author'];
    $genre    = $_POST['genre'];
    $quantity = $_POST['quantity'];

    $conn->query("INSERT INTO books (title,author,genre,quantity,status)
                  VALUES('$title','$author','$genre','$quantity','available')");

    $message = "Book successfully added!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Books | Library System</title>
<link rel="stylesheet" href="../assets/css/style.css?v=1">

<style>
body {
    display: flex;
    min-height: 100vh;
    font-family: 'DM Sans', sans-serif;
    background: #fff0f8;
    margin: 0;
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

.form-card {
    background: pink;
    border-radius: 20px;
    padding: 30px 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    max-width: 700px;
    margin: 0 auto;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    column-gap: 20px;   
    row-gap: 20px;      
}

.input-group {
    display: flex;
    flex-direction: column;
}

.input-group.full {
    grid-column: span 2;
}

.input-group label {
    font-size: 12px;
    font-weight: 500;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #1e1e1e;
}

.input-group input {
    width: 100%;
    padding: 12px 15px;
    border-radius: 10px;
    color: #000;
    border: 1px solid #6b033c;
    font-size: 14px;
    box-sizing: border-box; 
    transition: border-color 0.2s;
}

.input-group input:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(245,11,148,0.15);
}

.submit-btn {
    margin-top: 20px;
    width: 100%;
    padding: 14px;
    background: #6b033c;
    color: #fff;
    border: none;
    border-radius: 12px;
    cursor: pointer;
}

.submit-btn:hover {
    background: #fff;
    color: #6b033c;
}
</style>
</head>

<body>

<?php include '../partials/sidebar_admin.php'; ?>

<div class="main">

    <h2 style="color:#6b033c;">Add Books</h2>

    <div class="form-card">
        <h3 style="color:#6b033c;">Add New Book</h3>

        <?php if ($message !== "") { ?>
            <div style="background:#d4f8dc;padding:10px;border-radius:10px;">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">
            <div class="form-grid">

                <div class="input-group full">
                    <label>Book Title</label>
                    <input name="title" placeholder="e.g. The Great Gatsby" required>
                </div>

                <div class="input-group">
                    <label>Author</label>
                    <input name="author" placeholder="Author name" required>
                </div>

                <div class="input-group">
                    <label>Genre</label>
                    <input name="genre" placeholder="e.g. Fiction" required>
                </div>

                <div class="input-group">
                    <label>Quantity</label>
                    <input name="quantity" type="number" min="1" placeholder="0" required>
                </div>

            </div>

            <button class="submit-btn" name="add">+ Add Book</button>
        </form>
    </div>

</div>

</body>
</html>