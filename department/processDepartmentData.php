<?php
require_once("data/db.php");
session_start();
session_regenerate_id();

$entryURL = $_SERVER['HTTP_REFERER'] ?? "index.php?section=department&page=departmentCreate";

if($_POST && isset($_POST['clearEntries'])){
    $_SESSION['old'] = [];
    $_SESSION['messages']['createSuccess'] = "";
    $_SESSION['messages']['createError'] = "";
    $_SESSION['errors'] = [];
    header("Location: $entryURL", true, 302);
    exit();
}

if($_POST && isset($_POST['saveDepartment'])){
    $deptid        = $_POST['deptid'];
    $deptfullname  = $_POST['deptfullname'];
    $deptshortname = $_POST['deptshortname'];
    $deptcollid    = $_POST['deptcollid'];

    $_SESSION['old'] = $_POST;
    $_SESSION['errors'] = [];

    // Validation
    if(filter_input(INPUT_POST,'deptid', FILTER_VALIDATE_INT) === false){
        $_SESSION['errors']['deptid'] = "Invalid ID entry or format";
    }
    if(filter_input(INPUT_POST,'deptfullname', FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false){
        $_SESSION['errors']['deptfullname'] = "Invalid Full Name entry or format";
    }
    if(filter_input(INPUT_POST,'deptshortname', FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false){
        $_SESSION['errors']['deptshortname'] = "Invalid Short Name entry or format";
    }
    if(empty($deptcollid)){
        $_SESSION['errors']['deptcollid'] = "College ID is required.";
    }

    if(empty($_SESSION['errors'])){
        try {
            $stmt = $db->prepare("
                INSERT INTO departments (deptid, deptfullname, deptshortname, deptcollid)
                VALUES (:deptid, :deptfullname, :deptshortname, :deptcollid)
            ");
            $stmt->execute([
                'deptid'        => $deptid,
                'deptfullname'  => $deptfullname,
                'deptshortname' => $deptshortname,
                'deptcollid'    => $deptcollid
            ]);

            $_SESSION['messages']['createSuccess'] = "Department entry created successfully";
            $_SESSION['messages']['createError'] = "";
            $_SESSION['old'] = [];

        } catch (PDOException $e) {
            if ($e->getCode() == "23000" && strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $_SESSION['errors']['deptid'] = "Department ID already exists. Please use a unique ID.";
            } elseif ($e->getCode() == "23000" && strpos($e->getMessage(), 'foreign key constraint fails') !== false) {
                $_SESSION['messages']['createError'] = "Invalid College ID. Please select a valid school.";
            } else {
                $_SESSION['messages']['createError'] = "Database error: " . htmlspecialchars($e->getMessage());
            }
        }
    } else {
        $_SESSION['messages']['createError'] = "Please fix the errors below.";
    }

    header("Location: $entryURL", true, 302);
    exit();
}
