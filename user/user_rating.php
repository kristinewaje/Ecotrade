 <!-- not responsive. Doest have function-->

 <?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /eco_trades/index.php");
    exit();
}
include '../includes/connection.php';

// Fetch reviews from DB
$reviews = [];
$sql = "SELECT r.rating, r.comment, u.username, r.created_at
        FROM reviews r 
        JOIN user u ON r.user_id = u.id
        ORDER BY r.created_at DESC LIMIT 20";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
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
  <link rel="stylesheet" href="/eco_trades/assets/css/user/user_rating.css">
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

<!-- MAIN -->
<div class="main-content">
<div class="slider" id="slider">

<!-- Page 1: Rating Form -->
<div class="page">
    <div class="card">
  <h2>Rate Us!</h2>
  <p>Your feedback helps us improve.</p>
  <form id="ratingForm" method="post" action="submit_review.php">
    <div class="stars">
      <input type="radio" id="star5" name="rating" value="5"><label for="star5">&#9733;</label>
      <input type="radio" id="star4" name="rating" value="4"><label for="star4">&#9733;</label>
      <input type="radio" id="star3" name="rating" value="3"><label for="star3">&#9733;</label>
      <input type="radio" id="star2" name="rating" value="2"><label for="star2">&#9733;</label>
      <input type="radio" id="star1" name="rating" value="1"><label for="star1">&#9733;</label>
    </div>
    <textarea name="comment" placeholder="Add a comment..." required></textarea>
    <button type="submit">Send now</button>
  </form>
  <p class="swipe-hint">⬅️ Swipe to see reviews from others</p>
</div>
</div>

<!-- Page 2: Reviews -->
<!-- Page 2: Reviews -->
<div class="page" id="reviewsPage">
   <div id="reviewsContainer">
      <?php if(empty($reviews)): ?>
        <div class="card">No reviews yet. Be the first!</div>
      <?php else: ?>
        <?php foreach($reviews as $r): ?>
          <div class="card">
            <div class="review-stars">
              <?php for($i=0;$i<$r['rating'];$i++) echo "&#9733;"; ?>
              <?php for($i=$r['rating'];$i<5;$i++) echo "&#9734;"; ?>
            </div>
            <div class="review-text"><?=htmlspecialchars($r['comment'])?></div>
            <small>by <?=htmlspecialchars($r['username'])?> on <?=date("M d, Y", strtotime($r['created_at']))?></small>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
   </div>
</div>

</div>
</div>
</div>

<script>
// Swipe slider (kept your logic)
let currentIndex = 0;
const slider = document.getElementById('slider');
const totalPages = document.querySelectorAll('.page').length;
let startX=0,currentX=0,isDragging=false;

function moveSlider(x){slider.style.transform=`translateX(${-currentIndex*100 + x/window.innerWidth*100}%)`;}

slider.addEventListener('mousedown',e=>{startX=e.clientX;isDragging=true;slider.style.transition='none';});
slider.addEventListener('touchstart',e=>{startX=e.touches[0].clientX;isDragging=true;slider.style.transition='none';});
slider.addEventListener('mousemove',e=>{if(!isDragging)return;currentX=e.clientX;moveSlider(currentX-startX);});
slider.addEventListener('touchmove',e=>{if(!isDragging)return;currentX=e.touches[0].clientX;moveSlider(currentX-startX);});

function endSwipe(){
 if(!isDragging)return;
 isDragging=false;
 const diff=currentX-startX;
 if(diff<-50 && currentIndex<totalPages-1)currentIndex++;
 else if(diff>50 && currentIndex>0)currentIndex--;
 slider.style.transition='transform .4s ease';
 slider.style.transform=`translateX(-${currentIndex*100}%)`;
}
slider.addEventListener('mouseup',endSwipe);
slider.addEventListener('touchend',endSwipe);

slider.addEventListener('touchmove', e => {
    if(!isDragging) return;
    currentX = e.touches[0].clientX;
    let diffY = Math.abs(e.touches[0].clientY - e.touches[0].clientY); // optional check
    moveSlider(currentX - startX);
    e.preventDefault(); // prevent vertical scroll while swiping
});

</script>

<script>
function loadReviews() {
  fetch('fetch_reviews.php')
    .then(res => res.json())
    .then(data => {
      const container = document.getElementById('reviewsContainer');
      if (!container) return;
      container.innerHTML = '';

      if (data.length === 0) {
        container.innerHTML = '<div class="card">No reviews yet. Be the first!</div>';
        return;
      }

      data.forEach(r => {
        let stars = '';
        for (let i = 0; i < r.rating; i++) stars += '&#9733;';
        for (let i = r.rating; i < 5; i++) stars += '&#9734;';

        container.innerHTML += `
          <div class="card">
            <div class="review-stars">${stars}</div>
            <div class="review-text">${r.comment}</div>
            <small>by ${r.username} on ${r.created_at}</small>
          </div>
        `;
      });
    })
    .catch(err => console.error('Error loading reviews:', err));
}

// Load immediately & refresh every 10 seconds
loadReviews();
setInterval(loadReviews, 10000);
</script>

</body>
</html>