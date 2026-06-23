<?php
include '../includes/connection.php';
session_start();

// ✅ Handle Approve/Reject
if (isset($_POST['action'], $_POST['claim_id'])) {
    $claim_id = (int)$_POST['claim_id'];
    $action = $_POST['action']; // approve or reject

    if ($action === 'approve') {
        // Mark as approved
        $conn->query("UPDATE mission_claims SET status='approved' WHERE id=$claim_id");

        // OPTIONAL: Add points to user
        $sql = "SELECT user_id, mission_id FROM mission_claims WHERE id=$claim_id";
        $claim = $conn->query($sql)->fetch_assoc();

        $mission = $conn->query("SELECT reward_points FROM missions WHERE id={$claim['mission_id']}")->fetch_assoc();
        $conn->query("UPDATE user SET points = points + {$mission['reward_points']} WHERE id={$claim['user_id']}");

        // Update user_missions status
        $conn->query("UPDATE user_missions SET is_completed=1, completed_at=NOW() 
                      WHERE user_id={$claim['user_id']} AND mission_id={$claim['mission_id']}");
    } else {
        $conn->query("UPDATE mission_claims SET status='rejected' WHERE id=$claim_id");
    }
}

// ✅ Fetch pending + processed
$pending = $conn->query("
    SELECT c.id AS claim_id, u.username, m.name AS title, c.requested_at
    FROM mission_claims c
    JOIN user u ON u.id = c.user_id
    JOIN missions m ON m.id = c.mission_id
    WHERE c.status = 'pending'
");

$processed = $conn->query("
    SELECT c.id AS claim_id, u.username, m.name AS title, c.status, c.requested_at
    FROM mission_claims c
    JOIN user u ON u.id = c.user_id
    JOIN missions m ON m.id = c.mission_id
    WHERE c.status IN ('approved','rejected')
    ORDER BY c.requested_at DESC
");
?>



 <!-- cashout History in Admin-->
 <?php
$conn = new mysqli('localhost', 'root', '', 'eco_trade');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch users
$sql = "SELECT id, username, email, number FROM user";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/eco_trades/assets/css/admin/achievements.css">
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
<h2>Pending Mission Claims</h2>

<div class="table-container">
<table>
<tr><th>User</th><th>Mission</th><th>Date</th><th>Action</th></tr>
<?php while($row = $pending->fetch_assoc()): ?>
<tr>
  <td data-label="User"><?= htmlspecialchars($row['username']) ?></td>
  <td data-label="Mission"><?= htmlspecialchars($row['title']) ?></td>
  <td data-label="Date"><?= $row['requested_at'] ?></td>
  <td data-label="Action">
    <form style="display:inline;" class="claim-form">
      <input type="hidden" name="claim_id" value="<?= $row['claim_id'] ?>">
      <button type="button" class="action-btn" data-action="approve">Approve</button>
      <button type="button" class="action-btn reject" data-action="reject">Reject</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<h2>Processed Claims</h2>
<div class="table-container">
<table>
<tr><th>User</th><th>Mission</th><th>Status</th><th>Date</th></tr>
<?php while($row = $processed->fetch_assoc()): ?>
<tr>
  <td data-label="User"><?= htmlspecialchars($row['username']) ?></td>
  <td data-label="Mission"><?= htmlspecialchars($row['title']) ?></td>
  <td data-label="Status"><?= ucfirst($row['status']) ?></td>
  <td data-label="Date"><?= $row['requested_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="modal">
  <div class="modal-content">
    <p id="confirmMessage"></p>
    <div class="modal-actions">
      <button id="confirmYes">Yes</button>
      <button id="confirmNo">Cancel</button>
    </div>
  </div>
</div>


</div>

<script>
const modal = document.getElementById("confirmModal");
const confirmMessage = document.getElementById("confirmMessage");
const confirmYes = document.getElementById("confirmYes");
const confirmNo = document.getElementById("confirmNo");

let selectedClaimId = null;
let selectedAction = null;

document.querySelectorAll(".action-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        selectedClaimId = btn.closest("form").querySelector('input[name="claim_id"]').value;
        selectedAction = btn.dataset.action;
        confirmMessage.textContent = `Are you sure you want to ${selectedAction} this claim?`;
        modal.style.display = "flex";
    });
});

confirmNo.addEventListener("click", () => modal.style.display = "none");

confirmYes.addEventListener("click", () => {
    if (!selectedClaimId || !selectedAction) return;

    const formData = new FormData();
    formData.append("claim_id", selectedClaimId);
    formData.append("action", selectedAction);

    fetch("", { method: "POST", body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(() => location.reload())
    .catch(err => console.error(err));

    modal.style.display = "none";
});

window.addEventListener("click", (e) => { if(e.target===modal) modal.style.display="none"; });
</script>


      </body>
</html>