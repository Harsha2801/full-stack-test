<?php

require '../db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM tabs WHERE id = $id");

$row = $result->fetch_assoc();

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $icon  = $_POST['icon'];

    $conn->query("
        UPDATE tabs
        SET
            title='$title',
            icon='$icon'
        WHERE id=$id
    ");

    header("Location: tabs.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Tab</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <h2>Edit Tab</h2>

    <form method="POST">

        <div class="mb-3">

            <label>Title</label>

            <input
                type="text"
                name="title"
                value="<?= $row['title']; ?>"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Icon</label>

            <input
                type="text"
                name="icon"
                value="<?= $row['icon']; ?>"
                class="form-control"
                required>

        </div>

        <button
            type="submit"
            name="update"
            class="btn btn-primary">

            Update Tab

        </button>

    </form>

</div>

</body>
</html>