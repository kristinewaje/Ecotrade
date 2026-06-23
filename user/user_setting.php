<?php
session_start();

// If the user is not logged in, redirect to login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

include '../includes/connection.php'; // your DB connection file

$userId = $_SESSION['user'];   // store the user id from the session

// Fetch full user info
$sql  = "SELECT id, account_id, full_name, birth_date, gender,
                email, number, affiliation, points, total_bottles, avatar
         FROM user
         WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Settings</title>
  <link rel="stylesheet" href="/eco_trades/assets/css/base.css">
  <link rel="stylesheet" href="/eco_trades/assets/css/user/user_profile.css">

</head>

<div class="dashboard-river">

  <div class="dashboard-container">

    <div class="dashboard">

      <div class="ui-row-1">

      <div class="logo-comp" style="display: flex; align-items: center; gap: 10px;">
 
 <a href="/eco_trades/user/user_dash.php " style="display: flex; align-items: center; text-decoration: none;">
   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
     <path d="M10 6 L6 10 L10 14" stroke="#526E48" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
     <path d="M6 10 H15 C18 10 18 17 15 17" stroke="#526E48" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
   </svg>
 </a>

 <!-- Logo Text -->
 <a href="/eco_trades/user/user_dash.php" style="text-decoration: none; color: inherit;">
   <p style="margin: 0;">EcoTrade</p>
 </a>
</div>
      </div>

      <div class="ui-row-2">

        <div class="left-sidebar">

       
        
       
        <a href="../user/user_dash.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293l6-6zm5-.793V6l-2-2V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5z" />
              <path fill-rule="evenodd" d="M7.293 1.5a1 1 0 0 1 1.414 0l6.647 6.646a.5.5 0 0 1-.708.708L8 2.207 1.354 8.854a.5.5 0 1 1-.708-.708L7.293 1.5z" />
            </svg>
            </a>
          </div>


          <a href="mission.php"  rel="noopener noreferrer" style="text-decoration: none;">
           <div>
           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M152.1 38.2c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L7 113C-2.3 103.6-2.3 88.4 7 79s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zm0 160c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L7 273c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zM224 96c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zm0 160c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zM160 416c0-17.7 14.3-32 32-32l288 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-288 0c-17.7 0-32-14.3-32-32zM48 368a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/></svg>
              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
            </a>
          </div>
         


          <a href="../user/user_leaderboard.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-bar-chart-fill" viewBox="0 0 16 16">
              <path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2z" />
            </svg>
            </a>
          </div>

          <a href="../user/user_rating.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
            </a>
          </div>


           <!-- Help Icon -->
           <a href="information.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336l24 0 0-64-24 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l48 0c13.3 0 24 10.7 24 24l0 88 8 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-80 0c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/></svg>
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
                 src="../assets/img/avatars/<?= htmlspecialchars($user['avatar'] ?? 'default.png') ?>"
                 alt="Profile Picture">

            <button id="openModalBtn">Choose Avatar</button>
            <button onclick="removePicture()">Remove</button>
          </div>

             <!-- Info Card -->
      <div class="card info-card">
        <h3>Account Information</h3>
        <?php if($user): ?>
          <div class="info-row">
            <span class="info-label">Account ID</span>
            <span class="info-value"><?= htmlspecialchars($user['account_id']) ?></span>
          </div>

          <div class="info-row">
            <span class="info-label">Full Name</span>
            <span class="info-value" data-field="full_name"><?= htmlspecialchars($user['full_name']) ?></span>
            <span class="edit-icon">&#x270E;</span>
          </div>

          <div class="info-row">
            <span class="info-label">Birth Date</span>
            <span class="info-value" data-field="birth_date"><?= htmlspecialchars($user['birth_date']) ?></span>
            <span class="edit-icon">&#x270E;</span>
          </div>

          <div class="info-row">
            <span class="info-label">Gender</span>
            <span class="info-value" data-field="gender"><?= htmlspecialchars($user['gender']) ?></span>
            <span class="edit-icon">&#x270E;</span>
          </div>

          <div class="info-row">
            <span class="info-label">Phone Number</span>
            <span class="info-value" data-field="number"><?= htmlspecialchars($user['number']) ?></span>
            <span class="edit-icon">&#x270E;</span>
          </div>

          <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value" data-field="email"><?= htmlspecialchars($user['email']) ?></span>
            <span class="edit-icon">&#x270E;</span>
          </div>

          <div class="info-row">
            <span class="info-label">Affiliation</span>
            <span class="info-value"><?= htmlspecialchars($user['affiliation']) ?></span>
            
          </div>

          <!-- Non-editable fields -->
          <div class="info-row">
            <span class="info-label">Points</span>
            <span class="info-value"><?= htmlspecialchars($user['points']) ?></span>
          </div>

          <div class="info-row">
            <span class="info-label">Total Bottles</span>
            <span class="info-value"><?= htmlspecialchars($user['total_bottles']) ?></span>
          </div>
        <?php else: ?>
          <p>User not found.</p>
        <?php endif; ?>
      </div> <!-- end Info Card -->
    </div> <!-- end Card -->
 


