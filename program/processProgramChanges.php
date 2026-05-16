<?php
require_once("data/db.php");

session_start();

$entryURL = $_SERVER['HTTP_REFERER'] ?? "index.php?section=program&page=programList";


if($_POST && isset($_POST['clearChanges'])){

    $_SESSION['errors']['programFullName'] = "";
    $_SESSION['errors']['programShortName'] = "";
    $_SESSION['messages']['updateSuccess'] = "";
    $_SESSION['messages']['updateError'] = "";

    header("Location: $entryURL", true, 302);
    exit();
}



if($_POST && isset($_POST['saveChanges'])){

    $programID = $_POST['programID'];
    $programFullName = $_POST['programFullName'];
    $programShortName = $_POST['programShortName'];

    $_SESSION['errors'] = [];

    if(filter_input(INPUT_POST,'programFullName', FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false){
        $_SESSION['errors']['programFullName'] = "Invalid Full Name entry.";
    } else {
        $_SESSION['errors']['programFullName'] = "";
    }

    if(filter_input(INPUT_POST,'programShortName', FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false){
        $_SESSION['errors']['programShortName'] = "Invalid Short Name entry.";
    } else {
        $_SESSION['errors']['programShortName'] = "";
    }

    if(empty($_SESSION['errors']['programFullName']) && empty($_SESSION['errors']['programShortName'])){

        $dbStatement = $db->prepare(
            'UPDATE programs 
             SET progfullname = ?, progshortname = ? 
             WHERE progid = ?'
        );

        $dbResult = $dbStatement->execute([
            $programFullName,
            $programShortName,
            $programID
        ]);

        if($dbResult){
            $_SESSION['messages']['updateSuccess'] = "Program updated successfully";
            $_SESSION['messages']['updateError'] = "";
        } else {
            $_SESSION['messages']['updateError'] = "Failed to update program";
            $_SESSION['messages']['updateSuccess'] = "";
        }
    }

    header("Location: $entryURL", true, 302);
    exit();
}



if($_POST && isset($_POST['confirmDeleteProgram'])){

    $programID = $_POST['programID'];

    $dbStatement = $db->prepare(
        "DELETE FROM programs WHERE progid = ?"
    );

    $dbResult = $dbStatement->execute([$programID]);

    if($dbResult){
        $_SESSION['messages']['updateSuccess'] = "Program deleted successfully";
        $_SESSION['messages']['updateError'] = "";
    } else {
        $_SESSION['messages']['updateError'] = "Failed to delete program";
        $_SESSION['messages']['updateSuccess'] = "";
    }

    header("Location: index.php?section=program&page=programList", true, 302);
    exit();
}

?>