<?php
require_once("data/db.php");
session_start();

// Get selected school, department, and program IDs
$schoolID = $_GET['collid'] ?? null;
$deptID   = $_GET['deptid'] ?? null;
$progID   = $_GET['progid'] ?? null;

if ($schoolID === null || $deptID === null || $progID === null) {
    header("Location: index.php?section=student&page=chooseSchoolStudent");
    exit();
}

$limit = 5;

// Count total students for this program
$dbStatement = $db->prepare("
    SELECT COUNT(*) 
    FROM students 
    WHERE studcollid = :schoolID 
      AND studcolldeptid = :deptID 
      AND studprogid = :progID
");
$dbStatement->bindParam(':schoolID', $schoolID, PDO::PARAM_INT);
$dbStatement->bindParam(':deptID', $deptID, PDO::PARAM_INT);
$dbStatement->bindParam(':progID', $progID, PDO::PARAM_INT);
$dbStatement->execute();
$totalStudents = $dbStatement->fetchColumn();

$totalPages = ceil($totalStudents / $limit);
$currentPage = (isset($_GET['pgSection']) && is_numeric($_GET['pgSection'])) ? intval($_GET['pgSection']) : 1;
$offset = ($currentPage - 1) * $limit;

// Fetch students filtered by school + department + program
$sql = "
    SELECT 
        s.studid,
        s.studfirstname,
        s.studlastname,
        s.studmidname,
        s.studyear,
        c.collshortname,
        d.deptshortname,
        p.progshortname
    FROM students s
    LEFT JOIN colleges c ON s.studcollid = c.collid
    LEFT JOIN departments d ON s.studcolldeptid = d.deptid
    LEFT JOIN programs p ON s.studprogid = p.progid
    WHERE s.studcollid = :schoolID 
      AND s.studcolldeptid = :deptID 
      AND s.studprogid = :progID
    ORDER BY s.studid
    LIMIT :offset, :limit
";
$dbStatement = $db->prepare($sql);
$dbStatement->bindParam(':schoolID', $schoolID, PDO::PARAM_INT);
$dbStatement->bindParam(':deptID', $deptID, PDO::PARAM_INT);
$dbStatement->bindParam(':progID', $progID, PDO::PARAM_INT);
$dbStatement->bindParam(':offset', $offset, PDO::PARAM_INT);
$dbStatement->bindParam(':limit', $limit, PDO::PARAM_INT);
$dbStatement->execute();
$students = $dbStatement->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Student List</h1>

<div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <a href="index.php?section=student&page=studentCreate&collid=<?= $schoolID ?>&deptid=<?= $deptID ?>&progid=<?= $progID ?>" class="btn btn-primary">
        Create Student
    </a>
    <a href="index.php?section=student&page=chooseSchoolStudent" class="btn btn-secondary">
        Back
    </a>
</div>


<table>
  <thead>
    <tr class="table-header">
      <th>ID</th>
      <th>Name</th>
      <th>College</th>
      <th>Department</th>
      <th>Program</th>
      <th>Year</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($students as $student): ?>
    <tr>
      <td><?= $student['studid']; ?></td>
      <td>
        <?= $student['studlastname']; ?>,
        <?= $student['studfirstname']; ?>
        <?= $student['studmidname']; ?>
      </td>
      <td><?= $student['collshortname']; ?></td>
      <td><?= $student['deptshortname']; ?></td>
      <td><?= $student['progshortname']; ?></td>
      <td><?= $student['studyear']; ?></td>
      <td>
        <div class="table-actions">
          <a href="index.php?section=student&page=studentUpdate&studid=<?= $student['studid']; ?>" class="btn btn-info">Update</a>
          <a href="index.php?section=student&page=studentDelete&studid=<?= $student['studid']; ?>" class="btn btn-danger">Delete</a>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>


<tr>
<td colspan="3">
Total of: <?= $totalStudents ?> students for this program
</td>

<td colspan="4">
<?php if($totalPages > 1): ?>
    <?php if ($currentPage > 1): ?>
        <a href="index.php?section=student&page=studentList&collid=<?= $schoolID ?>&deptid=<?= $deptID ?>&progid=<?= $progID ?>&pgSection=<?= $currentPage - 1 ?>" class="btn btn-primary">Previous</a>
    <?php else: ?>
        <span>Previous</span>
    <?php endif; ?>

    <?php if ($currentPage < $totalPages): ?>
        <a href="index.php?section=student&page=studentList&collid=<?= $schoolID ?>&deptid=<?= $deptID ?>&progid=<?= $progID ?>&pgSection=<?= $currentPage + 1 ?>" class="btn btn-primary">Next</a>
    <?php else: ?>
        <span>Next</span>
    <?php endif; ?>
<?php endif; ?>
</td>
</tr>
</table>

<style>
table th, table td {
    padding: 10px 12px;
    text-align: left;
    vertical-align: middle;  
}


.table-actions {
    display: flex;
    gap: 6px;
    justify-content: center;
}

.table-actions .btn {
    padding: 6px 12px;       
    font-size: 0.9rem;       
    margin: 0;
    min-width: 70px;        
    text-align: center;
}

/* Green header row */
.table-header {
    background-color: #16a34a;
    color: #ffffff;
}

/* Table cells alignment */
table th, table td {
    padding: 10px 12px;
    text-align: left;
    vertical-align: middle;
}

/* Action buttons */
.table-actions {
    display: flex;
    gap: 6px;
    justify-content: center;
}

.table-actions .btn {
    padding: 6px 12px;
    font-size: 0.9rem;
    margin: 0;
    min-width: 70px;
    text-align: center;
}

    </style>