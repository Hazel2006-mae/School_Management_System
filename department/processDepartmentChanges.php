<?php
require_once("data/db.php");

session_start();

$entryURL = $_SERVER['HTTP_REFERER'] ?? "index.php?section=department&page=departmentList";

/* CLEAR CHANGES */
if ($_POST && isset($_POST['clearChanges'])) {
    $_SESSION['errors']['deptfullname'] = "";
    $_SESSION['errors']['deptshortname'] = "";
    $_SESSION['errors']['deptcollid'] = "";
    $_SESSION['messages']['updateSuccess'] = "";
    $_SESSION['messages']['updateError'] = "";

    header("Location: $entryURL", true, 302);
    exit();
}

/* SAVE CHANGES (Update Department) */
if ($_POST && isset($_POST['saveChanges'])) {
    $deptID        = $_POST['deptID'];
    $deptfullname  = $_POST['deptfullname'];
    $deptshortname = $_POST['deptshortname'];
    $deptcollid    = $_POST['deptcollid'];

    $_SESSION['errors'] = [];

    // Validation
    if (filter_input(INPUT_POST, 'deptfullname', FILTER_VALIDATE_REGEXP, ["options" => ["regexp" => "/^[A-z\s\-]+$/"]]) === false) {
        $_SESSION['errors']['deptfullname'] = "Invalid Full Name entry.";
    } else {
        $_SESSION['errors']['deptfullname'] = "";
    }

    if (!empty($deptshortname) && filter_input(INPUT_POST, 'deptshortname', FILTER_VALIDATE_REGEXP, ["options" => ["regexp" => "/^[A-z\s\-]+$/"]]) === false) {
        $_SESSION['errors']['deptshortname'] = "Invalid Short Name entry.";
    } else {
        $_SESSION['errors']['deptshortname'] = "";
    }

    if (filter_var($deptcollid, FILTER_VALIDATE_INT) === false) {
        $_SESSION['errors']['deptcollid'] = "Invalid College ID.";
    } else {
        $_SESSION['errors']['deptcollid'] = "";
    }

    if (empty($_SESSION['errors']['deptfullname']) && empty($_SESSION['errors']['deptshortname']) && empty($_SESSION['errors']['deptcollid'])) {
        $dbStatement = $db->prepare(
            'UPDATE departments
             SET deptfullname = ?, deptshortname = ?, deptcollid = ?
             WHERE deptid = ?'
        );

        $dbResult = $dbStatement->execute([
            $deptfullname,
            $deptshortname,
            $deptcollid,
            $deptID
        ]);

        if ($dbResult) {
            $_SESSION['messages']['updateSuccess'] = "Department updated successfully";
            $_SESSION['messages']['updateError'] = "";
        } else {
            $_SESSION['messages']['updateError'] = "Failed to update department";
            $_SESSION['messages']['updateSuccess'] = "";
        }
    }

    header("Location: $entryURL", true, 302);
    exit();
}

/* DELETE DEPARTMENT */
if ($_POST && isset($_POST['confirmDeleteDepartment'])) {
    $deptID = $_POST['deptID'];

    $dbStatement = $db->prepare(
        "DELETE FROM departments WHERE deptid = ?"
    );

    $dbResult = $dbStatement->execute([$deptID]);

    if ($dbResult) {
        $_SESSION['messages']['updateSuccess'] = "Department deleted successfully";
        $_SESSION['messages']['updateError'] = "";
    } else {
        $_SESSION['messages']['updateError'] = "Failed to delete department";
        $_SESSION['messages']['updateSuccess'] = "";
    }

    header("Location: index.php?section=department&page=departmentList", true, 302);
    exit();
}
?>