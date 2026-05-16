<?php
   require_once("data/db.php");
   session_start();
   session_destroy();

   $limit = 5;

   $dbStatement = $db->prepare("SELECT * FROM colleges");
   $dbStatement->execute();
   $totalSchools = $dbStatement->rowCount();

   $totalPages = ceil($totalSchools / $limit);


   if(!isset($_GET['pgSection']) || !is_numeric($_GET['pgSection'])) {
       $currentPage = 1;
   } else {
       $currentPage = intval($_GET['pgSection']);
   }

   $offset = ($currentPage - 1) * $limit;

   $dbStatement = $db->prepare("SELECT * FROM colleges ORDER BY collid LIMIT :offset, :limit;");
   $dbStatement->bindParam('offset', $offset, PDO::PARAM_INT);
   $dbStatement->bindParam('limit', $limit, PDO::PARAM_INT);
   $dbStatement->execute();

//    $dbStatement->execute(['offset' => $offset, 'limit' => $limit]);
   
   $schools = $dbStatement->fetchAll();
?>


<h1>School List</h1>
<div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <a href="index.php?section=school&page=schoolCreate" class="btn btn-primary">Create School</a>
   
</div>

<table>
  <thead>
    <tr class="table-header">
      <th>School ID</th>
      <th>School Full Name</th>
      <th>School Short Name</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($schools as $school): ?>
    <tr>
      <td><?= $school['collid']; ?></td>
      <td><?= $school['collfullname']; ?></td>
      <td><?= $school['collshortname']; ?></td>
      <td>
        <div class="table-actions">
          <a href="index.php?section=school&page=schoolUpdate&collid=<?= $school['collid']; ?>" class="btn btn-info">Update</a>
          <a href="index.php?section=school&page=schoolDelete&collid=<?= $school['collid']; ?>" class="btn btn-danger">Delete</a>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

        <td colspan="2">
            <span>
                Total of: <?= $totalSchools ?> schools in the database
            </span>
        </td>
        <td colspan="2">
          <?php if($totalPages > 1): ?>  
            <?php if ($currentPage > 1): ?>
                <a href="index.php?section=school&page=schoolList&pgSection=<?= $currentPage - 1 ?>" class="btn btn-primary">Previous</a>
            <?php else: ?>
                <span>Previous</span>
            <?php endif; ?>
            <?php if ($currentPage < $totalPages): ?>
                <a href="index.php?section=school&page=schoolList&pgSection=<?= $currentPage + 1 ?>" class="btn btn-primary">Next</a>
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