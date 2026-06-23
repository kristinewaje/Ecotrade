
<?php
session_start();
include '../includes/connection.php'; 

// Get logged-in user ID
$user_id = $_SESSION['user'] ?? 0;

// ✅ Pending Cashout Requests
$cashout_sql = "SELECT * FROM cashout_request WHERE user_id = ? AND status = 'pending' ORDER BY requested_at DESC";
$cashout_stmt = $conn->prepare($cashout_sql);
$cashout_stmt->bind_param("i", $user_id);
$cashout_stmt->execute();
$cashouts = $cashout_stmt->get_result();

// ✅ Pending Mission Claims (fixed with correct column)
$mission_sql = "SELECT mc.*, m.name AS title 
                FROM mission_claims mc 
                JOIN missions m ON mc.mission_id = m.id 
                WHERE mc.user_id = ? AND mc.status = 'pending'
                ORDER BY mc.requested_at DESC";
$mission_stmt = $conn->prepare($mission_sql);
$mission_stmt->bind_param("i", $user_id);
$mission_stmt->execute();
$missions = $mission_stmt->get_result();


// ✅ Pending Redemption Requests (final fix)
$redeem_sql = "SELECT rr.*, s.name AS item_name, s.image, s.price
               FROM redemption_requests rr
               JOIN school_supplies s ON rr.supply_id = s.id
               WHERE rr.user_id = ? AND rr.status = 'pending'
               ORDER BY rr.requested_at DESC";
$redeem_stmt = $conn->prepare($redeem_sql);
$redeem_stmt->bind_param("i", $user_id);
$redeem_stmt->execute();
$redeems = $redeem_stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/eco_trades/assets/css/base.css">
  <link rel="stylesheet" href="/eco_trades/assets/css/user/user_notif.css">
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
        

<!-- MAIN -->
<div class="main-content">

<h2>Pending Cashout Requests</h2>

<div class="table-container">
  <table>
    <thead>
    <tr>
      <th>Requested Name</th>
      <th>Number</th>
      <th>Amount</th>
      <th>Points Required</th>
      <th>Date</th>
      <th>Status</th>
    </tr>
        </thead>
    <?php if ($cashouts->num_rows > 0): ?>
      <?php while($row = $cashouts->fetch_assoc()): ?>
        <tr>
          <td data-label="Requested Name"><?= htmlspecialchars($row['requested_name']) ?></td>
          <td data-label="Number"><?= htmlspecialchars($row['user_number']) ?></td>
          <td data-label="Amount">₱<?= htmlspecialchars($row['amount']) ?></td>
          <td data-label="Points Required"><?= htmlspecialchars($row['points_required']) ?></td>
          <td data-label="Date"><?= htmlspecialchars($row['requested_at']) ?></td>
          <td data-label="Status"><?= ucfirst($row['status']) ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6">No pending cashout requests.</td></tr>
    <?php endif; ?>
  </table>
</div>

<h2>Pending Mission Claims</h2>
<div class="table-container">
  <table>
    <thead>
    <tr>
      <th>Mission</th>
      <th>Points</th>
      <th>Date</th>
      <th>Status</th>
    </tr>
      </thead>
    <?php if ($missions->num_rows > 0): ?>
      <?php while($row = $missions->fetch_assoc()): ?>
        <tr>
          <td data-label="Mission"><?= htmlspecialchars($row['title']) ?></td>
          <td data-label="Points"><?= htmlspecialchars($row['points']) ?></td>
          <td data-label="Date"><?= htmlspecialchars($row['requested_at']) ?></td>
          <td data-label="Status"><?= ucfirst($row['status']) ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="4">No pending mission claims.</td></tr>
    <?php endif; ?>
  </table>
</div>

<h2>Pending Redemption Requests</h2>
<div class="table-container">
  <table>
      <thead>
    <tr>
      <th>Item</th>
      <th>Image</th>
      <th>Price</th>
      <th>Requested Date</th>
      <th>Status</th>
    </tr>
      </thead>
    <?php if ($redeems->num_rows > 0): ?>
      <?php while($row = $redeems->fetch_assoc()): ?>
        <tr>
          <td data-label="Item"><?= htmlspecialchars($row['item_name']) ?></td>
          <td data-label="Image">
            <img src="../<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['item_name']) ?>" style="width:50px; height:50px; border-radius:6px;">
          </td>
          <td data-label="Price">₱<?= htmlspecialchars($row['price']) ?></td>
          <td data-label="Requested Date"><?= htmlspecialchars($row['requested_at']) ?></td>
          <td data-label="Status"><?= ucfirst($row['status']) ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5">No pending redemption requests.</td></tr>
    <?php endif; ?>
  </table>
</div>
</div>


</body>
</html>