<?php
require_once("data/db.php");
session_start();
session_regenerate_id();

$deptID = $_GET['deptid'];

$dbStatement = $db->prepare(
    "SELECT * FROM departments WHERE deptid = :deptID"
);
$dbStatement->execute(['deptID' => $deptID]);
$department = $dbStatement->fetch();
?>
<h1>Department Update</h1>
<span>
    <?php echo $_SESSION['messages']['updateSuccess'] ?? null; ?>
    <?php echo $_SESSION['messages']['updateError'] ?? null; ?>
</span>
<form action="index.php?section=department&page=processDepartmentChanges" method="post">
    <table>
        <tr>
            <td style="width: 10em;">Department ID:</td>
            <td style="width: 30em;">
                <input type="text" id="deptID" name="deptID"
                       value="<?php echo $department['deptid']; ?>"
                       readonly class="data-input">
            </td>
        </tr>

        <tr>
            <td>Department Full Name:</td>
            <td>
                <input type="text" id="deptfullname" name="deptfullname"
                       value="<?php echo $department['deptfullname']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['deptfullname'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td>Department Short Name:</td>
            <td>
                <input type="text" id="deptshortname" name="deptshortname"
                       value="<?php echo $department['deptshortname']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['deptshortname'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td>College ID:</td>
            <td>
                <input type="text" id="deptcollid" name="deptcollid"
                       value="<?php echo $department['deptcollid']; ?>"
                       class="data-input">
            </td>
            <td>
                <span>
                    <?php echo $_SESSION['errors']['deptcollid'] ?? null; ?>
                </span>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <button type="submit" name="saveChanges" class="btn">
                    Update Department Entry
                </button>

                <button type="submit" name="clearChanges" class="btn">
                    Reset Form
                </button>

                <a href="index.php?section=department&page=departmentList"
                   class="btn btn-danger">
                    Exit
                </a>
            </td>
        </tr>
    </table>
</form>