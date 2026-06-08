<?php

require '../db.php';

$id = $_GET['id'];

$slide = $conn->query("
    SELECT *
    FROM slides
    WHERE id = $id
")->fetch_assoc();

$tabs = $conn->query("SELECT * FROM tabs");

if(isset($_POST['update'])){

    $tab_id = $_POST['tab_id'];
    $tag_line = $_POST['tag_line'];
    $heading = $_POST['heading'];
    $button_text = $_POST['button_text'];
    $sort_order = $_POST['sort_order'];

    $image = $slide['image'];

    if(!empty($_FILES['image']['name'])){

        $image = $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../assets/images/".$image
        );
    }

    $stmt = $conn->prepare("
        UPDATE slides
        SET
        tab_id=?,
        tag_line=?,
        heading=?,
        button_text=?,
        image=?,
        sort_order=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "issssii",
        $tab_id,
        $tag_line,
        $heading,
        $button_text,
        $image,
        $sort_order,
        $id
    );

    $stmt->execute();

    header("Location: slides.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Slide</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h1>Edit Slide</h1>

<form method="POST" enctype="multipart/form-data">

<select
name="tab_id"
class="form-control mb-3">

<?php while($tab = $tabs->fetch_assoc()): ?>

<option
value="<?= $tab['id']; ?>"
<?= $slide['tab_id']==$tab['id']?'selected':'';?>>

<?= $tab['title']; ?>

</option>

<?php endwhile; ?>

</select>

<input
type="text"
name="tag_line"
value="<?= $slide['tag_line']; ?>"
class="form-control mb-3">

<input
type="text"
name="heading"
value="<?= $slide['heading']; ?>"
class="form-control mb-3">

<input
type="text"
name="button_text"
value="<?= $slide['button_text']; ?>"
class="form-control mb-3">

<input
type="number"
name="sort_order"
value="<?= $slide['sort_order']; ?>"
class="form-control mb-3">

<input
type="file"
name="image"
class="form-control mb-3">

<button
type="submit"
name="update"
class="btn btn-primary">
Update
</button>

</form>

</div>

</body>
</html>