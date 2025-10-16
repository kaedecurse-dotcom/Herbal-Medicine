<?php
include 'db.php';

$limit = 12; // number of herbs per batch
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";

$offset = ($page - 1) * $limit;

if ($search !== "") {
    $sql = "SELECT * FROM herbs 
            WHERE name LIKE '%$search%' 
               OR description LIKE '%$search%' 
               OR scientificname LIKE '%$search%' 
               OR characteristics LIKE '%$search%' 
               OR uses LIKE '%$search%' 
               OR precautions LIKE '%$search%'
            ORDER BY name ASC
            LIMIT $limit OFFSET $offset";
} else {
    $sql = "SELECT * FROM herbs ORDER BY name ASC LIMIT $limit OFFSET $offset";
}

$result = $conn->query($sql);

if ($result && $result->num_rows > 0):
    while($row = $result->fetch_assoc()):
        $data = json_encode($row);
?>
<div class="herb-card">
  <div class="image">
    <?php if(!empty($row['image'])): ?>
      <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
    <?php else: ?>
      <span>No Image</span>
    <?php endif; ?>
  </div>
  <div class="herb-info">
    <h3><?= htmlspecialchars($row['name']) ?></h3>
    <p>(<?= htmlspecialchars($row['scientificname']) ?>)</p>
    <p><?= htmlspecialchars($row['uses']) ?></p>
  </div>
  <button class="view-details-btn" 
    onmouseover="changeButtonText(this)" 
    onmouseout="resetButtonText(this)" 
    onclick='openViewModal(<?= htmlspecialchars($data, ENT_QUOTES) ?>)'>View Details</button>
</div>
<?php
    endwhile;
endif;
?>
