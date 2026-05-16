<?php
require_once("data/db.php");
session_start();

// Get selected school ID from URL
$schoolID = $_GET['collid'] ?? null;
if ($schoolID === null) {
    // If no school selected, redirect back to chooseSchool
    header("Location: index.php?section=department&page=chooseSchool");
    exit();
}

$limit = 5;

// Count total departments for the selected school
$dbStatement = $db->prepare("SELECT COUNT(*) FROM departments WHERE deptcollid = :schoolID");
$dbStatement->bindParam(':schoolID', $schoolID, PDO::PARAM_INT);
$dbStatement->execute();
$totalDepartments = $dbStatement->fetchColumn();

$totalPages = ceil($totalDepartments / $limit);

// Current page
$currentPage = (isset($_GET['pgSection']) && is_numeric($_GET['pgSection'])) ? intval($_GET['pgSection']) : 1;
$offset = ($currentPage - 1) * $limit;

// Fetch departments filtered by school
$sql = "
    SELECT 
        d.deptid,
        d.deptfullname,
        d.deptshortname,
        c.collfullname
    FROM departments d
    INNER JOIN colleges c ON d.deptcollid = c.collid
    WHERE d.deptcollid = :schoolID
    ORDER BY d.deptid
    LIMIT :offset, :limit
";
$dbStatement = $db->prepare($sql);
$dbStatement->bindParam(':schoolID', $schoolID, PDO::PARAM_INT);
$dbStatement->bindParam(':offset', $offset, PDO::PARAM_INT);
$dbStatement->bindParam(':limit', $limit, PDO::PARAM_INT);
$dbStatement->execute();

$departments = $dbStatement->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Department List</h1>
<div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <a href="index.php?section=department&page=departmentCreate&collid=<?= $schoolID ?>" class="btn btn-primary">
        Create Department
    </a>
    <a href="index.php?section=department&page=chooseSchool" class="btn btn-secondary">
        Back
    </a>
</div>

<table>
  <thead>
    <tr class="table-header">
      <th>Department ID</th>
      <th>Department Full Name</th>
      <th>Department Short Name</th>
      <th>School</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($departments as $dept): ?>
    <tr>
      <td><?= $dept['deptid']; ?></td>
      <td><?= htmlspecialchars($dept['deptfullname']); ?></td>
      <td><?= htmlspecialchars($dept['deptshortname']); ?></td>
      <td><?= htmlspecialchars($dept['collfullname']); ?></td>
      <td>
        <div class="table-actions">
          <a href="index.php?section=department&page=departmentUpdate&deptid=<?= $dept['deptid']; ?>" class="btn btn-info">Update</a>
          <a href="index.php?section=department&page=departmentDelete&deptid=<?= $dept['deptid']; ?>" class="btn btn-danger">Delete</a>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

        <td colspan="3">
            <span>Total of: <?= $totalDepartments ?> departments for this school</span>
        </td>
        <td colspan="3">
          <?php if ($totalPages > 1): ?>  
            <?php if ($currentPage > 1): ?>
                <a href="index.php?section=department&page=departmentList&collid=<?= $schoolID ?>&pgSection=<?= $currentPage - 1 ?>" class="btn btn-primary">Previous</a>
            <?php else: ?>
                <span>Previous</span>
            <?php endif; ?>
            <?php if ($currentPage < $totalPages): ?>
                <a href="index.php?section=department&page=departmentList&collid=<?= $schoolID ?>&pgSection=<?= $currentPage + 1 ?>" class="btn btn-primary">Next</a>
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



    </style>