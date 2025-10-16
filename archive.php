<?php  
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Handle restore action
if (isset($_GET['restore_id'])) {
    $restore_id = $_GET['restore_id'];
    $sql = "UPDATE herbs SET is_archived = FALSE WHERE id = $restore_id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: archive.php?message=restored");
        exit();
    } else {
        echo "Error restoring record: " . $conn->error;
    }
}

// Handle permanent delete action
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM herbs WHERE id = $delete_id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: archive.php?message=deleted");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

// Get archived herbs
$sql = "SELECT * FROM herbs WHERE is_archived = TRUE ORDER BY name ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🌿 Archived Herbs</title>
  <link rel="stylesheet" href="style.css">
  
  <style>
    .restore-btn {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    
    .restore-btn:hover {
        background-color: #45a049;
    }
    
    .delete-btn {
        background-color: #d32f2f;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    
    .delete-btn:hover {
        background-color: #b71c1c;
    }
    
    .message {
        padding: 10px;
        margin: 10px 0;
        border-radius: 4px;
        text-align: center;
    }
    
    .success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .warning {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
        margin: 20px 0;
        padding: 15px;
        border-radius: 5px;
    }
  </style>
</head>
<body>

<header class="main-header">
    <div class="header-left">
        <h1>HERBAL WONDERS - ARCHIVE</h1>
    </div>
    <nav class="header-nav">
        <a href="admin.php">Manage Herb</a>
        <a href="archive.php" class="active">View Archive</a>
        <a href="main.php">Go to Main Page</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<div class="content">
  <h2>Archived Herbs</h2>
  
  <?php if (isset($_GET['message']) && $_GET['message'] == 'restored'): ?>
    <div class="message success">
      Herb successfully restored!
    </div>
  <?php endif; ?>
  
  <?php if (isset($_GET['message']) && $_GET['message'] == 'deleted'): ?>
    <div class="message success">
      Herb permanently deleted!
    </div>
  <?php endif; ?>
  
  <div class="warning">
    <strong>⚠️ Warning:</strong> This page shows archived herbs. You can restore them or permanently delete them. 
    <strong>Permanent deletion cannot be undone!</strong>
  </div>
  
  <div class="cards-container">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): $data = json_encode($row); ?>
        <div class="herb-card">
          <div class="image">
            <?php if (!empty($row['image'])): ?>
              <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
            <?php else: ?>
              <span>No Image</span>
            <?php endif; ?>
          </div>
          <div class="herb-info">
            <h3><?= htmlspecialchars($row['name']) ?></h3>
            <p class="scientific-name">(<?= htmlspecialchars($row['scientificname']) ?>)</p>
            <p><?= htmlspecialchars($row['uses']) ?></p>
            <div class="card-buttons">
              <button type="button" class="btn view" onclick='openViewModal(<?= htmlspecialchars($data, ENT_QUOTES) ?>)'>View</button>
              <a href="archive.php?restore_id=<?= $row['id'] ?>" class="btn restore-btn" onclick="return confirm('Restore this herb back to active list?')">Restore</a>
              <a href="archive.php?delete_id=<?= $row['id'] ?>" class="btn delete-btn" onclick="return confirm('⚠️ WARNING: This will PERMANENTLY DELETE this herb!\\n\\nThis action cannot be undone!\\n\\nAre you absolutely sure?')">Delete Permanently</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No archived herbs found.</p>
    <?php endif; ?>
  </div>
  
  <div style="text-align: center; margin-top: 20px;">
    <a href="admin.php" class="btn view">Back to Admin Panel</a>
  </div>
</div>

<!-- VIEW MODAL -->
<div id="herbModal" class="modal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('herbModal')">&times;</button>

    <div class="modal-left">
      <img id="modalImage" src="" alt="Herb Image">
      <h2 id="modalName"></h2>
      <div class="modal-section"><p><strong>Scientific Name:</strong> <span id="modalScientific"></span></p></div>
      <div class="modal-section"><p><strong>Characteristics:</strong> <span id="modalCharacteristics"></span></p></div>
    </div>

    <div class="modal-right">
      <div class="modal-section"><p><strong>Description:</strong> <span id="modalDescription"></span></p></div>
      <div class="modal-section"><video id="modalVideo" controls><source src="" type="video/mp4"></video></div>
      <div class="modal-section"><p><strong>Uses:</strong> <span id="modalUses"></span></p></div>
      <div class="modal-section"><p><strong>Precautions:</strong> <span id="modalPrecautions"></span></p></div>
      <div class="modal-section"><button id="modalYoutubeBtn" class="youtube-btn">Watch on YouTube</button></div>
      <div class="modal-section" id="creditsSection" style="display: none;">
        <p><strong>Video Credits:</strong> <span id="modalCredits"></span></p>
      </div>
    </div>
  </div>
</div>

<script>
// MODAL FUNCTIONS
function openViewModal(data){
  document.getElementById('modalName').innerText = data.name;
  document.getElementById('modalScientific').innerText = data.scientificname;
  document.getElementById('modalCharacteristics').innerText = data.characteristics;
  document.getElementById('modalDescription').innerText = data.description;
  document.getElementById('modalUses').innerText = data.uses;
  document.getElementById('modalPrecautions').innerText = data.precautions;

  const img = document.getElementById('modalImage');
  if (data.image && data.image.trim() !== "") {
    img.src = data.image;
    img.style.display = 'block';
  } else {
    img.style.display = 'none';
  }

  const video = document.getElementById('modalVideo');
  const source = video.querySelector('source');
  if (data.video_path && data.video_path.trim() !== "") {
    source.src = data.video_path;
    video.load();
    video.style.display = 'block';
  } else {
    video.style.display = 'none';
  }

  const ytBtn = document.getElementById('modalYoutubeBtn');
  if (data.youtube_link && data.youtube_link.trim() !== "") {
    ytBtn.style.display = 'inline-block';
    ytBtn.onclick = function() {
      window.open(data.youtube_link, '_blank');
    };
  } else {
    ytBtn.style.display = 'none';
  }

  // Handle video credits
  const creditsSection = document.getElementById('creditsSection');
  const creditsSpan = document.getElementById('modalCredits');
  if (data.video_credits && data.video_credits.trim() !== "") {
    creditsSpan.innerText = data.video_credits;
    creditsSection.style.display = 'block';
  } else {
    creditsSection.style.display = 'none';
  }

  document.body.classList.add('modal-open');
  document.getElementById('herbModal').style.display = 'flex';
}

function closeModal(id){
  document.getElementById(id).style.display = 'none';
  document.body.classList.remove('modal-open');
}
</script>

</body>
</html>