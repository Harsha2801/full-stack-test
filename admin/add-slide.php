<?php

require '../db.php';

if(isset($_POST['submit'])){

    $tab_id = $_POST['tab_id'];
    $tag_line = $_POST['tag_line'];
    $heading = $_POST['heading'];
    $button_text = $_POST['button_text'];
    $sort_order = $_POST['sort_order'];

    $image = $_FILES['image']['name'];

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "../assets/images/".$image
    );

    $stmt = $conn->prepare("
        INSERT INTO slides
        (
            tab_id,
            tag_line,
            heading,
            button_text,
            image,
            sort_order
        )
        VALUES (?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "issssi",
        $tab_id,
        $tag_line,
        $heading,
        $button_text,
        $image,
        $sort_order
    );

    $stmt->execute();

    header("Location: slides.php");
}

$tabs = $conn->query("SELECT * FROM tabs");
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Slide</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h1>Add Slide</h1>

<form method="POST" enctype="multipart/form-data">

<select
name="tab_id"
class="form-control mb-3"
required>

<?php while($tab = $tabs->fetch_assoc()): ?>

<option value="<?= $tab['id']; ?>">
<?= $tab['title']; ?>
</option>

<?php endwhile; ?>

</select>

<input
type="text"
name="tag_line"
class="form-control mb-3"
placeholder="Tag Line"
required>

<input
type="text"
name="heading"
class="form-control mb-3"
placeholder="Heading"
required>

<input
type="text"
name="button_text"
class="form-control mb-3"
placeholder="Button Text"
required>

<input
type="number"
name="sort_order"
class="form-control mb-3"
placeholder="Sort Order"
required>

<input
type="file"
name="image"
class="form-control mb-3"
required>

<button
type="submit"
name="submit"
class="btn btn-success">
Save
</button>

</form>

</div>

</body>
</html>