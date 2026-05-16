<?php
require_once("data/db.php");
session_start();

// Get selected school ID from URL
$schoolID = $_GET['progcollid'] ?? null;
if ($schoolID === null) {
    // If no school selected, redirect back to chooseSchoolProgram
    header("Location: index.php?section=program&page=chooseSchoolProgram");
    exit();
}

$limit = 5;

// Count total programs for the selected school
$dbStatement = $db->prepare("SELECT COUNT(*) FROM programs WHERE progcollid = :schoolID");
$dbStatement->bindParam(':schoolID', $schoolID, PDO::PARAM_INT);
$dbStatement->execute();
$totalPrograms = $dbStatement->fetchColumn();

$totalPages = ceil($totalPrograms / $limit);

// Current page
$currentPage = (isset($_GET['pgSection']) && is_numeric($_GET['pgSection'])) ? intval($_GET['pgSection']) : 1;
$offset = ($currentPage - 1) * $limit;

// Fetch programs filtered by school
$sql = "
    SELECT 
        p.progid,
        p.progfullname,
        p.progshortname,
        d.deptfullname,
        c.collfullname
    FROM programs p
    INNER JOIN departments d ON p.progcolldeptid = d.deptid
    INNER JOIN colleges c ON p.progcollid = c.collid
    WHERE p.progcollid = :schoolID
    ORDER BY p.progid
    LIMIT :offset, :limit
";
$dbStatement = $db->prepare($sql);
$dbStatement->bindParam(':schoolID', $schoolID, PDO::PARAM_INT);
$dbStatement->bindParam(':offset', $offset, PDO::PARAM_INT);
$dbStatement->bindParam(':limit', $limit, PDO::PARAM_INT);
$dbStatement->execute();

$programs = $dbStatement->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Program List</h1>
<div>
    <h2>
        <a href="index.php?section=program&page=programCreate&progcollid=<?= $schoolID ?>" class="btn btn-primary">
            Create Program
        </a>
        </a>
    <a href="index.php?section=program&page=chooseSchoolProgram" class="btn btn-secondary">
        Back
    </a>
    </h2>
</div>
<table>
  <thead>
    <tr class="table-header">
      <th>Program ID</th>
      <th>Program Full Name</th>
      <th>Program Short Name</th>
      <th>Department</th>
      <th>School</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($programs as $program): ?>
    <tr>
      <td><?= $program['progid']; ?></td>
      <td><?= htmlspecialchars($program['progfullname']); ?></td>
      <td><?= htmlspecialchars($program['progshortname']); ?></td>
      <td><?= htmlspecialchars($program['deptfullname']); ?></td>
      <td><?= htmlspecialchars($program['collfullname']); ?></td>
      <td>
        <div class="table-actions">
          <a href="index.php?section=program&page=programUpdate&progid=<?= $program['progid']; ?>" class="btn btn-info">Update</a>
          <a href="index.php?section=program&page=programDelete&progid=<?= $program['progid']; ?>" class="btn btn-danger">Delete</a>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

        <td colspan="3">
            <span>Total of: <?= $totalPrograms ?> programs for this school</span>
        </td>
        <td colspan="3">
          <?php if ($totalPages > 1): ?>  
            <?php if ($currentPage > 1): ?>
                <a href="index.php?section=program&page=programList&progcollid=<?= $schoolID ?>&pgSection=<?= $currentPage - 1 ?>" class="btn btn-primary">Previous</a>
            <?php else: ?>
                <span>Previous</span>
            <?php endif; ?>
            <?php if ($currentPage < $totalPages): ?>
                <a href="index.php?section=program&page=programList&progcollid=<?= $schoolID ?>&pgSection=<?= $currentPage + 1 ?>" class="btn btn-primary">Next</a>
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