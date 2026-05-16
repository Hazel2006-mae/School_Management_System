<?php
require_once("data/db.php");
session_start();
session_regenerate_id();

$studentID = $_GET['studid'];

$dbStatement = $db->prepare(
    "SELECT * FROM students WHERE studid = :studentID"
);
$dbStatement->execute(['studentID' => $studentID]);
$student = $dbStatement->fetch();
?>
<h1>Student Update</h1>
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
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['studfirstname'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td>Last Name:</td>
            <td>
                <input type="text" id="studlastname" name="studlastname"
                       value="<?php echo $student['studlastname']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['studlastname'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td>Middle Name:</td>
            <td>
                <input type="text" id="studmidname" name="studmidname"
                       value="<?php echo $student['studmidname']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['studmidname'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td>College ID:</td>
            <td>
                <input type="text" id="studcollid" name="studcollid"
                       value="<?php echo $student['studcollid']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['studcollid'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td>Department ID:</td>
            <td>
                <input type="text" id="studcolldeptid" name="studcolldeptid"
                       value="<?php echo $student['studcolldeptid']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['studcolldeptid'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td>Program ID:</td>
            <td>
                <input type="text" id="studprogid" name="studprogid"
                       value="<?php echo $student['studprogid']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['studprogid'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td>Year Level:</td>
            <td>
                <input type="text" id="studyear" name="studyear"
                       value="<?php echo $student['studyear']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['studyear'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <button type="submit" name="saveChanges" class="btn">
                    Update Student Entry
                </button>

                <button type="submit" name="clearChanges" class="btn">
                    Reset Form
                </button>

                <a href="index.php?section=student&page=studentList"
                   class="btn btn-danger">
                    Exit
                </a>
            </td>
        </tr>
    </table>
</form>