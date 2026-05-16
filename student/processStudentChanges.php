<?php
require_once("data/db.php");
session_start();

$entryURL = $_SERVER['HTTP_REFERER'] ?? "index.php?section=student&page=studentList";

/* CLEAR CHANGES */
if ($_POST && isset($_POST['clearChanges'])) {
    $_SESSION['errors'] = [];
    $_SESSION['messages']['updateSuccess'] = "";
    $_SESSION['messages']['updateError'] = "";

    header("Location: $entryURL", true, 302);
    exit();
}

/* SAVE CHANGES (Update Student) */
if ($_POST && isset($_POST['saveChanges'])) {
    $studentID      = $_POST['studentID'];
    $studfirstname  = $_POST['studfirstname'];
    $studlastname   = $_POST['studlastname'];
    $studmidname    = $_POST['studmidname'];
    $studcollid     = $_POST['studcollid'];
    $studcolldeptid = $_POST['studcolldeptid'];
    $studprogid     = $_POST['studprogid'];
    $studyear       = $_POST['studyear'];

    $_SESSION['errors'] = [];

    // Basic validation
    if (!filter_var($studentID, FILTER_VALIDATE_INT)) {
        $_SESSION['errors']['studentID'] = "Invalid Student ID.";
    }
    if (empty($studfirstname)) {
        $_SESSION['errors']['studfirstname'] = "First name required.";
    }
    if (empty($studlastname)) {
        $_SESSION['errors']['studlastname'] = "Last name required.";
    }
    if (!filter_var($studyear, FILTER_VALIDATE_INT)) {
        $_SESSION['errors']['studyear'] = "Invalid year level.";
    }

    if (empty($_SESSION['errors'])) {
        $dbStatement = $db->prepare(
            "UPDATE students
             SET studfirstname = ?, studlastname = ?, studmidname = ?, 
                 studcollid = ?, studcolldeptid = ?, studprogid = ?, studyear = ?
             WHERE studid = ?"
        );

        $dbResult = $dbStatement->execute([
            $studfirstname,
            $studlastname,
            $studmidname,
            $studcollid,
            $studcolldeptid,
            $studprogid,
            $studyear,
            $studentID
        ]);

        if ($dbResult) {
            $_SESSION['messages']['updateSuccess'] = "Student updated successfully.";
            $_SESSION['messages']['updateError'] = "";
        } else {
            $_SESSION['messages']['updateError'] = "Failed to update student.";
            $_SESSION['messages']['updateSuccess'] = "";
        }
    }

    header("Location: $entryURL", true, 302);
    exit();
}

/* DELETE STUDENT */
if ($_POST && isset($_POST['confirmDeleteStudent'])) {
    $studentID = $_POST['studentID'];

    $dbStatement = $db->prepare("DELETE FROM students WHERE studid = ?");
    $dbResult = $dbStatement->execute([$studentID]);

    if ($dbResult) {
        $_SESSION['messages']['updateSuccess'] = "Student deleted successfully.";
        $_SESSION['messages']['updateError'] = "";
    } else {
        $_SESSION['messages']['updateError'] = "Failed to delete student.";
        $_SESSION['messages']['updateSuccess'] = "";
    }

    header("Location: index.php?section=student&page=studentList", true, 302);
    exit();
}
?>