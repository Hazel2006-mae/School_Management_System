<?php
    require_once("data/db.php");
    session_start();
    session_regenerate_id();

    $studentID = $_GET['studid'];

    $dbStatement = $db->prepare("SELECT * FROM students WHERE studid = :studentID");
    $dbStatement->execute(['studentID' => $studentID]);
    $student = $dbStatement->fetch();
?>
<h1>Student Delete</h1>
<span>
    <?php echo $_SESSION['messages']['updateSuccess'] ?? null; ?>
    <?php echo $_SESSION['messages']['updateError'] ?? null; ?>
</span>
<form action="index.php?section=student&page=processStudentChanges" method="post">
    <table>
        <tr>
            <td style="width: 10em;">Student ID:</td>
            <td style="width: 30em;">
                <input type="text" id="studentID" name="studentID" 
                       value="<?php echo $student['studid']; ?>" 
                       readonly class="data-input">
            </td>
        </tr>
        <tr>
            <td>First Name:</td>
            <td>
                <input type="text" id="studfirstname" name="studfirstname" 
                       value="<?php echo $student['studfirstname']; ?>" 
                       readonly class="data-input">
            </td>
        </tr>
        <tr>
            <td>Last Name:</td>
            <td>
                <input type="text" id="studlastname" name="studlastname" 
                       value="<?php echo $student['studlastname']; ?>" 
                       readonly class="data-input">
            </td>
        </tr>
        <tr>
            <td>Middle Name:</td>
            <td>
                <input type="text" id="studmidname" name="studmidname" 
                       value="<?php echo $student['studmidname']; ?>" 
                       readonly class="data-input">
            </td>
        </tr>
        <tr>
            <td>Year Level:</td>
            <td>
                <input type="text" id="studyear" name="studyear" 
                       value="<?php echo $student['studyear']; ?>" 
                       readonly class="data-input">
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <a href="index.php?section=student&page=studentList" class="btn btn-primary">
                    Cancel Operation
                </a>
                <button type="submit" name="confirmDeleteStudent" class="btn btn-danger">
                    Confirm Operation
                </button>
            </td>
        </tr>
    </table>
</form>