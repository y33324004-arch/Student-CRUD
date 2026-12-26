<?php
require_once "db.php";

$q = trim($_GET["q"] ?? "");
$perPage = 10;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
if ($page < 1) {
    $page = 1;
}

$students = [];
$totalResults = 0;
$totalPages = 1;
$offset = 0;

if ($q !== "") {
    $like = "%" . $q . "%";

    $countStmt = $pdo->prepare(
        "SELECT COUNT(*) FROM students WHERE name LIKE ? OR email LIKE ? OR major LIKE ?"
    );
    $countStmt->execute([$like, $like, $like]);
    $totalResults = (int)$countStmt->fetchColumn();
    $totalPages = max(1, (int)ceil($totalResults / $perPage));
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $stmt = $pdo->prepare(
        "SELECT * FROM students
         WHERE name LIKE ? OR email LIKE ? OR major LIKE ?
         ORDER BY id DESC
         LIMIT ? OFFSET ?"
    );
    $stmt->bindValue(1, $like, PDO::PARAM_STR);
    $stmt->bindValue(2, $like, PDO::PARAM_STR);
    $stmt->bindValue(3, $like, PDO::PARAM_STR);
    $stmt->bindValue(4, $perPage, PDO::PARAM_INT);
    $stmt->bindValue(5, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $students = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students - Student Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Search <span>Students</span></h1>
    <p>Week 13 - Task 01: Search by Name, Email, or Major</p>
</div>

<div class="container">
    <div class="card">
        <div class="toolbar">
            <a href="index.php" class="btn btn-secondary">Back to Students</a>

            <form action="search.php" method="get" class="search-form">
                <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search name, email, major...">
                <button type="submit" class="btn">Search</button>
            </form>
        </div>

        <?php if ($q === ""): ?>
            <div class="alert alert-error">Please enter a keyword to search.</div>
        <?php else: ?>
            <p style="margin-bottom:14px;color:#9ea3b8;">
                Found <strong><?= $totalResults ?></strong> result(s) for "<strong><?= htmlspecialchars($q) ?></strong>".
            </p>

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
                                <td colspan="6" style="text-align:center;color:#9ea3b8;">No matching students found.</td>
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

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <a href="search.php?q=<?= urlencode($q) ?>&amp;page=<?= $p ?>" class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>