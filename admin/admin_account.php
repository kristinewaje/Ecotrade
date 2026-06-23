<?php
session_start();
require '../includes/connection.php';

// ✅ Verify admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// ✅ Handle AJAX update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['field'], $_POST['value'])) {
    header('Content-Type: application/json');

    $field = $_POST['field'];
    $value = trim($_POST['value']);

    // Allowed editable fields
    $allowed_fields = ['username', 'email', 'number', 'gender', 'birth_date', 'avatar'];

    if (!in_array($field, $allowed_fields)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid field']);
        exit();
    }

    $stmt = $conn->prepare("UPDATE admins SET $field = ? WHERE id = ?");
    $stmt->bind_param("si", $value, $admin_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => ucfirst($field) . ' updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database update failed']);
    }
    exit();
}

// ✅ Handle avatar save
if (isset($_POST['avatar']) && !isset($_POST['field'])) {
    $avatar = $_POST['avatar'];
    $stmt = $conn->prepare("UPDATE admins SET avatar = ? WHERE id = ?");
    $stmt->bind_param("si", $avatar, $admin_id);
    $stmt->execute();
    header("Location: admin_account.php");
    exit();
}

// ✅ Fetch admin data
$stmt = $conn->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Settings</title>
  <link rel="stylesheet" href="/eco_trades/assets/css/user/user_profile.css">

</head>

<div class="dashboard-river">

  <div class="dashboard-container">

    <div class="dashboard">

      <div class="ui-row-1">

      <div class="logo-comp" style="display: flex; align-items: center; gap: 10px;">
 
 <a href="/eco_trades/admin/admin_dash.php " style="display: flex; align-items: center; text-decoration: none;">
   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
     <path d="M10 6 L6 10 L10 14" stroke="#526E48" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
     <path d="M6 10 H15 C18 10 18 17 15 17" stroke="#526E48" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
   </svg>
 </a>

 <!-- Logo Text -->
 <a href="/eco_trades/admin/admin_dash.php" style="text-decoration: none; color: inherit;">
   <p style="margin: 0;">EcoTrade</p>
 </a>
</div>
      </div>

      
<!-- Sidebar-->
      <div class="ui-row-2">

        <div class="left-sidebar">

        <a href="../admin/admin_dash.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293l6-6zm5-.793V6l-2-2V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5z" />
              <path fill-rule="evenodd" d="M7.293 1.5a1 1 0 0 1 1.414 0l6.647 6.646a.5.5 0 0 1-.708.708L8 2.207 1.354 8.854a.5.5 0 1 1-.708-.708L7.293 1.5z" />
            </svg>
        </a>
          </div>
 <!-- Leaderboard-->
       <a href="../admin/ad_leaderboard.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-bar-chart-fill" viewBox="0 0 16 16">
              <path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2z" />
            </svg>
       </a>    
          </div>

<!-- Bottles-->
       <a href="../admin/admin_total_bottles.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M120 0l80 0c13.3 0 24 10.7 24 24l0 40L96 64l0-40c0-13.3 10.7-24 24-24zM32 167.5c0-19.5 10-37.6 26.6-47.9l15.8-9.9C88.7 100.7 105.2 96 122.1 96l75.8 0c16.9 0 33.4 4.7 47.7 13.7l15.8 9.9C278 129.9 288 148 288 167.5c0 17-7.5 32.3-19.4 42.6C280.6 221.7 288 238 288 256c0 19.1-8.4 36.3-21.7 48c13.3 11.7 21.7 28.9 21.7 48s-8.4 36.3-21.7 48c13.3 11.7 21.7 28.9 21.7 48c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64c0-19.1 8.4-36.3 21.7-48C40.4 388.3 32 371.1 32 352s8.4-36.3 21.7-48C40.4 292.3 32 275.1 32 256c0-18 7.4-34.3 19.4-45.9C39.5 199.7 32 184.5 32 167.5zM96 240c0 8.8 7.2 16 16 16l96 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0c-8.8 0-16 7.2-16 16zm16 112c-8.8 0-16 7.2-16 16s7.2 16 16 16l96 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0z"/></svg>
            </svg>
      </a>
          </div>

<!-- Missions-->
          <a href="../admin/admin_mission.php"  rel="noopener noreferrer" style="text-decoration: none;">
           <div>
           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M152.1 38.2c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L7 113C-2.3 103.6-2.3 88.4 7 79s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zm0 160c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L7 273c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zM224 96c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zm0 160c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zM160 416c0-17.7 14.3-32 32-32l288 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-288 0c-17.7 0-32-14.3-32-32zM48 368a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/></svg>
              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
            </a>
          </div>

<!-- Supply-->
       <a href="../admin/s_supply.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
             <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
               <path d="M8.21.5a.5.5 0 0 1 .58 0l7 4a.5.5 0 0 1 .21.42v6a.5.5 0 0 1-.21.42l-7 4a.5.5 0 0 1-.58 0l-7-4A.5.5 0 0 1 .5 11V5a.5.5 0 0 1 .21-.42l7-4zM1 5.383V11l6 3.428V8.81L1 5.383zm7-3.234L2.067 5 8 8.81 13.933 5 8 2.149zM15 5.383 9 8.81v5.618l6-3.428V5.383z"/>
             </svg>
        </a>
          </div>

 <!-- Reviews-->          
        <a href="../admin/admin_reviews.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
        </a>    
          </div>

        </div>

    
      
     <div class="main-content">
