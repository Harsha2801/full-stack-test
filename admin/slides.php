<?php

require '../db.php';

$result = $conn->query("
    SELECT s.*, t.title AS tab_title
    FROM slides s
    LEFT JOIN tabs t ON s.tab_id = t.id
    ORDER BY s.tab_id, s.sort_order
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Slides</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h1>Manage Slides</h1>

<a href="add-slide.php" class="btn btn-success mb-3">
Add New Slide
</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Tab</th>
<th>Heading</th>
<th>Image</th>
<th>Sort Order</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['tab_title']; ?></td>

<td><?= $row['heading']; ?></td>

<td>
<img
src="../assets/images/<?= $row['image']; ?>"
width="80">
</td>

<td><?= $row['sort_order']; ?></td>

<td>

<a
href="edit-slide.php?id=<?= $row['id']; ?>"
class="btn btn-primary btn-sm">
Edit
</a>

<a
href="delete-slide.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Slide?')">
Delete
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>