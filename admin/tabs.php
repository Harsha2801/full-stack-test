<?php
require '../db.php';

$result = $conn->query("SELECT * FROM tabs");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Tabs</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2>Manage Tabs</h2>

    <a href="add-tab.php" class="btn btn-success mb-3">
        Add New Tab
    </a>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Icon</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php while($row = $result->fetch_assoc()) : ?>

            <tr>

                <td><?= $row['id']; ?></td>

                <td><?= $row['title']; ?></td>

                <td><?= $row['icon']; ?></td>

                <td>

                    <a href="edit-tab.php?id=<?= $row['id']; ?>"
                       class="btn btn-primary btn-sm">
                        Edit
                    </a>

                  <a href="delete-tab.php?id=<?= $row['id']; ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure?')">
   Delete
</a>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

</body>
</html>