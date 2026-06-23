<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'eco_trade');
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the session for admin is set
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// ✅ Fetch admin data from the "admins" table using admin_id
$admin_id = $_SESSION['admin_id'];
$admin_query = $conn->query("SELECT * FROM admins WHERE id = '$admin_id'");
$admin = $admin_query->fetch_assoc();

// ✅ Fetch admin points (make it available for JavaScript)
$adminPoints = isset($admin['points']) ? intval($admin['points']) : 0;

// Total bottles
$totalBottles = 0;
$result = $conn->query("SELECT SUM(total_bottles) AS total FROM user");
if ($row = $result->fetch_assoc()) {
    $totalBottles = $row['total'] ?? 0;
}

// Pending counts
$sql = "
    SELECT 
        (SELECT COUNT(*) FROM cashout_request WHERE status = 'pending') AS cashoutCount,
        (SELECT COUNT(*) FROM mission_claims WHERE status = 'pending') AS missionCount,
        (SELECT COUNT(*) FROM redemption_requests WHERE status = 'pending') AS redemptionCount
";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$cashoutCount    = intval($row['cashoutCount']);
$missionCount    = intval($row['missionCount']);
$redemptionCount = intval($row['redemptionCount']);
$pendingCount    = $cashoutCount + $missionCount + $redemptionCount;

// ✅ Avatar path for admin
$adminAvatar = $admin['avatar'] ?? '';
$adminAvatarPath = !empty($adminAvatar)
    ? "../assets/img/admin_avatar/" . $adminAvatar   // Folder for admin avatars
    : "../assets/img/admin_avatar/default.png";      // Default admin avatar

// ✅ Optional: Handle AJAX request for points dynamically
if (isset($_GET['getPoints'])) {
    header('Content-Type: application/json');
    echo json_encode(['points' => $adminPoints]);
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/eco_trades/assets/css/admin/admin_dash.css">
</head>

<div class="dashboard-river">

  <div class="dashboard-container">

    <div class="dashboard">

      <div class="ui-row-1">

<div class="left-ui">
           <div class="logo-comp">

          <div class="notification-wrapper"><svg id="notificationBell" xmlns="http://www.w3.org/2000/svg" fill="currentColor" 
       class="bi bi-bell-fill" viewBox="0 0 16 16" style="cursor:pointer;">
    <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zm.995-14.901a1 1 0 1 0-1.99 
    0A5.002 5.002 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 
    0-2.42-1.72-4.44-4.005-4.901z"/>
  </svg>
            
           <?php if ($pendingCount > 0): ?>
    <span class="badge"><?php echo $pendingCount; ?></span>
  <?php endif; ?>
            
            
       <!-- Notification Dropdown -->
<div class="dropdown-menu notification-dropdown" id="notificationDropdown">
  <ul>
    <li>
      <a href="admin_cashout_requests.php">
        Pending Cashout 
        <span class="count-badge"><?php echo $cashoutCount; ?></span>
      </a>
    </li>
    <li>
      <a href="admin_redeem.php">
        Redemptions 
        <span class="count-badge"><?php echo $redemptionCount; ?></span>
      </a>
    </li>
    <li>
      <a href="admin_mission_claims.php">
        Achievements 
        <span class="count-badge"><?php echo $missionCount; ?></span>
      </a>
    </li>
  </ul>
</div>

          </div>

          <p>EcoTrade</p>
        </div>

       

            <!--end of notification -->

        </div>    <!--end of left-ui-->


          <!-- Dropdown menu -->
           <div class="right-ui">
      

        <!--POINTS______________ -->


       <div class="points-box">
          <span id="points"><?= htmlspecialchars($adminPoints) ?></span>
       </div>
           

 <div class="popup-modal" id="popupModal" style="display:none;">
     <div class="popup-content">
  <span class="close-btn" id="closeBtn">&times;</span>
  <p>You have <strong id="pointsAvailable"><?= htmlspecialchars($adminPoints) ?></strong> points available!</p>
  <label for="transferUserId">User ID:</label>
<input 
  type="number" 
  id="transferUserId" 
  placeholder="Enter User ID" 
  min="1" 
  oninput="this.value = this.value.replace(/[^0-9]/g, '')">

<label for="transferPointsAmount">Points to Transfer:</label>
<input 
  type="number" 
  id="transferPointsAmount" 
  placeholder="Enter points to transfer" 
  min="1">

<button type="button" class="transfer-btn" id="confirmTransferBtn">Transfer Points</button>
</div>

 </div>

   



<!-- Profile Settings-->

        <div class="profile">
     

         <div class="profile-container">

<div class="profile-avatar"
     style="background-image: url('<?= htmlspecialchars($adminAvatarPath) ?>')"
     onclick="toggleDropdown('dropdownMenu')">
</div>


  <div id="dropdownMenu" class="dropdown-menu-profile">
    <a href="../admin/admin_account.php" class="dropdown-item">Account Settings</a>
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
   <a href="../admin/admin_account.php" class="dropdown-item">Account Settings</a>
    <div class="dropdown-item" onclick="confirmLogout()">Log out</div>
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
              <p><a href="honorians.php" style="text-decoration: none; color: inherit;">Honorians</a></p>
            </div>

            <div class="clay-category">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z" />
                <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z" />
              </svg>

              <p><a href="outsiders.php" style="text-decoration: none; color: inherit;">Outsiders</a></p>
            </div>

            
  <div class="clay-category">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
      <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
      <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z" />
      <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z" />
    </svg>
    <p><a href="total_users.php" style="text-decoration: none; color: inherit;">Total Users</a></p>
  </div>
</a>


          </div>

          <div class="large-banner">

            <h2>Explore a World of Bottles</h2>
            <a href="explore.php">Take a Look</a>
            </a>
          </div>
          <hr>
    
        
      
<!-- start another content-->
   <div class="featured-clay">
           
<!-- all of the pending requests -->
<div style="display: flex; align-items: center; gap: 10px;">
  <!-- Image -->
  <div style="flex-shrink: 0;">
    <img src="../assets/img/request.png"
         alt="Request"
         style="width: 150px; height: 150px; object-fit: cover; border-radius: 12%; margin-top: 50px;">
  </div>

  <div>
    <h3><?php echo $pendingCount; ?> Pending</h3>
    <p>Pending Requests</p>

  </div>
</div>


           <!-- Total Bottles Features -->
<div style="display: flex; align-items: center; gap: 10px;">
  <!-- Image -->
  <div style="flex-shrink: 0;">
    <img src="../assets/img/total_bottles.png"
         alt="Total Bottles"
         style="width: 150px; height: 150px; object-fit: cover; border-radius: 12%; margin-top: 50px;">
  </div>

  <div>
    <h3><?php echo $totalBottles; ?> Bottles</h3>
    <p>Total Bottles Recycled</p>
    <a href="../user/user_bottles.php" title="See Collection">See Collection</a>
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
      <p>USAHDFGEUF</p>
      <a href="../admin/ad_leaderboard.php" title="featured clay">View </a>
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
                    </a>  -->
                    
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

  </div>

</div>

  <!--POINTS______________ -->
 <script>
function fetchAdminPoints() {
  fetch('?getPoints=1')
    .then(response => response.json())
    .then(data => {
      document.getElementById('points').textContent = data.points;
      document.getElementById('pointsAvailable').textContent = data.points;
    })
    .catch(error => console.error('Error fetching points:', error));
}

// Fetch points on page load
fetchAdminPoints();

// (Optional) Auto-refresh every 10 seconds
setInterval(fetchAdminPoints, 10000);
</script>


            <!--Notification-->
<script>
  const bell = document.getElementById("notificationBell");
  const dropdown = document.getElementById("notificationDropdown");

  bell.addEventListener("click", () => {
    dropdown.classList.toggle("show");
  });

  // Close dropdown when clicking outside
  document.addEventListener("click", (e) => {
    if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.classList.remove("show");
    }
  });
