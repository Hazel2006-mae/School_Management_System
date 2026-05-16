<?php
if ($_POST) {
    $schoolID = $_POST['schoolID'] ?? null;
    $deptID   = $_POST['deptID'] ?? null;
    $origin   = $_SERVER['HTTP_REFERER'];

    if ($schoolID === null || $deptID === null) {
        header("Location: {$origin}", true, 301);
        exit();
    } else {
        header("Location: index.php?section=program&page=programList&progcollid={$schoolID}&progcolldeptid={$deptID}", true, 301);
        exit();
    }
}
