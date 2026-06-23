<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . '/../includes/connection.php';

// Handle approval
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_id'])) {
    $id = $_POST['approve_id'];

    // Get the request details
    $stmt = $conn->prepare("SELECT * FROM cashout_request WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $request = $result->fetch_assoc();
    $stmt->close();

    if ($request) {
        // Insert into history
        $stmt = $conn->prepare("INSERT INTO cashout_history (user_id, amount, points_required, status, requested_at, user_number, requested_name) VALUES (?, ?, ?, 'approved', ?, ?, ?)");
        $stmt->bind_param(
            "iiisss",
            $request['user_id'],
            $request['amount'],
            $request['points_required'],
            $request['requested_at'],
            $request['user_number'],
            $request['requested_name']
        );
        $stmt->execute();
        $stmt->close();

        // Delete from pending
        $stmt = $conn->prepare("DELETE FROM cashout_request WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: /eco_trades/admin/admin_cashout_requests.php");
    exit();
}

// Fetch pending requests
$result = $conn->query("SELECT * FROM cashout_request WHERE status = 'pending' ORDER BY requested_at DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/admin/cashout_request.css">
</head>

<div class="dashboard-river">

  <div class="dashboard-container">

    <div class="dashboard">

      <div class="ui-row-1">

      <div class="logo-comp" style="display: flex; align-items: center; gap: 10px;">
 
 <a href="admin_dash.php" style="display: flex; align-items: center; text-decoration: none;">
   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
     <path d="M10 6 L6 10 L10 14" stroke="#526E48" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
     <path d="M6 10 H15 C18 10 18 17 15 17" stroke="#526E48" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
   </svg>
 </a>

 <!-- Logo Text -->
 <a href="admin_dash.php" style="text-decoration: none; color: inherit;">
   <p style="margin: 0;">EcoTrade</p>
 </a>
</div>
       


        <div class="profile">
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-gear-fill" viewBox="0 0 16 16">
            <path d="M120 0l80 0c13.3 0 24 10.7 24 24l0 40L96 64l0-40c0-13.3 10.7-24 24-24zM32 167.5c0-19.5 10-37.6 26.6-47.9l15.8-9.9C88.7 100.7 105.2 96 122.1 96l75.8 0c16.9 0 33.4 4.7 47.7 13.7l15.8 9.9C278 129.9 288 148 288 167.5c0 17-7.5 32.3-19.4 42.6C280.6 221.7 288 238 288 256c0 19.1-8.4 36.3-21.7 48c13.3 11.7 21.7 28.9 21.7 48s-8.4 36.3-21.7 48c13.3 11.7 21.7 28.9 21.7 48c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64c0-19.1 8.4-36.3 21.7-48C40.4 388.3 32 371.1 32 352s8.4-36.3 21.7-48C40.4 292.3 32 275.1 32 256c0-18 7.4-34.3 19.4-45.9C39.5 199.7 32 184.5 32 167.5zM96 240c0 8.8 7.2 16 16 16l96 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0c-8.8 0-16 7.2-16 16zm16 112c-8.8 0-16 7.2-16 16s7.2 16 16 16l96 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0z"/></svg>
          </svg>

          <!-- Arrow Down SVG (place dropdown log out)-->
          
          
          <div></div>
        </div>


        <div class="profile-small">
          <!-- Settings SVG (place Profife and Log out dropdown)-->
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-gear-fill" viewBox="0 0 16 16">
            <path d="M9.405 1.05c-.413-1.4-2.397-1.4-2.81 0l-.1.34a1.464 1.464 0 0 1-2.105.872l-.31-.17c-1.283-.698-2.686.705-1.987 1.987l.169.311c.446.82.023 1.841-.872 2.105l-.34.1c-1.4.413-1.4 2.397 0 2.81l.34.1a1.464 1.464 0 0 1 .872 2.105l-.17.31c-.698 1.283.705 2.686 1.987 1.987l.311-.169a1.464 1.464 0 0 1 2.105.872l.1.34c.413 1.4 2.397 1.4 2.81 0l.1-.34a1.464 1.464 0 0 1 2.105-.872l.31.17c1.283.698 2.686-.705 1.987-1.987l-.169-.311a1.464 1.464 0 0 1 .872-2.105l.34-.1c1.4-.413 1.4-2.397 0-2.81l-.34-.1a1.464 1.464 0 0 1-.872-2.105l.17-.31c.698-1.283-.705-2.686-1.987-1.987l-.311.169a1.464 1.464 0 0 1-2.105-.872l-.1-.34zM8 10.93a2.929 2.929 0 1 1 0-5.86 2.929 2.929 0 0 1 0 5.858z" />
          </svg>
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


 
      <h2>Pending Cashout Requests</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Name</th>
            <th>Number</th>
            <th>Amount</th>
            <th>Points Required</th>
            <th>Requested At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
  <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
      <td data-label="Request ID"><?= $row['id'] ?></td>
      <td data-label="User ID"><?= $row['user_id'] ?></td>
      <td data-label="Name"><?= htmlspecialchars($row['requested_name']) ?></td>
      <td data-label="Number"><?= htmlspecialchars($row['user_number']) ?></td>
      <td data-label="Amount">₱<?= $row['amount'] ?></td>
      <td data-label="Points"><?= $row['points_required'] ?></td>
      <td data-label="Requested At"><?= $row['requested_at'] ?></td>
      <td data-label="Action">
      <form method="POST" class="approve-form" style="margin: 0;">
  <input type="hidden" name="approve_id" value="<?= $row['id'] ?>">
  <button type="button" class="approve-btn" data-id="<?= $row['id'] ?>" data-name="<?= htmlspecialchars($row['requested_name']) ?>">Approve</button>
</form>

      </td>
    </tr>
  <?php } ?>
</tbody>
</table>

<!-- ============================= -->
<!-- ✅ CASHOUT HISTORY SECTION -->
<!-- ============================= -->

<h2>Cashout History</h2>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>User ID</th>
      <th>Name</th>
      <th>Number</th>
      <th>Amount</th>
      <th>Points Required</th>
      <th>Status</th>
      <th>Requested At</th>
    </tr>
  </thead>
  <tbody>
    <?php
    // Fetch from cashout_history table
    $history = $conn->query("SELECT * FROM cashout_history ORDER BY requested_at DESC");

    if ($history && $history->num_rows > 0) {
      while ($row = $history->fetch_assoc()) {
    ?>
        <tr>
          <td data-label="ID"><?= $row['id'] ?></td>
          <td data-label="User ID"><?= $row['user_id'] ?></td>
          <td data-label="Name"><?= htmlspecialchars($row['requested_name']) ?></td>
          <td data-label="Number"><?= htmlspecialchars($row['user_number']) ?></td>
          <td data-label="Amount">₱<?= $row['amount'] ?></td>
          <td data-label="Points"><?= $row['points_required'] ?></td>
          <td data-label="Status"><?= ucfirst($row['status']) ?></td>
          <td data-label="Requested At"><?= $row['requested_at'] ?></td>
        </tr>
    <?php
      }
    } else {
      echo '<tr><td colspan="8" style="text-align:center;">No cashout history found.</td></tr>';
    }
    ?>
  </tbody>
</table>



            </div>

          </div>

        </div>

        <div id="confirmModal" class="modal">
  <div class="modal-content animate">
    <p id="confirmText">Are you sure you want to approve this request?</p>
    <div class="modal-buttons">
  <button class="approve-button" id="confirmApproveBtn">Yes, Approve</button>
  <button class="cancel-button" id="cancelBtn">Cancel</button>
</div>

  </div>
</div>
</div>

<script>
  const modal = document.getElementById('confirmModal');
  const confirmText = document.getElementById('confirmText');
  const confirmBtn = document.getElementById('confirmApproveBtn');
  const cancelBtn = document.getElementById('cancelBtn');

  let currentForm = null;

  document.querySelectorAll('.approve-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const userName = btn.getAttribute('data-name');
      confirmText.textContent = `Approve cashout for ${userName}?`;
      currentForm = btn.closest('form');
      modal.style.display = 'flex';
    });
  });

  confirmBtn.addEventListener('click', () => {
    if (currentForm) currentForm.submit();
  });

  cancelBtn.addEventListener('click', () => {
    modal.style.display = 'none';
    currentForm = null;
  });

  window.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.style.display = 'none';
      currentForm = null;
    }
  });
</script>





</body>
</html>