<div class="cards">
  <!-- Profile Card -->
  <div class="card profile-card">
    <img id="profilePic"
         src="../assets/img/admin_avatar/<?= htmlspecialchars($admin['avatar'] ?? 'default.png') ?>"
         alt="Profile Picture">
    <button id="openModalBtn">Choose Avatar</button>
    <button onclick="removePicture()">Remove</button>
  </div>

  <!-- Info Card -->
  <div class="card info-card">
    <h3>Admin Information</h3>
    <?php if ($admin): ?>
      <div class="info-row">
        <span class="info-label">Admin ID</span>
        <span class="info-value"><?= htmlspecialchars($admin['id']) ?></span>
      </div>

      <div class="info-row">
        <span class="info-label">Username</span>
        <span class="info-value" data-field="username"><?= htmlspecialchars($admin['username']) ?></span>
        <span class="edit-icon">&#x270E;</span>
      </div>

      <div class="info-row">
        <span class="info-label">Email</span>
        <span class="info-value" data-field="email"><?= htmlspecialchars($admin['email'] ?? 'Not set') ?></span>
        <span class="edit-icon">&#x270E;</span>
      </div>

      <div class="info-row">
        <span class="info-label">Phone Number</span>
        <span class="info-value" data-field="number"><?= htmlspecialchars($admin['number'] ?? 'Not set') ?></span>
        <span class="edit-icon">&#x270E;</span>
      </div>

      <div class="info-row">
        <span class="info-label">Gender</span>
        <span class="info-value" data-field="gender"><?= htmlspecialchars($admin['gender'] ?? 'Not set') ?></span>
        <span class="edit-icon">&#x270E;</span>
      </div>

      <div class="info-row">
        <span class="info-label">Birth Date</span>
        <span class="info-value" data-field="birth_date"><?= htmlspecialchars($admin['birth_date'] ?? 'Not set') ?></span>
        <span class="edit-icon">&#x270E;</span>
      </div>

      <div class="info-row">
        <span class="info-label">Points</span>
        <span class="info-value"><?= htmlspecialchars($admin['points']) ?></span>
      </div>

      <div class="info-row">
        <span class="info-label">Active Status</span>
        <span class="info-value"><?= $admin['is_active'] ? 'Active' : 'Inactive' ?></span>
      </div>
    <?php else: ?>
      <p>Admin not found.</p>
    <?php endif; ?>
  </div>
</div>

<!-- Avatar Modal -->
<div class="modal" id="avatarModal">
  <div class="modal-content">
    <h3>Choose Your Avatar</h3>
    <form method="POST" action="">
      <div class="avatar-grid">
        <label class="avatar-option">
          <input type="radio" name="avatar" value="avatar1.png" required>
          <img src="../assets/img/admin_avatar/avatar1.png" alt="Avatar 1">
        </label>
        <label class="avatar-option">
          <input type="radio" name="avatar" value="avatar2.png">
          <img src="../assets/img/admin_avatar/avatar2.png" alt="Avatar 2">
        </label>
        <label class="avatar-option">
          <input type="radio" name="avatar" value="avatar3.png">
          <img src="../assets/img/admin_avatar/avatar3.png" alt="Avatar 3">
        </label>
        <label class="avatar-option">
          <input type="radio" name="avatar" value="avatar4.png">
          <img src="../assets/img/admin_avatar/avatar4.png" alt="Avatar 3">
        </label>
      </div>
      <button type="submit" class="close-btn">Save</button>
      <button type="button" class="close-btn" id="closeModalBtn">Close</button>
    </form>
  </div>
</div>
</div>


<script>
// Inline edit functionality
document.querySelectorAll(".edit-icon").forEach(icon => {
  icon.addEventListener("click", function () {
    const row = this.closest(".info-row");
    const valueSpan = row.querySelector(".info-value");
    const currentValue = valueSpan.textContent.trim();
    const field = valueSpan.dataset.field;

    valueSpan.innerHTML = `<input class="edit-input" type="text" value="${currentValue}">`;
    this.outerHTML = `<button class="save-btn" data-field="${field}">Save</button>`;

    row.querySelector(".save-btn").addEventListener("click", function () {
      const input = row.querySelector(".edit-input");
      const newValue = input.value.trim() || currentValue;

      fetch('admin_account.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `field=${encodeURIComponent(field)}&value=${encodeURIComponent(newValue)}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === "success") {
          valueSpan.textContent = newValue;
          this.outerHTML = `<span class="edit-icon">&#x270E;</span>`;
          alert(data.message);
        } else {
          alert(data.message);
        }
      })
      .catch(() => alert("Update failed."));
    });
  });
});

/// ==== ELEMENTS ====
const openModalBtn = document.getElementById("openModalBtn");
const closeModalBtn = document.getElementById("closeModalBtn");
const avatarModal = document.getElementById("avatarModal");
const profilePic = document.getElementById("profilePic");

// ==== OPEN MODAL ====
openModalBtn.addEventListener("click", () => {
  avatarModal.style.display = "flex"; // show modal
  document.body.style.overflow = "hidden"; // prevent background scroll
});

// ==== CLOSE MODAL ====
closeModalBtn.addEventListener("click", () => {
  avatarModal.style.display = "none";
  document.body.style.overflow = "auto";
});

// Close when clicking outside modal content
window.addEventListener("click", (event) => {
  if (event.target === avatarModal) {
    avatarModal.style.display = "none";
    document.body.style.overflow = "auto";
  }
});

// ==== REMOVE PICTURE ====
function removePicture() {
  // Set profile picture to default
  profilePic.src = "../assets/img/avatars/default.png";

  // Optional: send AJAX to save removal in DB
  fetch("./remove_avatar.php", {
    method: "POST"
  })
  .then(response => response.text())
  .then(data => {
    console.log("Avatar removed:", data);
  })
  .catch(err => console.error("Error removing avatar:", err));
}
</script>



</body>
</html>
