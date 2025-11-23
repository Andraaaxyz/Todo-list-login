<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once '../config.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_todo'])) {
        $title = trim($_POST['title']);
        if (!empty($title)) {
            $stmt = $pdo->prepare("INSERT INTO todos (user_id, title) VALUES (?, ?)");
            $stmt->execute([$user_id, $title]);
        }
    } elseif (isset($_POST['delete_todo'])) {
        $todo_id = $_POST['todo_id'];
        $stmt = $pdo->prepare("DELETE FROM todos WHERE id = ? AND user_id = ?");
        $stmt->execute([$todo_id, $user_id]);
    } elseif (isset($_POST['toggle_complete'])) {
        $todo_id = $_POST['todo_id'];
        $stmt = $pdo->prepare("SELECT completed FROM todos WHERE id = ? AND user_id = ?");
        $stmt->execute([$todo_id, $user_id]);
        $todo = $stmt->fetch();
        
        if ($todo) {
            $completed = $todo['completed'] ? 0 : 1;
            $stmt = $pdo->prepare("UPDATE todos SET completed = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$completed, $todo_id, $user_id]);
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM todos WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$todos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo list</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1 class="piksel"><?php echo htmlspecialchars($username); ?>'s Todo List</h1>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Apakah kamu benar ingin keluar?')">Logout</a>
        </header>
        
        <div class="todo-container">
            <form method="POST" action="" class="add-todo-form">
                <input type="text" name="title" placeholder="Tambahkan sesuatu..." required>
                <button type="submit" name="add_todo" class="btn">Tambahkan</button>
            </form>
            
            <div class="todos-list">
                <?php if (count($todos) > 0): ?>
                    <?php foreach ($todos as $todo): ?>
                        <div class="todo-item <?php echo $todo['completed'] ? 'completed' : ''; ?>">
                            <form method="POST" style="display:inline;" action="">
                                <input type="hidden" name="todo_id" value="<?php echo $todo['id']; ?>">
                                <button type="submit" name="toggle_complete" class="complete-btn">
                                    <?php echo $todo['completed'] ? '✓' : ' '; ?>
                                </button>
                            </form>

                            <span class="todo-text"><?php echo htmlspecialchars($todo['title']); ?></span>

                            <form method="POST" style="display:inline;" action="">
                                <input type="hidden" name="todo_id" value="<?php echo $todo['id']; ?>">
                                <button type="submit" name="delete_todo" class="delete-btn">X</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-todos">Tidak ada sesuatu yang harus di kerjakan !!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>