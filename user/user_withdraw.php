<?php
session_start();
include '../includes/connection.php';

// Fetch user points
$userId = $_SESSION['user'];
$sql = "SELECT points, total_bottles FROM user WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$points = $user['points'] ?? 0;
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Settings</title>
  <link rel="stylesheet" href="/eco_trades/assets/css/base.css">
  <link rel="stylesheet" href="/eco_trades/assets/css/user/user_withdraw.css">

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
<div class="container">

  <!-- Points Card (Full Width) -->
  <div class="points-card card">
    <h2>Points Available</h2>
    <span class="points-number" id="points"><?= htmlspecialchars($points) ?></span>
  </div>

  <!-- Row for Info + Form -->
  <div class="row">
   <!-- Info Card -->
<div class="info-card card">
  <h3>Withdrawal Information</h3>

  <p><strong>Points to Peso Conversion:</strong> ₱1 = 20 points</p>

  <p><strong>Suggested Withdrawals:</strong></p>
  <ul>
    <li>₱10 → 200 points</li>
    <li>₱20 → 400 points</li>
    <li>₱30 → 600 points</li>
    <li>₱40 → 800 points</li>
    <li>₱50 → 1,000 points</li>
    <li>₱60 → 1,200 points</li>
  </ul>

  <p><strong>Minimum Withdrawal:</strong> ₱10 (200 points)</p>
  <p><strong>Maximum Withdrawal:</strong> ₱500 (10,000 points)</p>

  <p><strong>Important Notes:</strong></p>
  <ul>
    <li>Ensure your Name and Number are correct before submitting.</li>
    <li>Points will be deducted automatically after a successful withdrawal.</li>
    <li>If you do not have enough points, you cannot withdraw the selected amount.</li>
  </ul>
</div>


    <!-- Form Card -->
    <div class="form-card card">
      <div id="alertMessage"></div>

      <div class="form-group">
        <label for="userName">Name</label>
        <input type="text" id="userName" placeholder="Enter Your Name">
      </div>

      <div class="form-group">
        <label for="userNumber">Number</label>
        <input type="tel" id="userNumber" placeholder="Enter Your Number">
      </div>

      <div class="form-group">
        <label for="amount">Enter Points to Withdraw:</label>
        <input type="number" id="amount" name="amount" placeholder="Enter amount" min="1" max="500">
      </div>

      <div class="form-group">
        <label>Select Suggested Amount:</label>
        <div class="amount-buttons" id="amountButtonsContainer"></div>
      </div>

      <button id="withdrawBtn">Withdraw</button>
    </div>
  </div>
</div>




 </div>

 <script>
  const pointsDisplay = document.getElementById('points');
  const amountInput = document.getElementById('amount');
  const withdrawBtn = document.getElementById('withdrawBtn');
  const amountButtonsContainer = document.getElementById('amountButtonsContainer');
  const alertMessage = document.getElementById('alertMessage');

  const suggestedAmounts = [10, 20, 30, 40, 50, 60];
  const POINTS_PER_PESO = 20; // conversion rate: ₱1 = 20 points

  function showAlert(message) {
    alertMessage.textContent = message;
  }

  function clearAlert() {
    alertMessage.textContent = '';
  }

  function populateSuggestedAmounts() {
    const points = parseInt(pointsDisplay.textContent);
    amountButtonsContainer.innerHTML = '';

    suggestedAmounts.forEach(peso => {
      const requiredPoints = peso * POINTS_PER_PESO;
      const btn = document.createElement('button');
      btn.className = 'amount-btn';
      btn.textContent = `₱${peso}`;

      btn.addEventListener('click', () => {
        if (requiredPoints > points) {
          showAlert(`You need ${requiredPoints - points} more points to withdraw ₱${peso}.`);
        } else {
          clearAlert();
          document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('selected'));
          btn.classList.add('selected');
          amountInput.value = peso;
        }
      });

      amountButtonsContainer.appendChild(btn);
    });
  }

  populateSuggestedAmounts();

  withdrawBtn.addEventListener('click', () => {
    clearAlert();
    const userName = document.getElementById('userName').value.trim();
    const userNumber = document.getElementById('userNumber').value.trim();
    const amount = parseInt(amountInput.value);
    const availablePoints = parseInt(pointsDisplay.textContent);

    if (!userName || !userNumber || !amount || isNaN(amount)) {
      showAlert("Please complete all fields.");
      return;
    }

    const requiredPoints = amount * POINTS_PER_PESO;
    if (requiredPoints > availablePoints) {
      showAlert(`You need ${requiredPoints - availablePoints} more points to withdraw ₱${amount}.`);
      return;
    }

    fetch('../user/process_withdrawal.php', {
      method: 'POST',
      body: new URLSearchParams({ userName, userNumber, amount })
    })
    .then(res => res.text())
    .then(data => {
      alert(data);
      pointsDisplay.textContent = availablePoints - requiredPoints;
      amountInput.value = '';
      document.getElementById('userName').value = '';
      document.getElementById('userNumber').value = '';
      document.querySelectorAll('.amount-btn').forEach(btn => btn.classList.remove('selected'));
    })
    .catch(err => {
      console.error(err);
      showAlert("Something went wrong.");
    });
  });
</script>

</body>
</html>


