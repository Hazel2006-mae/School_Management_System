<?php
require_once("data/db.php");
session_start();
session_destroy();

// Fetch all schools
$stmt = $db->prepare("SELECT collid, collfullname FROM colleges");
$stmt->execute();
$schools = $stmt->fetchAll();

// If a school is selected (via GET), fetch its departments
$departments = [];
$schoolID = $_GET['schoolID'] ?? null;
if ($schoolID) {
    $stmt = $db->prepare("SELECT deptid, deptfullname FROM departments WHERE deptcollid = ?");
    $stmt->execute([$schoolID]);
    $departments = $stmt->fetchAll();
}
?>

<h1>Select School and Department</h1>

<!-- First form: Select School -->
<form action="index.php" method="get">
    <input type="hidden" name="section" value="program">
    <input type="hidden" name="page" value="chooseSchoolProgram">
    
    <select name="schoolID" id="schoolID" required>
        <option value="" selected hidden disabled>Select School</option>
        <?php foreach ($schools as $school): ?>
            <option value="<?= $school['collid']; ?>"
                <?= ($schoolID == $school['collid']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($school['collfullname']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-info">Select School</button>
</form>

<!-- Second form: Select Department (only shown after school is chosen) -->
<?php if (!empty($departments)): ?>
<form action="index.php?section=program&page=processProgramSchoolChoice" method="post">
   
    <select name="deptID" id="deptID" required>
        <option value="" selected hidden disabled>Select Department</option>
        <?php foreach ($departments as $dept): ?>
            <option value="<?= $dept['deptid']; ?>"><?= htmlspecialchars($dept['deptfullname']); ?></option>
        <?php endforeach; ?>
    </select>
    <!-- Hidden field to carry schoolID forward -->
    <input type="hidden" name="schoolID" value="<?= $schoolID ?>">
    <button type="submit" class="btn btn-info">Select Department</button>
</form>
<?php endif; ?>
