<?php
require_once("data/db.php");
session_start();
session_regenerate_id();

/* LOAD DROPDOWNS */
$colleges    = $db->query("SELECT * FROM colleges ORDER BY collfullname")->fetchAll();
$departments = $db->query("SELECT * FROM departments ORDER BY deptfullname")->fetchAll();
$programs    = $db->query("SELECT * FROM programs ORDER BY progfullname")->fetchAll();
?>

<h1>Create Student</h1>

<!-- Success/Error Messages -->
<div>
    <?php if (!empty($_SESSION['messages']['createSuccess'])): ?>
        <p style="color: green; font-weight: bold;">
            <?= $_SESSION['messages']['createSuccess']; ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($_SESSION['messages']['createError'])): ?>
        <p style="color: red; font-weight: bold;">
            <?= $_SESSION['messages']['createError']; ?>
        </p>
    <?php endif; ?>
</div>

<form action="index.php?section=student&page=processStudentData" method="post">
<table>
    <tr>
        <td>Student ID:</td>
        <td>
            <input type="text" name="studid" class="data-input"
                   value="<?= $_SESSION['old']['studid'] ?? '' ?>">
            <span style="color:red;"><?= $_SESSION['errors']['studid'] ?? '' ?></span>
        </td>
    </tr>
    <tr>
        <td>First Name:</td>
        <td>
            <input type="text" name="studfirstname" class="data-input"
                   value="<?= $_SESSION['old']['studfirstname'] ?? '' ?>">
            <span style="color:red;"><?= $_SESSION['errors']['studfirstname'] ?? '' ?></span>
        </td>
    </tr>
    <tr>
        <td>Last Name:</td>
        <td>
            <input type="text" name="studlastname" class="data-input"
                   value="<?= $_SESSION['old']['studlastname'] ?? '' ?>">
            <span style="color:red;"><?= $_SESSION['errors']['studlastname'] ?? '' ?></span>
        </td>
    </tr>
    <tr>
        <td>Middle Name:</td>
        <td>
            <input type="text" name="studmidname" class="data-input"
                   value="<?= $_SESSION['old']['studmidname'] ?? '' ?>">
        </td>
    </tr>
    <tr>
        <td>College:</td>
        <td>
            <select name="studcollid" class="data-input">
                <?php foreach($colleges as $college): ?>
                    <option value="<?= $college['collid']; ?>"
                        <?= ($_SESSION['old']['studcollid'] ?? '') == $college['collid'] ? 'selected' : '' ?>>
                        <?= $college['collshortname']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span style="color:red;"><?= $_SESSION['errors']['studcollid'] ?? '' ?></span>
        </td>
    </tr>
    <tr>
        <td>Department:</td>
        <td>
            <select name="studcolldeptid" class="data-input">
                <?php foreach($departments as $dept): ?>
                    <option value="<?= $dept['deptid']; ?>"
                        <?= ($_SESSION['old']['studcolldeptid'] ?? '') == $dept['deptid'] ? 'selected' : '' ?>>
                        <?= $dept['deptfullname']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span style="color:red;"><?= $_SESSION['errors']['studcolldeptid'] ?? '' ?></span>
        </td>
    </tr>
    <tr>
        <td>Program:</td>
        <td>
            <select name="studprogid" class="data-input">
                <?php foreach($programs as $prog): ?>
                    <option value="<?= $prog['progid']; ?>"
                        <?= ($_SESSION['old']['studprogid'] ?? '') == $prog['progid'] ? 'selected' : '' ?>>
                        <?= $prog['progshortname']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span style="color:red;"><?= $_SESSION['errors']['studprogid'] ?? '' ?></span>
        </td>
    </tr>
    <tr>
        <td>Year Level:</td>
        <td>
            <input type="number" name="studyear" class="data-input"
                   value="<?= $_SESSION['old']['studyear'] ?? '' ?>">
            <span style="color:red;"><?= $_SESSION['errors']['studyear'] ?? '' ?></span>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <div style="display:flex; gap:10px;">
                <button type="submit" name="saveStudent" class="btn btn-primary">Create Student</button>
                <button type="submit" name="clearEntries" class="btn btn-secondary">Reset Form</button>
                <a href="index.php?section=student&page=studentList" class="btn btn-danger">Exit</a>
            </div>
        </td>
    </tr>
</table>
</form>