</script>

   <!--Transfer points-->
<script>
document.getElementById('confirmTransferBtn').addEventListener('click', () => {
  const userId = document.getElementById('transferUserId').value.trim();
  const amount = parseInt(document.getElementById('transferPointsAmount').value.trim(), 10);

  if (!userId || !amount) {
    alert('Please enter both User ID and Points.');
    return;
  }

  if (amount <= 0) {
    alert('Points must be greater than 0.');
    return;
  }

  fetch('transfer_points.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ userId, amount })
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);
    if (data.success) {
      // Refresh points display
      fetch('?getPoints=1')
        .then(r => r.json())
        .then(p => document.getElementById('adminPointsDisplay').textContent = p.points);
    }
  })
  .catch(err => console.error('Error:', err));
});
</script>


            <!-- Modal for Points-->
<script>
  const pointsBox = document.getElementById('points');
const popupModal = document.getElementById('popupModal');
const closeBtn = document.getElementById('closeBtn');

pointsBox.addEventListener('click', () => {
popupModal.style.display = 'flex';
});

closeBtn.addEventListener('click', () => {
popupModal.style.display = 'none';
});

window.addEventListener('click', (e) => {
if (e.target === popupModal) {
popupModal.style.display = 'none';
}
});
 </script>

   <script>
  const pointsBox = document.getElementById('points');
  const popupModal = document.getElementById('popupModal');
  const closeBtn = document.getElementById('closeBtn');

  // ✅ Open modal + fetch points
  pointsBox.addEventListener('click', async () => {
    try {
      // Change this filename to your actual PHP file name
      const response = await fetch('admin_dashboard.php?getPoints=1');
      const data = await response.json();
      console.log("Fetched data:", data); // ✅ For debugging

      if (data.points !== undefined) {
        document.getElementById('points').textContent = data.points;
        document.getElementById('pointsAvailable').textContent = data.points;
        popupModal.style.display = 'flex';
      } else {
        alert("Could not fetch admin points.");
      }
    } catch (err) {
      console.error("Error fetching admin points:", err);
    }
  });

  // ✅ Close modal
  closeBtn.addEventListener('click', () => {
    popupModal.style.display = 'none';
  });

  // ✅ Click outside modal to close
  window.addEventListener('click', (e) => {
    if (e.target === popupModal) {
      popupModal.style.display = 'none';
    }
  });
</script>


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

  <!--  JS for the Dropdown Menu Profile -->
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

</body>
</html>