<?php
require '../db.php';

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $icon  = $_POST['icon'];

    $sql = "INSERT INTO tabs(title, icon)
            VALUES('$title', '$icon')";

    if($conn->query($sql))
    {
        header("Location: tabs.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Tab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2>Add New Tab</h2>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">
                Title
            </label>

            <input
                type="text"
                name="title"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Icon File Name
            </label>

            <input
                type="text"
                name="icon"
                class="form-control"
                placeholder="DL-learning.svg"
                required>
        </div>

        <button
            type="submit"
            name="submit"
            class="btn btn-success">

            Save Tab

        </button>

    </form>

</div>

</body>
</html>