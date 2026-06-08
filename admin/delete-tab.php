<?php

require '../db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM tabs WHERE id = $id");

header("Location: tabs.php");
exit;