<?php
include 'db.php';
$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🌿 Herbal Wonders</title>
<link rel="stylesheet" href="stylemain.css">
<style>
/* CARD INFO STYLING */
.herb-info h3 {
  font-size: 30px;
  margin: 0;
  color: #2e7d32;
  text-transform: uppercase;
  word-break: break-word; /* ensures long words wrap */
}
.herb-info p:nth-child(2){
  font-size: 25px;
  margin: 0;
  color: #2e7d32;
  word-break: break-word;
}
.herb-info p:nth-child(3){
  margin-top: 10px;
  color: #38383e;
  text-transform: uppercase;
  text-align: center;
  font-size: 18px;
  word-break: break-word;
}

/* MODAL HEADING */
.modal-content h2{
  text-align:center;
  color:#2e7d32;
  font-size:3rem;
  margin-bottom:5px;
  font-family:'Georgia', serif;
  font-weight:bold;
  line-height:40px;
  text-transform:uppercase;
}

/* LOADING SPINNER */
#loading {
  text-align: center;
  margin: 20px;
  display: none;
}
#loading .spinner {
  border: 5px solid #f3f3f3;
  border-top: 5px solid #2e7d32;
  border-radius: 50%;
  width: 50px;
  height: 50px;
  animation: spin 1s linear infinite;
  margin: auto;
}
@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>
</head>
<body>

<header>
  <h1 onclick="window.location.href='main.php'">Herbal Wonders</h1>
  <nav>
    <a href="#">Safety Info</a>
    <a href="login.php">Admin Login</a>
  </nav>
</header>

<div class="search-wrapper">
  <h2 onclick="window.location.href='main.php'">HERBAL WONDERS</h2>
  <form id="searchForm">
    <div class="search-box">
      <input type="text" name="search" id="searchInput" placeholder="Search by name, disease, or description" value="<?= htmlspecialchars($search); ?>">
      <button type="submit">Search</button>
    </div>
  </form>
</div>

<div class="cards-container" id="cardsContainer">
  <!-- Cards will be loaded here -->
</div>

<div id="loading"><div class="spinner"></div></div>

<!-- MODAL -->
<div id="herbModal" class="modal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('herbModal')">&times;</button>
    <div class="left-page">
      <img id="modalImage" src="" alt="Herb Image">
      <h2 id="modalName"></h2>
      <div class="modal-section"><p><strong>Scientific Name:</strong> <span id="modalScientific"></span></p></div>
      <div class="modal-section"><p><strong>Characteristics:</strong> <span id="modalCharacteristics"></span></p></div>
    </div>
    <div class="right-page">
      <div class="modal-section"><p><strong>Description:</strong> <span id="modalDescription"></span></p></div>
      <div class="modal-section"><video id="modalVideo" controls></video></div>
      <div class="modal-section"><p><strong>Uses:</strong> <span id="modalUses"></span></p></div>
      <div class="modal-section"><p><strong>Precautions:</strong> <span id="modalPrecautions"></span></p></div>
      <div class="modal-section"><a id="modalYoutube" href="#" target="_blank">Watch on YouTube</a></div>
    </div>
    <div class="left-page-shadow-left"></div>
    <div class="left-page-shadow-right"></div>
    <div class="right-page-shadow-left"></div>
    <div class="right-page-shadow-right"></div>
  </div>
</div>

<script>
let page = 1;
let loading = false;
let lastPage = false;

function fetchHerbs(reset=false){
  if(loading || lastPage) return;
  loading = true;
  document.getElementById('loading').style.display = 'block';

  const search = document.getElementById('searchInput').value;
  fetch(`load_herbs.php?page=${page}&search=${encodeURIComponent(search)}`)
    .then(res => res.text())
    .then(data => {
      if(reset) document.getElementById('cardsContainer').innerHTML = '';
      if(data.trim() === '') {
        lastPage = true;
      } else {
        document.getElementById('cardsContainer').insertAdjacentHTML('beforeend', data);
        page++;
      }
      loading = false;
      document.getElementById('loading').style.display = 'none';
    });
}

// Infinite scroll
window.addEventListener('scroll', () => {
  if(window.innerHeight + window.scrollY >= document.body.offsetHeight - 100){
    fetchHerbs();
  }
});

// Search
document.getElementById('searchForm').addEventListener('submit', (e)=>{
  e.preventDefault();
  page = 1;
  lastPage = false;
  fetchHerbs(true);
});

// MODAL FUNCTIONS
function openViewModal(data){
  document.getElementById('modalName').innerText = data.name;
  document.getElementById('modalScientific').innerText = data.scientificname;
  document.getElementById('modalCharacteristics').innerText = data.characteristics;
  document.getElementById('modalDescription').innerText = data.description;
  document.getElementById('modalUses').innerText = data.uses;
  document.getElementById('modalPrecautions').innerText = data.precautions;

  const img=document.getElementById('modalImage');
  img.src=data.image||''; img.style.display=data.image?'block':'none';

  const video=document.getElementById('modalVideo');
  if(data.video_path){video.src=data.video_path;video.style.display='block';video.load();}
  else{video.style.display='none';}

  const yt=document.getElementById('modalYoutube');
  if(data.youtube_link){yt.href=data.youtube_link;yt.style.display='inline-block';}
  else{yt.style.display='none';}

  document.body.classList.add('modal-open');
  document.getElementById('herbModal').style.display='flex';
}
function closeModal(id){
  document.getElementById(id).style.display='none';
  document.body.classList.remove('modal-open');
}
function changeButtonText(button){button.textContent='Click me !';}
function resetButtonText(button){button.textContent='View Details';}

// Initial load
fetchHerbs();
</script>
</body>
</html>
