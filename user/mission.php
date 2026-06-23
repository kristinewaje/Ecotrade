<?php
include '../includes/connection.php';
session_start();

$user_id = $_SESSION['user'] ?? null;

$user_bottles = 0;
$missions     = [];

if ($user_id) {
    // ✅ Get total bottles
    $stmt = $conn->prepare("SELECT total_bottles FROM user WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($user_bottles);
    $stmt->fetch();
    $stmt->close();

    // ✅ Fetch missions + progress + claim status
    $sql = "
        SELECT m.id, m.name AS title, m.description, m.reward_points, m.goal_value AS goal,
               um.progress, um.is_completed AS status,
               mc.status AS claim_status
        FROM missions m
        LEFT JOIN user_missions um 
               ON m.id = um.mission_id AND um.user_id = ?
        LEFT JOIN mission_claims mc
               ON m.id = mc.mission_id 
              AND mc.user_id = ? 
              AND mc.status = 'pending'
        ORDER BY m.created_at DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $missions[] = $row;
    }
    $stmt->close();
}

// ✅ Handle claim request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim'])) {
    $mission_id = (int)$_POST['mission_id'];

    // Get reward points
    $stmt = $conn->prepare("SELECT reward_points FROM missions WHERE id=?");
    $stmt->bind_param("i", $mission_id);
    $stmt->execute();
    $stmt->bind_result($points);
    $stmt->fetch();
    $stmt->close();

    // Check if already claimed
    $check = $conn->prepare("
        SELECT id FROM mission_claims 
        WHERE user_id=? AND mission_id=? AND status='pending'
    ");
    $check->bind_param("ii", $user_id, $mission_id);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo "<script>alert('Already requested.'); window.location='mission.php';</script>";
        exit;
    }
    $check->close();

    // Insert claim
    $insert = $conn->prepare("
        INSERT INTO mission_claims (user_id, mission_id, points) 
        VALUES (?, ?, ?)
    ");
    $insert->bind_param("iii", $user_id, $mission_id, $points);
    if ($insert->execute()) {
        echo "<script>alert('Claim request sent to admin.'); window.location='mission.php';</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
<link rel="stylesheet" href="/eco_trades/assets/css/base.css">
<link rel="stylesheet" href="/eco_trades/assets/css/user/user_mission.css">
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

       
<div class="main-content">
 <h2>EcoTrade Missions</h2>

<div class="eco-mission-wrapper">
<?php if (!empty($missions)): ?>
  <?php foreach ($missions as $row): ?>
    <?php
      $goal        = $row['goal'] ?? 10;
      $progress    = $user_bottles;
      $percent     = min(100, ($progress / $goal) * 100);
      $is_complete = ($row['status'] == 1 || $row['status'] === 'completed');
      $has_claim   = !empty($row['claim_status']); // ✅ Safe check
    ?>
    <div class="eco-card">
      <div class="eco-title">♻️ <?= htmlspecialchars($row['title']); ?></div>

      <div class="eco-reward-row">
        <span>Progress</span>
        <span>+<?= (int)$row['reward_points']; ?> pts</span>
      </div>

      <div class="eco-progress-bar">
        <div class="eco-progress-fill" style="width: <?= $percent ?>%;"></div>
      </div>
      <div class="eco-status"><?= $progress ?> / <?= $goal ?> bottles</div>

      <?php if ($progress >= $goal && !$is_complete && !$has_claim): ?>
        <form method="POST" action="mission.php">
          <input type="hidden" name="mission_id" value="<?= $row['id']; ?>">
          <button type="submit" name="claim" class="eco-btn">Claim</button>
        </form>
      <?php else: ?>
        <button class="eco-btn" disabled>
          <?php
            if ($is_complete)   echo 'Completed';
            elseif ($has_claim) echo 'Pending Approval';
            else                echo 'Claim';
          ?>
        </button>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p>No missions found.</p>
<?php endif; ?>
</div>


</div>
</div>
</div>
</div>
</div>


</body>
</html>


