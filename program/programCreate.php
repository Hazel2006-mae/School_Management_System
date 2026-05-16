<?php
   session_start();
   session_regenerate_id();
?>

<h1>Program Create</h1>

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

<form action="index.php?section=program&page=processProgramData" method="post">
    <table>
        <tr>
            <td style="width: 10em;">Program ID:</td>
            <td style="width: 30em;">
                <input type="text" id="programID" name="programID"
                       value="<?= $_SESSION['input']['programID'] ?? ''; ?>"
                       class="data-input">
            </td>
            <td>
                <span style="color:red;"><?= $_SESSION['errors']['programID'] ?? ''; ?></span>
            </td>
        </tr>
        <tr>
            <td>Program Full Name:</td>
            <td>
                <input type="text" id="programFullName" name="programFullName"
                       value="<?= $_SESSION['input']['programFullName'] ?? ''; ?>"
                       class="data-input">
            </td>
            <td>
                <span style="color:red;"><?= $_SESSION['errors']['programFullName'] ?? ''; ?></span>
            </td>
        </tr>
        <tr>
            <td>Program Short Name:</td>
            <td>
                <input type="text" id="programShortName" name="programShortName"
                       value="<?= $_SESSION['input']['programShortName'] ?? ''; ?>"
                       class="data-input">
            </td>
            <td>
                <span style="color:red;"><?= $_SESSION['errors']['programShortName'] ?? ''; ?></span>
            </td>
        </tr>
        <tr>
            <td>College:</td>
            <td>
                <select id="programCollege" name="programCollege" class="data-input">
                    <?php
                    require_once("data/db.php");
                    $stmt = $db->query("SELECT collid, collfullname FROM colleges ORDER BY collfullname");
                    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $college) {
                        $selected = ($_SESSION['input']['programCollege'] ?? '') == $college['collid'] ? "selected" : "";
                        echo "<option value='{$college['collid']}' $selected>{$college['collfullname']}</option>";
                    }
                    ?>
                </select>
            </td>
            <td>
                <span style="color:red;"><?= $_SESSION['errors']['programCollege'] ?? ''; ?></span>
            </td>
        </tr>
        <tr>
            <td>Department:</td>
            <td>
                <select id="programDepartment" name="programDepartment" class="data-input">
                    <?php
                    $stmt = $db->query("SELECT deptid, deptfullname FROM departments ORDER BY deptfullname");
                    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $dept) {
                        $selected = ($_SESSION['input']['programDepartment'] ?? '') == $dept['deptid'] ? "selected" : "";
                        echo "<option value='{$dept['deptid']}' $selected>{$dept['deptfullname']}</option>";
                    }
                    ?>
                </select>
            </td>
            <td>
                <span style="color:red;"><?= $_SESSION['errors']['programDepartment'] ?? ''; ?></span>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <button type="submit" name="saveNewProgramEntry" class="btn">
                    Save New Program Entry
                </button>
                <button type="submit" name="clearEntries" class="btn">
                    Reset Form
                </button>
                <a href="index.php?section=program&page=programList" class="btn btn-danger">
                    Exit
                </a>
            </td>
        </tr>
    </table>
</form>