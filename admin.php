<?php  
session_start();

if (isset($_SESSION['error'])) {
    echo '<p style="color: red; font-weight: bold;">' . htmlspecialchars($_SESSION['error']) . '</p>';
    unset($_SESSION['error']);
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM herbs 
            WHERE (name LIKE '%$search%' 
               OR description LIKE '%$search%' 
               OR scientificname LIKE '%$search%' 
               OR characteristics LIKE '%$search%' 
               OR uses LIKE '%$search%'
               OR precautions LIKE '%$search%' 
               OR youtube_link LIKE '%$search%' 
               OR video_path LIKE '%$search%')
            AND is_archived = FALSE
            ORDER BY name ASC";
} else {
    $sql = "SELECT * FROM herbs WHERE is_archived = FALSE ORDER BY name ASC";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🌿 Herbal Admin Panel</title>
  <link rel="stylesheet" href="style.css">

  <style>
    .archive-btn {
        background-color: #ff9800;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    
    .archive-btn:hover {
        background-color: #f57c00;
    }
    
    .nav-tabs {
        display: flex;
        margin-bottom: 20px;
        border-bottom: 1px solid #ddd;
    }
    
    .nav-tab {
        padding: 10px 20px;
        cursor: pointer;
        border: 1px solid transparent;
        border-bottom: none;
        margin-right: 5px;
        border-radius: 4px 4px 0 0;
    }
    
    .nav-tab.active {
        background-color: #4CAF50;
        color: white;
        border-color: #ddd;
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
    }
  </style>
</head>
<body>

<header class="main-header">
    <div class="header-left">
        <h1>HERBAL WONDERS</h1>
    </div>
    <nav class="header-nav">
        <a href="#" onclick="openCreateModal()">➕ Add Herb</a>
        <a href="admin.php" class="active">Manage Herb</a>
        <a href="archive.php">View Archive</a>
        <a href="main.php">Go to Main Page</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<div class="content">
  <div class="nav-tabs">
    <div class="nav-tab active" onclick="switchTab('active-herbs')">Active Herbs</div>
    <div class="nav-tab" onclick="switchTab('archived-herbs')">Archived Herbs</div>
  </div>

  <div id="active-herbs" class="tab-content active">
    <form method="GET" action="admin.php" class="search-form">
      <input type="text" name="search" placeholder="SEARCH HERBS..." value="<?= htmlspecialchars($search); ?>">
      <button type="submit">SEARCH</button>
    </form>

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
                <button type="button" class="btn edit" onclick='openEditModal(<?= htmlspecialchars($data, ENT_QUOTES) ?>)'>Edit</button>
                <a href="archive_herb.php?id=<?= $row['id'] ?>" class="btn archive-btn" onclick="return confirm('Archive this herb?')">Archive</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No herbs found.</p>
      <?php endif; ?>
    </div>
  </div>

  <div id="archived-herbs" class="tab-content">
    <!-- Archived herbs will be loaded here via AJAX or separate page -->
    <p>Switch to "Archived Herbs" tab to view and restore archived items.</p>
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
    </div>
  </div>
</div>

<!-- CREATE MODAL -->
<div id="createModal" class="modal">
  <div class="modal-content form-modal">
    <button type="button" class="close-btn" onclick="closeModal('createModal')">&times;</button>
    <h2>Add New Herb</h2>
    <form action="create.php" method="POST" enctype="multipart/form-data">
      
      <label for="create_name">Herb Name</label>
      <input type="text" id="create_name" name="name" placeholder="Herb Name" required>
      
      <label for="create_scientific">Scientific Name</label>
      <input type="text" id="create_scientific" name="scientificname" placeholder="Scientific Name">
      
      <label for="create_characteristics">Characteristics</label>
      <textarea id="create_characteristics" name="characteristics" placeholder="Characteristics"></textarea>
      
      <label for="create_uses">Uses</label>
      <textarea id="create_uses" name="uses" placeholder="Uses"></textarea>
      
      <label for="create_description">Description</label>
      <textarea id="create_description" name="description" placeholder="Description" required></textarea>
      
      <label for="create_precautions">Precautions</label>
      <textarea id="create_precautions" name="precautions" placeholder="Precautions"></textarea>
      
      <label for="create_image">Image</label>
      <input type="file" id="create_image" name="image" accept="image/*">
      
      <label for="create_video">Video</label>
      <input type="file" id="create_video" name="video_path" accept="video/*">
      
      <label for="create_youtube">YouTube Link</label>
      <input type="url" id="create_youtube" name="youtube_link" placeholder="YouTube Link">
      
<label for="create_credits">Video Credits</label>
<input type="text" id="create_credits" name="video_credits" placeholder="Name of video creator/source">

      <button type="submit" class="btn view">Save</button>
    </form>
  </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="modal">
  <div class="modal-content form-modal">
    <button type="button" class="close-btn" onclick="closeModal('editModal')">&times;</button>
    <h2>Edit Herb</h2>
    <form action="edit.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="edit_id">
      
      <label for="edit_name">Herb Name</label>
      <input type="text" id="edit_name" name="name" placeholder="Herb Name" required>
      
      <label for="edit_scientific">Scientific Name</label>
      <input type="text" id="edit_scientific" name="scientificname" placeholder="Scientific Name">
      
      <label for="edit_characteristics">Characteristics</label>
      <textarea id="edit_characteristics" name="characteristics" placeholder="Characteristics"></textarea>
      
      <label for="edit_uses">Uses</label>
      <textarea id="edit_uses" name="uses" placeholder="Uses"></textarea>
      
      <label for="edit_description">Description</label>
      <textarea id="edit_description" name="description" placeholder="Description" required></textarea>
      
      <label for="edit_precautions">Precautions</label>
      <textarea id="edit_precautions" name="precautions" placeholder="Precautions"></textarea>
      
      <label for="edit_image">Image</label>
      <input type="file" id="edit_image" name="image" accept="image/*">
      
      <label for="edit_video">Video</label>
      <input type="file" id="edit_video" name="video_path" accept="video/*">
      
      <label for="edit_youtube">YouTube Link</label>
      <input type="url" id="edit_youtube" name="youtube_link" placeholder="YouTube Link">

<label for="edit_credits">Video Credits</label>
<input type="text" id="edit_credits" name="video_credits" placeholder="Name of video creator/source">
      
      <button type="submit" class="btn view">Update</button>
    </form>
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

  document.body.classList.add('modal-open');
  document.getElementById('herbModal').style.display = 'flex';
}

function closeModal(id){
  document.getElementById(id).style.display = 'none';
  document.body.classList.remove('modal-open');
}

function openCreateModal(){
  document.getElementById('createModal').style.display = 'flex';
}

function openEditModal(data){
  document.getElementById('edit_id').value = data.id;
  document.getElementById('edit_name').value = data.name;
  document.getElementById('edit_scientific').value = data.scientificname;
  document.getElementById('edit_characteristics').value = data.characteristics;
  document.getElementById('edit_uses').value = data.uses;
  document.getElementById('edit_description').value = data.description;
  document.getElementById('edit_precautions').value = data.precautions;
  document.getElementById('edit_youtube').value = data.youtube_link;
  document.getElementById('edit_credits').value = data.video_credits || ''; // NEW LINE

  document.getElementById('editModal').style.display = 'flex';
}

function switchTab(tabName) {
  // Hide all tab contents
  document.querySelectorAll('.tab-content').forEach(tab => {
    tab.classList.remove('active');
  });
  
  // Remove active class from all tabs
  document.querySelectorAll('.nav-tab').forEach(tab => {
    tab.classList.remove('active');
  });
  
  // Show selected tab content
  document.getElementById(tabName).classList.add('active');
  
  // Add active class to clicked tab
  event.target.classList.add('active');
  
  // If archived herbs tab is clicked, redirect to archive page
  if (tabName === 'archived-herbs') {
    window.location.href = 'archive.php';
  }
}
</script>

</body>
</html>