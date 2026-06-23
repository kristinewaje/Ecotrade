<?php
session_start();
include '../includes/connection.php';

// Check user login
if (!isset($_SESSION['user'])) {
    header('Location: /eco_trades/login.php');
    exit;
}

$current_user_id = $_SESSION['user'];

// Fetch current user's username and points
$stmt_user = $conn->prepare("SELECT username, points FROM user WHERE id = ?");
$stmt_user->bind_param("i", $current_user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$current_user = $result_user->fetch_assoc();

if (!$current_user) {
    die("User not found.");
}

$current_username = $current_user['username'];
$current_user_points = $current_user['points'];

// Get transfer message from session if any, then clear it
$transferMessage = '';
if (isset($_SESSION['transferMessage'])) {
    $transferMessage = $_SESSION['transferMessage'];
    unset($_SESSION['transferMessage']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipient_username = trim($_POST['transferRecipientUsername']);
    $transfer_amount = intval($_POST['transferAmount']);

    if ($recipient_username === $current_username) {
        $transferMessage = "❌ You cannot transfer points to yourself.";
    } elseif ($transfer_amount <= 0) {
        $transferMessage = "❌ Please enter a valid amount.";
    } elseif ($transfer_amount > $current_user_points) {
        $transferMessage = "❌ Insufficient points.";
    } else {
        // Check recipient exists
        $stmt_recipient = $conn->prepare("SELECT id, points FROM user WHERE username = ?");
        $stmt_recipient->bind_param("s", $recipient_username);
        $stmt_recipient->execute();
        $result_recipient = $stmt_recipient->get_result();
        $recipient = $result_recipient->fetch_assoc();

        if (!$recipient) {
            $transferMessage = "❌ username is not registered.";
        } else {
            // Begin transaction
            $conn->begin_transaction();

            try {
                // Deduct from sender
                $new_sender_points = $current_user_points - $transfer_amount;
                $stmt_update_sender = $conn->prepare("UPDATE user SET points = ? WHERE id = ?");
                $stmt_update_sender->bind_param("ii", $new_sender_points, $current_user_id);
                $stmt_update_sender->execute();

                // Add to recipient
                $new_recipient_points = $recipient['points'] + $transfer_amount;
                $stmt_update_recipient = $conn->prepare("UPDATE user SET points = ? WHERE id = ?");
                $stmt_update_recipient->bind_param("ii", $new_recipient_points, $recipient['id']);
                $stmt_update_recipient->execute();

                $conn->commit();

                // Update local points variable for display after redirect
                $current_user_points = $new_sender_points;

                // Store success message in session and redirect to prevent resubmission
                $_SESSION['transferMessage'] = "✅ Successfully transferred {$transfer_amount} points to " . strtoupper($recipient_username) . ".";
                header("Location: " . $_SERVER['PHP_SELF']);
                exit;

            } catch (Exception $e) {
                $conn->rollback();
                $transferMessage = "❌ Transfer failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Transfer Points - EcoTrade</title>
  <link rel="stylesheet" href="/eco_trades/assets/css/base.css" />
  <link rel="stylesheet" href="/eco_trades/assets/css/user/transfer.css" />
</head>

<body>
  <div class="dashboard-river">
    <div class="dashboard-container">
      <div class="dashboard">
        <div class="ui-row-1">
          <div class="logo-comp" style="display: flex; align-items: center; gap: 10px;">
            <a href="/eco_trades/user/user_dash.php" style="display: flex; align-items: center; text-decoration: none;">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M10 6 L6 10 L10 14" stroke="#526E48" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M6 10 H15 C18 10 18 17 15 17" stroke="#526E48" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </a>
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

<div class="transfer-container">
  <h2>Transfer Points</h2>
  <p class="points-balance">
    Your Points Balance: 
    <strong><?= htmlspecialchars($current_user_points, ENT_QUOTES, 'UTF-8') ?></strong>
  </p>

  <form id="transferForm" method="POST" onsubmit="return confirmTransfer(event)" novalidate>
    <!-- Recipient Username -->
    <label for="transferRecipientUsername" class="transfer-label">
      <span class="transfer-icon">👤</span> Recipient Username:
    </label>
    <input
      type="text"
      id="transferRecipientUsername"
      name="transferRecipientUsername"
      class="transfer-input"
      placeholder="Enter username..."
      maxlength="20"
      autocomplete="off"
      required
    />

    <!-- Transfer Amount -->
    <label for="transferAmount" class="transfer-label">
      <span class="transfer-icon">🎯</span> Points to Send:
    </label>
    <input
      type="number"
      id="transferAmount"
      name="transferAmount"
      class="transfer-input"
      min="1"
      max="<?= htmlspecialchars($current_user_points, ENT_QUOTES, 'UTF-8') ?>"
      placeholder="Enter amount..."
      required
    />

    <button type="submit" class="transfer-btn" id="transferSubmitBtn">Transfer Points</button>
  </form>

  <p class="transfer-note">⚠️ You can only send available points to registered users.</p>
</div>

<?php if (!empty($transferMessage)): ?>
<div id="transferMessageOverlay" role="alert" aria-live="polite">
  <div id="transferMessagePopup"><?= htmlspecialchars($transferMessage, ENT_QUOTES, 'UTF-8') ?></div>
</div>
<?php endif; ?>


  </div>

  <script>
document.addEventListener('DOMContentLoaded', () => {
  const overlay = document.getElementById('transferMessageOverlay');
  if (overlay) {
    setTimeout(() => {
      overlay.classList.add('hide');
    }, 3000);
  }
});

function confirmTransfer(event) {
  const form = event.target;
  const recipient = document.getElementById('transferRecipientUsername').value.trim();
  const amount = parseInt(document.getElementById('transferAmount').value, 10);

  if (!recipient) {
    alert('Please enter a valid recipient username.');
    return false;
  }

  if (!amount || amount < 1) {
    alert('Please enter a valid amount of points.');
    return false;
  }

  const confirmation = confirm(`Are you sure you want to transfer ${amount} points to ${recipient.toUpperCase()}?`);
  if (confirmation) {
    // Disable button to prevent double submissions
    document.getElementById('transferSubmitBtn').disabled = true;
    document.getElementById('transferSubmitBtn').textContent = 'Processing...';
  }
  return confirmation;
}
</script>

 
</body>
</html>
