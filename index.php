<?php
require_once "db.php";

$flash = getFlash();

$perPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$totalStudents = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalPages = max(1, (int)ceil($totalStudents / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM students ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Student Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <div class="logo-row">
        <img src="https://alaqsa.edu.ps/site/MainPage/Resources/img/logo.png" alt="Al-Aqsa University">
        <span style="color:#c5cae9;font-weight:600;">Al-Aqsa University</span>
    </div>
    <h1>Student <span>Management System</span></h1>
    <p>Week 13 - Task 01: Students List &amp; Pagination</p>
</div>

<div class="container">
    <div class="card">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="toolbar">
            <a href="add.php" class="btn">+ Add Student</a>

            <form action="search.php" method="get" class="search-form">
                <input type="text" name="q" placeholder="Search name, email, major...">
                <button type="submit" class="btn btn-secondary">Search</button>
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Major</th>
                        <th>GPA</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) === 0): ?>
                        <tr>
                            <td colspan="6" style="text-align:center;color:#9ea3b8;">No students found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $index => $student): ?>
                            <tr>
                                <td><?= $offset + $index + 1 ?></td>
                                <td><?= htmlspecialchars($student['name']) ?></td>
                                <td><?= htmlspecialchars($student['email']) ?></td>
                                <td><?= htmlspecialchars($student['major']) ?></td>
                                <td><span class="badge-gpa"><?= number_format((float)$student['gpa'], 2) ?></span></td>
                                <td>
                                    <div class="actions">
                                        <a href="edit.php?id=<?= (int)$student['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                                        <a href="delete.php?id=<?= (int)$student['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="index.php?page=<?= $page - 1 ?>">Previous</a>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="index.php?page=<?= $p ?>" class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="index.php?page=<?= $page + 1 ?>">Next</a>
            <?php endif; ?>

            <span class="meta">Page <?= $page ?> of <?= $totalPages ?> (<?= $totalStudents ?> students)</span>
        </div>
    </div>
</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>