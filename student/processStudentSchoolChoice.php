<?php
if ($_POST) {
    $schoolID = $_POST['schoolID'] ?? null;
    $deptID   = $_POST['deptID'] ?? null;
    $progID   = $_POST['progID'] ?? null;

    if ($schoolID && $deptID && $progID) {
        // Make sure 'studentList' matches your actual file name
        header("Location: index.php?section=student&page=studentList&collid={$schoolID}&deptid={$deptID}&progid={$progID}", true, 301);
        exit();
    } else {
        header("Location: index.php?section=student&page=chooseSchoolStudent", true, 301);
        exit();
    }
}
