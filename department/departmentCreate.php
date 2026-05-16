<?php
require_once("data/db.php");
session_start();
session_regenerate_id();
?>

<h1>Department Create</h1>
<span>
    <?php echo $_SESSION['messages']['createSuccess'] ?? null; ?>
    <?php echo $_SESSION['messages']['createError'] ?? null; ?>
</span>

<form action="index.php?section=department&page=processDepartmentData" method="post">
    <table>
        <tr>
            <td style="width: 10em;">Department ID:</td>
            <td style="width: 30em;">
                <input type="text" id="deptid" name="deptid"
                       value="<?= $_SESSION['old']['deptid'] ?? ''; ?>"
                       class="data-input">
            </td>
            <td>
                <span style="color:red;"><?= $_SESSION['errors']['deptid'] ?? ''; ?></span>
            </td>
        </tr>

        <tr>
            <td>Department Full Name:</td>
            <td>
                <input type="text" id="deptfullname" name="deptfullname"
                       value="<?= $_SESSION['old']['deptfullname'] ?? ''; ?>"
                       class="data-input">
            </td>
            <td>
                <span style="color:red;"><?= $_SESSION['errors']['deptfullname'] ?? ''; ?></span>
            </td>
        </tr>

        <tr>
            <td>Department Short Name:</td>
            <td>
                <input type="text" id="deptshortname" name="deptshortname"
                       value="<?= $_SESSION['old']['deptshortname'] ?? ''; ?>"
                       class="data-input">
            </td>
            <td>
                <span style="color:red;"><?= $_SESSION['errors']['deptshortname'] ?? ''; ?></span>
            </td>
        </tr>

        <tr>
            <td>College ID:</td>
            <td>
                <input type="text" id="deptcollid" name="deptcollid"
                       value="<?= $_SESSION['old']['deptcollid'] ?? ''; ?>"
                       class="data-input">
            </td>
            <td>
                <span style="color:red;"><?= $_SESSION['errors']['deptcollid'] ?? ''; ?></span>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <button type="submit" name="saveDepartment" class="btn">Save Department Entry</button>
                <button type="submit" name="clearEntries" class="btn">Reset Form</button>
                <a href="index.php?section=department&page=departmentList" class="btn btn-danger">Exit</a>
            </td>
        </tr>
    </table>
</form>
