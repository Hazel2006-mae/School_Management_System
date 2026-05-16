<?php
require_once("data/db.php");
session_start();
session_destroy();

// Fetch schools
$stmt = $db->prepare("SELECT collid, collfullname FROM colleges");
$stmt->execute();
$schools = $stmt->fetchAll();

$schoolID = $_GET['schoolID'] ?? null;
$deptID   = $_GET['deptID'] ?? null;

// Fetch departments if school chosen
$departments = [];
if ($schoolID) {
    $stmt = $db->prepare("SELECT deptid, deptfullname FROM departments WHERE deptcollid = ?");
    $stmt->execute([$schoolID]);
    $departments = $stmt->fetchAll();
}

// Fetch programs if department chosen
$programs = [];
if ($deptID) {
    $stmt = $db->prepare("SELECT progid, progfullname FROM programs WHERE progcolldeptid = ?");
    $stmt->execute([$deptID]);
    $programs = $stmt->fetchAll();
}
?>

<h1>Select School, Department, and Program</h1>

<!-- Select School -->
<form action="index.php" method="get">
    <input type="hidden" name="section" value="student">
    <input type="hidden" name="page" value="chooseSchoolStudent">
   
    <select name="schoolID" required>
        <option value="" disabled selected>Select School</option>
        <?php foreach ($schools as $school): ?>
            <option value="<?= $school['collid']; ?>" <?= ($schoolID == $school['collid']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($school['collfullname']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-info">Select School</button>
</form>

<!-- Select Department -->
<?php if (!empty($departments)): ?>
<form action="index.php" method="get">
    <input type="hidden" name="section" value="student">
    <input type="hidden" name="page" value="chooseSchoolStudent">
    <input type="hidden" name="schoolID" value="<?= $schoolID ?>">
    
    <select name="deptID" required>
        <option value="" disabled selected>Select Department</option>
        <?php foreach ($departments as $dept): ?>
            <option value="<?= $dept['deptid']; ?>" <?= ($deptID == $dept['deptid']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($dept['deptfullname']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-info">Select Department</button>
</form>
<?php endif; ?>

<!-- Select Program -->
<?php if (!empty($programs)): ?>
<form action="index.php?section=student&page=processStudentSchoolChoice" method="post">
    <select name="progID" required>
        <option value="" disabled selected>Select Program</option>
        <?php foreach ($programs as $prog): ?>
            <option value="<?= $prog['progid']; ?>"><?= htmlspecialchars($prog['progfullname']); ?></option>
        <?php endforeach; ?>
    </select>
    <input type="hidden" name="schoolID" value="<?= $schoolID ?>">
    <input type="hidden" name="deptID" value="<?= $deptID ?>">
    <button type="submit" class="btn btn-info">Select Program</button>
</form>
<?php endif; ?>
