<?php
require_once("data/db.php");

session_start();
session_regenerate_id();

$entryURL = $_SERVER['HTTP_REFERER'] ?? "index.php?section=program&page=programCreate";

// Ensure errors array exists
if (!isset($_SESSION['errors'])) {
    $_SESSION['errors'] = [];
}

if ($_POST && isset($_POST['clearEntries'])) {
    $_SESSION['input'] = [];
    $_SESSION['messages']['createSuccess'] = "";
    $_SESSION['messages']['createError'] = "";
    $_SESSION['errors'] = [];

    header("Location: $entryURL", true, 302);
    exit;
}

if ($_POST && isset($_POST['saveNewProgramEntry'])) {
    $programID         = $_POST['programID'];
    $programFullName   = $_POST['programFullName'];
    $programShortName  = $_POST['programShortName'];
    $programCollege    = $_POST['programCollege'];
    $programDepartment = $_POST['programDepartment'];

    $_SESSION['input'] = [
        'programID'         => $programID,
        'programFullName'   => $programFullName,
        'programShortName'  => $programShortName,
        'programCollege'    => $programCollege,
        'programDepartment' => $programDepartment
    ];

    // Validation
    $_SESSION['errors'] = [];

    if (filter_input(INPUT_POST, 'programID', FILTER_VALIDATE_INT) === false) {
        $_SESSION['errors']['programID'] = "Invalid ID entry or format";
    }
    if (filter_input(INPUT_POST, 'programFullName', FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false) {
        $_SESSION['errors']['programFullName'] = "Invalid Full Name entry or format";
    }
    if (filter_input(INPUT_POST, 'programShortName', FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false) {
        $_SESSION['errors']['programShortName'] = "Invalid Short Name entry or format";
    }
    if (empty($programCollege)) {
        $_SESSION['errors']['programCollege'] = "College is required.";
    }
    if (empty($programDepartment)) {
        $_SESSION['errors']['programDepartment'] = "Department is required.";
    }

    if (empty($_SESSION['errors'])) {
        try {
            $stmt = $db->prepare("
                INSERT INTO programs (progid, progfullname, progshortname, progcollid, progcolldeptid)
                VALUES (:progid, :progfullname, :progshortname, :progcollid, :progcolldeptid)
            ");
            $stmt->execute([
                'progid'         => $programID,
                'progfullname'   => $programFullName,
                'progshortname'  => $programShortName,
                'progcollid'     => $programCollege,
                'progcolldeptid' => $programDepartment
            ]);

            $_SESSION['messages']['createSuccess'] = "Program entry created successfully!";
            $_SESSION['messages']['createError'] = "";
            $_SESSION['input'] = [];

        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                // Duplicate primary key error
                $_SESSION['errors']['programID'] = "Program ID already exists. Please use a unique ID.";
            } else {
                $_SESSION['messages']['createError'] = "Database error: " . htmlspecialchars($e->getMessage());
            }
        }
    } else {
        $_SESSION['messages']['createError'] = "Please fix the errors below.";
        $_SESSION['messages']['createSuccess'] = "";
    }

    header("Location: $entryURL", true, 302);
    exit;
}
?>
