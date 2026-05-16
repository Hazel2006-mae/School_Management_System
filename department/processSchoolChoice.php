<?php
if ($_POST) {
    $schoolID = $_POST['schoolID'] ?? null;
    $origin   = $_SERVER['HTTP_REFERER'];

    if ($schoolID === null) {
        header("Location: {$origin}", true, 301);
        exit();
    } else {
        header("Location: index.php?section=department&page=departmentList&collid={$schoolID}", true, 301);
        exit();
    }
}