<!-- Avatar Modal -->
<div class="modal" id="avatarModal">
  <div class="modal-content">
    <h3>Choose Your Avatar</h3>
    <form action="./save_avatar.php" method="POST">
      <label class="avatar-option">
        <input type="radio" name="avatar" value="avatar1.png" required>
        <img src="../assets/img/avatars/avatar1.png" alt="Avatar 1">
      </label>
      <label class="avatar-option">
        <input type="radio" name="avatar" value="avatar2.png">
        <img src="../assets/img/avatars/avatar2.png" alt="Avatar 2">
      </label>
      <label class="avatar-option">
        <input type="radio" name="avatar" value="avatar3.png">
        <img src="../assets/img/avatars/avatar3.png" alt="Avatar 3">
      </label>
      <label class="avatar-option">
        <input type="radio" name="avatar" value="avatar4.png">
        <img src="../assets/img/avatars/avatar4.png" alt="Avatar 4">
      </label>
      <label class="avatar-option">
        <input type="radio" name="avatar" value="avatar5.png">
        <img src="../assets/img/avatars/avatar5.png" alt="Avatar 5">
      </label>
      <label class="avatar-option">
        <input type="radio" name="avatar" value="avatar6.png">
        <img src="../assets/img/avatars/avatar6.png" alt="Avatar 6">
      </label>
      <label class="avatar-option">
        <input type="radio" name="avatar" value="avatar7.png">
        <img src="../assets/img/avatars/avatar7.png" alt="Avatar 7">
      </label>
      <label class="avatar-option">
        <input type="radio" name="avatar" value="avatar8.png">
        <img src="../assets/img/avatars/avatar8.png" alt="Avatar 8">
      </label>
      <!-- Add more avatars here -->

      <div style="margin-top: 10px;">
        <button type="submit" class="close-btn">Save</button>
        <button type="button" class="close-btn" id="closeModalBtn">Close</button>
      </div>
    </form>
  </div>
</div>

</div>


</div>


<script>
// ==== ELEMENTS ====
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

// Inline edit functionality
document.querySelectorAll(".edit-icon").forEach(icon => {
  icon.addEventListener("click", function () {
    const row = this.closest(".info-row");
    const valueSpan = row.querySelector(".info-value");
    const currentValue = valueSpan.textContent.trim();
    const field = valueSpan.dataset.field;

    // replace span with input
    valueSpan.innerHTML = `<input class="edit-input" type="text" value="${currentValue}">`;

    // replace edit icon with save button
    this.outerHTML = `<button class="save-btn" data-field="${field}">Save</button>`;

    // add save handler
    row.querySelector(".save-btn").addEventListener("click", function () {
      const input = row.querySelector(".edit-input");
      const newValue = input.value.trim() || currentValue;

      // send AJAX to update_profile.php
fetch("update_profile.php", {
  method: "POST",
  headers: { "Content-Type": "application/x-www-form-urlencoded" },
  body: `field=${encodeURIComponent(field)}&value=${encodeURIComponent(newValue)}`
})
.then(res => res.json()) 
.then(data => {
  if (data.status === "success") {
    valueSpan.textContent = newValue;
    this.outerHTML = `<span class="edit-icon">&#x270E;</span>`;
    row.querySelector(".edit-icon").addEventListener("click", arguments.callee.caller);
  } else {
    alert("Update failed: " + data.message);
  }
})
.catch(err => {
  alert("Error: " + err);
});

    });
  });
});
</script>

</body>
</html>
