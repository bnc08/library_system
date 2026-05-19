<?php
include __DIR__ . '/../../server/config/db.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM books WHERE book_id = $id");
    header("Location: admin_dashboard.php");
    exit();
}

if (isset($_POST['update'])) {
    $id       = $_POST['book_id'];
    $title    = $_POST['title'];
    $author   = $_POST['author'];
    $genre    = $_POST['genre'];
    $quantity = $_POST['quantity'];

    $conn->query("UPDATE books 
                  SET title='$title', author='$author', genre='$genre', quantity='$quantity'
                  WHERE book_id=$id");

    header("Location: admin_dashboard.php");
    exit();
}

$sql = "SELECT * FROM books ORDER BY book_id DESC";
$result = $conn->query($sql);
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

.main {
    margin-left: 260px;
    padding: 40px;
    width: 100%;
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
}

.brand-text {
    font-family: 'Playfair Display', serif;
    color: #6b033c;
    font-size: 24px;
    margin-bottom: 20px;
}

.sidebar a {
    text-decoration: none;
    color: #000;
    padding: 10px 0;
    display: block;
}

.sidebar a:hover {
    color: #fff;
    background-color: #6b033c;
}

.topbar h2 {
    color: #6b033c;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: pink;
    border-radius: 16px;
}

thead th {
    padding: 14px;
    color: #6b033c;
    text-align: left;
}

tbody td {
    padding: 12px;
}

.book_id, .book-title, .book-author, .book-genre {
    color: #000;
}

.delete-btn {
    padding: 6px 12px;
    background: #6b033c;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.delete-btn:hover {
    background: #a1045a;
}

.edit-btn {
    background: #6ed879;
    margin-right: 5px;
}

.edit-btn:hover {
    background: #b14666;
}

.modal {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: pink;
    padding: 30px;
    border-radius: 20px;
    width: 500px;
    position: relative;
}

.close-btn {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 22px;
    cursor: pointer;
    color: #6b033c;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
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
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.submit-btn:hover {
    background: #fff;
    color: #6b033c;
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(241,241,241,0.3);
}
</style>
</head>

<body>

<?php include '../partials/sidebar_admin.php'; ?>

<div class="main">
    <div class="topbar">
        <h2>Manage Books</h2>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td class="book_id"><?php echo $row['book_id']; ?></td>
                    <td class="book-title"><?php echo htmlspecialchars($row['title']); ?></td>
                    <td class="book-author"><?php echo htmlspecialchars($row['author']); ?></td>
                    <td class="book-genre"><?php echo htmlspecialchars($row['genre']); ?></td>

                    <td>
                        <button class="delete-btn edit-btn"
                            onclick="openModal(
                                '<?php echo $row['book_id']; ?>',
                                '<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['author'], ENT_QUOTES); ?>',
                                '<?php echo htmlspecialchars($row['genre'], ENT_QUOTES); ?>',
                                '<?php echo $row['quantity']; ?>'
                            )">
                            Edit
                        </button>

                        <a href="?delete=<?php echo $row['book_id']; ?>" 
                           onclick="return confirm('Delete this book?')">
                            <button class="delete-btn">Delete</button>
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>

        <form method="POST">
            <input type="hidden" name="book_id" id="edit_id">

            <div class="form-grid">
                <div class="input-group full">
                    <label>Book Title</label>
                    <input id="edit_title" name="title" required>
                </div>

                <div class="input-group">
                    <label>Author</label>
                    <input id="edit_author" name="author" required>
                </div>

                <div class="input-group">
                    <label>Genre</label>
                    <input id="edit_genre" name="genre" required>
                </div>

                <div class="input-group">
                    <label>Quantity</label>
                    <input type="number" id="edit_quantity" name="quantity" min="1" required>
                </div>
            </div>

            <button class="submit-btn" name="update">Update Book</button>
        </form>
    </div>
</div>

<script>
function openModal(id, title, author, genre, quantity) {
    document.getElementById('editModal').style.display = 'flex';
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_author').value = author;
    document.getElementById('edit_genre').value = genre;
    document.getElementById('edit_quantity').value = quantity;
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

window.onclick = function(e) {
    if (e.target == document.getElementById('editModal')) {
        closeModal();
    }
}
</script>

</body>
</html>