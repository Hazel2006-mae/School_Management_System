<?php
require_once("data/db.php");
session_start();
session_regenerate_id();

$entryURL = $_SERVER['HTTP_REFERER'] ?? "index.php?section=student&page=studentCreate";

/* CLEAR FORM */
if($_POST && isset($_POST['clearEntries'])){
    $_SESSION['messages']['createSuccess'] = "";
    $_SESSION['messages']['createError'] = "";
    $_SESSION['errors'] = [];
    $_SESSION['old'] = [];

    header("Location: $entryURL", true, 302);
    exit();
}

/* SAVE NEW STUDENT */
if($_POST && isset($_POST['saveStudent'])){
    $studid        = $_POST['studid'];
    $studfirstname = $_POST['studfirstname'];
    $studlastname  = $_POST['studlastname'];
    $studmidname   = $_POST['studmidname'];
    $studcollid    = $_POST['studcollid'];
    $studcolldeptid= $_POST['studcolldeptid'];
    $studprogid    = $_POST['studprogid'];
    $studyear      = $_POST['studyear'];

    $_SESSION['errors'] = [];
    $_SESSION['old'] = $_POST;

    /* BASIC VALIDATION */
    if(!filter_var($studid, FILTER_VALIDATE_INT)){
        $_SESSION['errors']['studid'] = "Invalid Student ID";
    }
    if(empty($studfirstname)){
        $_SESSION['errors']['studfirstname'] = "First name required";
    }
    if(empty($studlastname)){
        $_SESSION['errors']['studlastname'] = "Last name required";
    }
    if(!filter_var($studyear, FILTER_VALIDATE_INT)){
        $_SESSION['errors']['studyear'] = "Invalid year level";
    }

    /* FOREIGN KEY VALIDATION */
    // Check if college exists
    $check = $db->prepare("SELECT COUNT(*) FROM colleges WHERE collid = :id");
    $check->execute(['id' => $studcollid]);
    if($check->fetchColumn() == 0){
        $_SESSION['errors']['studcollid'] = "Selected college does not exist.";
    }

    // Check if department exists
    $check = $db->prepare("SELECT COUNT(*) FROM departments WHERE deptid = :id");
    $check->execute(['id' => $studcolldeptid]);
    if($check->fetchColumn() == 0){
        $_SESSION['errors']['studcolldeptid'] = "Selected department does not exist.";
    }

    // Check if program exists
    $check = $db->prepare("SELECT COUNT(*) FROM programs WHERE progid = :id");
    $check->execute(['id' => $studprogid]);
    if($check->fetchColumn() == 0){
        $_SESSION['errors']['studprogid'] = "Selected program does not exist.";
    }

    /* INSERT IF NO ERRORS */
    if(empty($_SESSION['errors'])){
        try {
            $dbStatement = $db->prepare("
                INSERT INTO students
                (studid, studfirstname, studlastname, studmidname, studcollid, studcolldeptid, studprogid, studyear)
                VALUES
                (:studid, :studfirstname, :studlastname, :studmidname, :studcollid, :studcolldeptid, :studprogid, :studyear)
            ");

            $dbStatement->execute([
                'studid'        => $studid,
                'studfirstname' => $studfirstname,
                'studlastname'  => $studlastname,
                'studmidname'   => $studmidname,
                'studcollid'    => $studcollid,
                'studcolldeptid'=> $studcolldeptid,
                'studprogid'    => $studprogid,
                'studyear'      => $studyear
            ]);

            $_SESSION['messages']['createSuccess'] = "Student created successfully";
            $_SESSION['messages']['createError'] = "";
            $_SESSION['old'] = [];

        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                $_SESSION['errors']['studid'] = "Student ID already exists. Please use a unique ID.";
            } else {
                $_SESSION['messages']['createError'] = "Database error: " . htmlspecialchars($e->getMessage());
            }
        }
    }

    header("Location: $entryURL", true, 302);
    exit();
}
?>
