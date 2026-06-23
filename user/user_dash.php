<?php 
session_start(); 
if (!isset($_SESSION['user'])) { 
  header("Location: index.php"); 
  exit(); 
} 

include '../includes/connection.php'; 

// Fetch user ID from the session
$userId = $_SESSION['user']; 
$sessionKey = isset($_SESSION['session_key']) ? $_SESSION['session_key'] : ''; 

// Fetch points, bottles, avatar
$sql = "SELECT points, total_bottles, avatar FROM user WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($points, $total_bottles, $avatar);
$stmt->fetch();
$stmt->close();

// Limit points to a max value of 999999
$points = min($points ?? 0, 999999);
// If no bottles, default to 0
$total_bottles = $total_bottles ?? 0;

// ✅ Avatar path
$avatarPath = !empty($avatar) ? "../assets/img/avatars/" . $avatar : "../assets/img/avatars/default.png";

// ✅ Count total pending requests (cashout, missions, redemptions)
$total_pending = 0;

// Pending Cashout Requests
$cashout_sql = "SELECT COUNT(*) AS total FROM cashout_request WHERE user_id = ? AND status = 'pending'";
$stmt = $conn->prepare($cashout_sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$cashout_pending = $result->fetch_assoc()['total'] ?? 0;
$stmt->close();

// Pending Mission Claims
$mission_sql = "SELECT COUNT(*) AS total FROM mission_claims WHERE user_id = ? AND status = 'pending'";
$stmt = $conn->prepare($mission_sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$mission_pending = $result->fetch_assoc()['total'] ?? 0;
$stmt->close();

// Pending Redemption Requests
$redeem_sql = "SELECT COUNT(*) AS total FROM redemption_requests WHERE user_id = ? AND status = 'pending'";
$stmt = $conn->prepare($redeem_sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$redeem_pending = $result->fetch_assoc()['total'] ?? 0;
$stmt->close();

// ✅ Total pending count
$total_pending = $cashout_pending + $mission_pending + $redeem_pending;
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <link rel="stylesheet" href="/eco_trades/assets/css/base.css">
  <link rel="stylesheet" href="/eco_trades/assets/css/user/user_dash.css">
</head>

<div class="dashboard-river">

  <div class="dashboard-container">

    <div class="dashboard">

      <div class="ui-row-1">
        <!--lOGO lEFT -->
          <div class="left-ui">
           <div class="logo-comp">
            <div>
              <img src="/eco_trades/assets/img/logo2.png" alt="Logo">
            </div>

            <p>EcoTrade</p>
          </div>
        </div>


          <!-- Dropdown menu -->
           <div class="right-ui">
      

        <!--POINTS______________ -->


        <div class="points-box">
  <span id="points"><?= htmlspecialchars($points) ?></span>
</div>



<!-- Popup Modal -->
<div class="popup-modal" id="popupModal">
  <div class="popup-content">
    <span class="close-btn" id="closeBtn">&times;</span>
    <p>You have <strong id="pointsDisplay"><?= htmlspecialchars($points) ?></strong> points available!</p>

    <!-- User Name and Number -->
    <div class="form-grid">
      <div>
        <label for="userName">Name</label>
        <input type="text" id="userName" placeholder="Enter Your Name">
      </div>
      <div>
        <label for="userNumber">Number</label>
        <input type="tel" id="userNumber" placeholder="Enter Your Number">
      </div>
    </div>

    <!-- Amount Input -->
    <label for="amount">Enter Points to Withdraw:</label>
    <input type="number" id="amount" name="amount" placeholder="Enter amount" min="1" max="500" class="w-full px-4 py-2 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">

    <!-- Suggested Amount Buttons -->
    <label>Select Suggested Amount:</label>
    <div class="amount-buttons" id="amountButtonsContainer">
      <!-- These will be populated dynamically -->
    </div>

    <!-- Submit -->
    <button id="withdrawBtn">Withdraw</button>
  </div>
</div>

<!-- Alert Modal -->
<div class="popup-modal" id="alertModal">
  <div class="popup-content" style="max-width: 400px;">
    <span class="close-btn" id="alertCloseBtn">&times;</span>
    <p id="alertMessage"></p>
  </div>
</div>
        </script>


        <script>
  pointsBox.addEventListener('click', () => {
  const currentPoints = parseInt(document.getElementById('points').textContent);
  pointsDisplay.textContent = currentPoints;
  popupModal.style.display = 'flex';
  updateButtonStates();
});

</script>

<!-- Profile Settings-->

        <div class="profile">
     

         <div class="profile-container">
 <div class="profile-avatar"
     style="background-image: url('<?= htmlspecialchars($avatarPath) ?>')"
     onclick="toggleDropdown('dropdownMenu')">
</div>
  <div id="dropdownMenu" class="dropdown-menu-profile">
    <a href="../user/user_setting.php" class="dropdown-item">Account Settings</a>
    <div class="dropdown-item" onclick="confirmLogout()">Log out</div>
  </div>
</div>


</div>
</div>

        
        <!-- Gear Icon (Dropdown Trigger) -->
<div class="profile-small" onclick="toggleDropdown('gearDropdown')">
   <svg xmlns="http://www.w3.org/2000/svg" 
     class="bi bi-gear-fill gear-icon" 
     viewBox="0 0 16 16">
    <path d="M9.405 1.05c-.413-1.4-2.397-1.4-2.81 0l-.1.34a1.464 1.464 
             0 0 1-2.105.872l-.31-.17c-1.283-.698-2.686.705-1.987 
             1.987l.169.311c.446.82.023 1.841-.872 
             2.105l-.34.1c-1.4.413-1.4 2.397 
             0 2.81l.34.1a1.464 1.464 0 0 1 
             .872 2.105l-.17.31c-.698 1.283.705 
             2.686 1.987 1.987l.311-.169a1.464 1.464 
             0 0 1 2.105.872l.1.34c.413 1.4 
             2.397 1.4 2.81 0l.1-.34a1.464 1.464 
             0 0 1 2.105-.872l.31.17c1.283.698 
             2.686-.705 1.987-1.987l-.169-.311a1.464 
             1.464 0 0 1 .872-2.105l.34-.1c1.4-.413 
             1.4-2.397 0-2.81l-.34-.1a1.464 1.464 
             0 0 1-.872-2.105l.17-.31c.698-1.283
             -.705-2.686-1.987-1.987l-.311.169a1.464 
             1.464 0 0 1-2.105-.872l-.1-.34zM8 
             10.93a2.929 2.929 0 1 1 0-5.86 
             2.929 2.929 0 0 1 0 5.858z" />
  </svg>
</div>


<!-- Dropdown Menu -->
<div id="gearDropdown" class="dropdown-menu-small">
   <a href="../user/user_setting.php" class="dropdown-item">Account Settings</a>
    <div class="dropdown-item" onclick="confirmLogout()">Log out</div>
</div>
      </div>




      <!--  JS for the Dropdown Menu -->
      <script>
function toggleDropdown(id) {
  const dropdown = document.getElementById(id);
  dropdown.classList.toggle('show');
}

window.addEventListener('click', function (e) {
  const dropdown = document.getElementById('gearDropdown');
  const trigger = document.querySelector('.profile-small');

  if (dropdown && !dropdown.contains(e.target) && !trigger.contains(e.target)) {
    dropdown.classList.remove('show');
  }
});
</script>


      <script>
  function toggleDropdown(id) {
    const dropdown = document.getElementById(id);
    dropdown.classList.toggle('show');
  }

  window.addEventListener('click', function (e) {
    const dropdown = document.getElementById('dropdownMenu');
    const avatar = document.querySelector('.profile-avatar');

    // Hide dropdown if clicked outside the menu and avatar
    if (dropdown && !dropdown.contains(e.target) && !avatar.contains(e.target)) {
      dropdown.classList.remove('show');
    }
  });
</script>


<!-- Log out JS-->
<script>
  function confirmLogout() {
    if (confirm("Are you sure you want to log out?")) {
      window.location.href = "../index.php";
    }
  }
</script>


<!-- Navigation Bar for User-->
      <div class="ui-row-2">

        <div class="left-sidebar">
<!-- Home-->
        <a href="../user/user_dash.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293l6-6zm5-.793V6l-2-2V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5z" />
              <path fill-rule="evenodd" d="M7.293 1.5a1 1 0 0 1 1.414 0l6.647 6.646a.5.5 0 0 1-.708.708L8 2.207 1.354 8.854a.5.5 0 1 1-.708-.708L7.293 1.5z" />
            </svg>
            </a>
          </div>

<!-- Mission-->
          <a href="mission.php"  rel="noopener noreferrer" style="text-decoration: none;">
           <div>
           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M152.1 38.2c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L7 113C-2.3 103.6-2.3 88.4 7 79s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zm0 160c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L7 273c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zM224 96c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zm0 160c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zM160 416c0-17.7 14.3-32 32-32l288 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-288 0c-17.7 0-32-14.3-32-32zM48 368a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/></svg>
              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
            </a>
          </div>
         
<!--Leaderboard-->
          <a href="../user/user_leaderboard.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-bar-chart-fill" viewBox="0 0 16 16">
              <path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2z" />
            </svg>
            </a>
          </div>

<!--Ratings-->
          <a href="../user/user_rating.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
            </a>
          </div>

<!-- Help -->
           <a href="information.php" rel="noopener noreferrer" style="text-decoration: none;">
          <div>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336l24 0 0-64-24 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l48 0c13.3 0 24 10.7 24 24l0 88 8 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-80 0c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/></svg>
              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
            </a>
          </div>

        </div>


        <div class="main-content">

          <div class="header">

            <div class="page-display">
              <h1>Home</h1>
              <h2>Explore Our Bin</h2>
            </div>
            
            <div class="clay-category">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z" />
                <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z" />
              </svg>
              <p><a href="/eco_trades/user/transfer.php" style="text-decoration: none; color: inherit;">Send/Transfer</a></p>
            </div>

            <div class="clay-category">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z" />
                <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z" />
              </svg>

              <p><a href="user_cashout_history.php" style="text-decoration: none; color: inherit;">History</a></p>
            </div>

            
  <div class="clay-category">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
      <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
      <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z" />
      <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z" />
    </svg>
    <p><a href="user_withdraw.php" style="text-decoration: none; color: inherit;">Withdraw</a></p>
  </div>
</a>
          </div>

          <div class="large-banner">
            <h2>Explore a World of Bottles</h2>
            <a href="#" title="Explore">
              Take a Look
            </a>
          </div>

          <hr>

          <!-- Redeem School Supplies -->
 <h2 style="
  font-size:16pt;
  color:#D9E9CF;
  font-weight:600;
  padding:0;
  margin:5px;
">
  Redeem School Supplies
</h2>
         <div class="featured-clay">
    <?php
      $items = $conn->query("SELECT id, name, quantity, price, image FROM school_supplies");
      while ($row = $items->fetch_assoc()):
        $uniqueId = "redeem_" . $row['id']; // ✅ unique variable per item
    ?>
      <div style="display: flex; align-items: center; gap: 10px;">
        <!-- Image -->
        <div style="flex-shrink: 0;">
          <img src="<?= '../' . htmlspecialchars($row['image']) ?>" 
              alt="<?= htmlspecialchars($row['name']) ?>" 
              style="width: 150px; height: 150px; object-fit: cover; border-radius: 12%; margin-top: 50px;">
        </div>

        <!-- Points Features -->
        <div>
          <h3><?= intval($row['price']) ?> Points</h3>
          <p style="margin: 4px 0; font-weight: bold;"><?= htmlspecialchars($row['name']) ?></p>
          <p style="margin: 0; color: #555;"><?= intval($row['quantity']) ?> left</p>
          
          <!-- Redeem button triggers modal -->
          <button class="btn-redeem" 
  onclick="openRedeemModal('<?= $row['id'] ?>', '<?= htmlspecialchars($row['name']) ?>')">
  Redeem
</button>

        </div>
      </div>
    <?php endwhile; ?>
</div>

<!-- ✅ Confirmation Modal -->
<div id="redeemModal" class="redeem-modal-overlay">
  <div class="redeem-modal-box">
    <h3 id="redeemItemName"></h3>
    <p>Do you want to redeem this item?</p>
    <button id="confirmRedeemBtn" class="btn-redeem-confirm">Yes</button>
    <button onclick="closeRedeemModal()" class="btn-redeem-cancel">Cancel</button>
  </div>
</div>

<!-- ✅ Success Modal -->
<div id="successModal" class="success-modal-overlay">
  <div class="success-modal-box">
    <p>Your request was sent to the admin.<br>Claim your prize in person.</p>
    <button onclick="closeSuccessModal()" class="btn-success-ok">OK</button>
  </div>
</div>


<script>
let selectedSupplyId = null;

// Open modal
function openRedeemModal(supplyId, itemName) {
  selectedSupplyId = supplyId;
  document.getElementById('redeemItemName').innerText = itemName;
  document.getElementById('redeemModal').style.display = 'flex';
}

// Close modal
function closeRedeemModal() {
  document.getElementById('redeemModal').style.display = 'none';
}

// Submit via AJAX
document.getElementById('confirmRedeemBtn').addEventListener('click', function() {
  if (!selectedSupplyId) return;
  
  fetch('redeem.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'supply_id=' + encodeURIComponent(selectedSupplyId)
  })
  .then(response => {
    if (response.ok) {
      closeRedeemModal();
      document.getElementById('successModal').style.display = 'flex';
    } else {
      alert('You already sent a request to redeem this item.');
    }
  });
});

// Close success modal
function closeSuccessModal() {
  document.getElementById('successModal').style.display = 'none';
}
</script>


<br><br>
<hr>

<h2 style="
  font-size:16pt;
  color:#D9E9CF;
  font-weight:600;
  padding:0;
  margin:5px;
">
 Other Features
</h2>

<div class="add_feature">

  <!-- Total Bottles Features -->
  <div style="display: flex; align-items: center; gap: 10px;">
    <!-- Image -->
    <div style="flex-shrink: 0;">
      <img src="../assets/img/total_bottles.png"
           alt="Total Bottles"
           style="width: 150px; height: 150px; object-fit: cover; border-radius: 12%; margin-top: 50px;">
    </div>

    <div>
      <h3><?php echo $total_bottles; ?> Bottles</h3>
      <p style="margin: 0; color: #555;"> Total Bottles Recycled</p>
      <a href="../user/user_bottles.php" title="Bottles Recycled">See Collection</a>
    </div>
  </div>

  <!-- Leader Board Features -->
  <div style="display: flex; align-items: center; gap: 10px;">
    <!-- Image -->
    <div style="flex-shrink: 0;">
      <img src="../assets/img/leaderboard.png"
           alt="Leader Board"
           style="width: 150px; height: 150px; object-fit: cover; border-radius: 12%; margin-top: 50px;">
    </div>

    <div>
      <h3>Leader Board</h3>
      <p style="margin: 0; color: #555;"> View top players</p>
      <a href="../user/user_leaderboard.php" title="Leaderboard">See</a>
    </div>
  </div>


   <!-- Pending Request  -->
  <div style="display: flex; align-items: center; gap: 10px;">
    <!-- Image -->
    <div style="flex-shrink: 0;">
      <img src="../assets/img/request.png"
           alt="Pending Request"
           style="width: 150px; height: 150px; object-fit: cover; border-radius: 12%; margin-top: 50px;">
    </div>

    <div>
      <h3><?= $total_pending ?> Pending</h3>
  <p style="margin: 0; color: #555;">Pending Request<?= $total_pending !== 1 ? 's' : '' ?></p>
  <a href="../user/user_notification.php" title="User Notification">See</a>
    </div>
  </div>

</div>

      
          <br>
          <br>
          <hr>
          
          <div class="featured-users">

<!-- Change this-->

            <h2>♻ Trade Trash<br><span>For Treasure</span></h2>

            <!-- Start Social logo link-->
            <div>
              <div>
                <div></div>
                <div>
                  <h3>Social Platforms</h3> 
                  <div>
                  <a href="https://www.facebook.com/profile.php?id=61575083934592" target="_blank" rel="noopener noreferrer">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.582 0-.001 3.603-.001 8.05 0 12.06 2.926 15.396 6.75 16v-5.625H4.897V8.05H6.75V6.275c0-1.82 1.066-2.825 2.703-2.825.785 0 1.602.14 1.602.14v1.757h-.902c-.89 0-1.17.553-1.17 1.12V8.05h1.99l-.318 2.325H8.984V16c3.824-.604 6.75-3.94 6.75-7.951z"/>
                      </svg>  
                  </a>               
                  
                  <a href="https://www.instagram.com/_ecotrade._?igsh=MWthYW9hdDl2anBxMQ%3D%3D&fbclid=IwY2xjawNS4sZleHRuA2FlbQIxMABicmlkETFHcmE2cFlYcmZuV00weTdGAR4W17WXeB_WQftfKhx8-bnBoSh2txgFzkDj_aG1wMu_Tdtg4E8MawQX_sHPvw_aem_DKNWavIjBf2m2sKzBiiTpQ" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z" />
                    </svg>    
                    </a>  

                   <!-- <a href="https://www.facebook.com/profile.php?id=61575083934592" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z" />
                    </svg>
                    </a>  link--> 
                    
                  </div>            
                </div>
              </div>
              <!-- End of Social logo link-->


            
             

          </div>

        </div>

      </div>

    </div>

  </div>

</div>



<script>
  const pointsBox = document.getElementById('points');
  const popupModal = document.getElementById('popupModal');
  const closeBtn = document.getElementById('closeBtn');
  const amountInput = document.getElementById('amount');
  const withdrawBtn = document.getElementById('withdrawBtn');
  const pointsDisplay = document.getElementById('pointsDisplay');
  const amountButtonsContainer = document.getElementById('amountButtonsContainer');

  const alertModal = document.getElementById('alertModal');
  const alertCloseBtn = document.getElementById('alertCloseBtn');
  const alertMessage = document.getElementById('alertMessage');

  const suggestedAmounts = [10, 20, 30, 40, 50, 60];

  const POINTS_PER_PESO = 20; //  conversion rate: ₱1 = 20 points

  //  Show alert modal with custom message
  function showAlertModal(message) {
    alertMessage.textContent = message;
    alertModal.style.display = 'flex';
  }

  //  Close alert modal
  alertCloseBtn.addEventListener('click', () => {
    alertModal.style.display = 'none';
  });

  //  Close popup modal
  closeBtn.addEventListener('click', () => {
    popupModal.style.display = 'none';
  });

  //  Close modals if clicking outside
  window.addEventListener('click', (e) => {
    if (e.target === popupModal) popupModal.style.display = 'none';
    if (e.target === alertModal) alertModal.style.display = 'none';
  });

  //  Open the withdrawal modal when points box is clicked
  pointsBox.addEventListener('click', () => {
    const currentPoints = parseInt(pointsDisplay.textContent);
    openWithdrawalModal(currentPoints);
  });


  function openWithdrawalModal(points) {
    amountButtonsContainer.innerHTML = ''; 

    suggestedAmounts.forEach(peso => {
      const requiredPoints = peso * POINTS_PER_PESO;
      const btn = document.createElement('button');
      btn.className = 'amount-btn';
      btn.dataset.value = peso;
      btn.textContent = `₱${peso}`;

      if (requiredPoints > points) {
        btn.addEventListener('click', () => {
          const deficit = requiredPoints - points;
          showAlertModal(`You need ${deficit} more points to withdraw ₱${peso}.`);
        });
      } else {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('selected'));
          btn.classList.add('selected');
          amountInput.value = peso;
        });
      }

      amountButtonsContainer.appendChild(btn);
    });

    popupModal.style.display = 'flex';
  }

  //  Submit withdrawal request
  withdrawBtn.addEventListener('click', () => {
    const userName = document.getElementById('userName').value.trim();
    const userNumber = document.getElementById('userNumber').value.trim();
    const amount = parseInt(amountInput.value);
    const availablePoints = parseInt(pointsDisplay.textContent);

    if (!userName || !userNumber || !amount || isNaN(amount)) {
      alert("Please complete all fields.");
      return;
    }

    const requiredPoints = amount * POINTS_PER_PESO;

    if (requiredPoints > availablePoints) {
      showAlertModal(`You need ${requiredPoints - availablePoints} more points to withdraw ₱${amount}.`);
      return;
    }

    fetch('../user/process_withdrawal.php', {
      method: 'POST',
      body: new URLSearchParams({ userName, userNumber, amount })
    })
    .then(res => res.text())
    .then(data => {
      alert(data);
      const newPoints = availablePoints - requiredPoints;
      pointsDisplay.textContent = newPoints;
      popupModal.style.display = 'none';

      // Reset form
      document.querySelectorAll('.amount-btn').forEach(btn => btn.classList.remove('selected'));
      amountInput.value = '';
      document.getElementById('userName').value = '';
      document.getElementById('userNumber').value = '';
    })
    .catch(err => {
      console.error(err);
      alert("Something went wrong.");
    });
  });
</script>


</body>
</html>