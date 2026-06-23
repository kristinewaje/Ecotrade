<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'eco_trade');
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the session for admin is set
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}


function uploadImage($fileInput, $oldImage = null) {
    if (!empty($_FILES[$fileInput]['name'])) {
        $uploadDir = dirname(__DIR__) . '/assets/uploads/';
        $fileName = time() . '_' . basename($_FILES[$fileInput]['name']);
        $targetFile = $uploadDir . $fileName;
        $relativePath = 'assets/uploads/' . $fileName;

        if (!is_dir($uploadDir)) {
            echo "Upload directory does not exist.<br>";
        } elseif (!is_writable($uploadDir)) {
            echo "Upload directory is not writable.<br>";
        }

        if (move_uploaded_file($_FILES[$fileInput]['tmp_name'], $targetFile)) {
            return $relativePath;
        } else {
            echo "Error: Failed to move uploaded file.<br>";
            print_r($_FILES[$fileInput]);
            exit();
        }
    }
    return $oldImage;
}

// Add item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $imagePath = uploadImage('image');

    if ($imagePath) {
        $stmt = $conn->prepare("INSERT INTO school_supplies (name, quantity, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sids", $name, $quantity, $price, $imagePath);
        $stmt->execute();
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Update item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_item'])) {
    $id = $_POST['item_id'];
    $name = $_POST['edit_name'];
    $quantity = $_POST['edit_quantity'];
    $price = $_POST['edit_price'];
    $oldImage = $_POST['existing_image'];
    $imagePath = uploadImage('edit_image', $oldImage);

    $stmt = $conn->prepare("UPDATE school_supplies SET name=?, quantity=?, price=?, image=? WHERE id=?");
    $stmt->bind_param("sidsi", $name, $quantity, $price, $imagePath, $id);
    $stmt->execute();

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Delete item
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM school_supplies WHERE id = $id");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Fetch items
$items = $conn->query("SELECT * FROM school_supplies");
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/super_admin/super_admin_dash.css">
</head>

<div class="dashboard-river">

  <div class="dashboard-container">

    <div class="dashboard">

      <div class="ui-row-1">

        <div class="logo-comp">
          <div><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-bell-fill" viewBox="0 0 16 16">
            <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zm.995-14.901a1 1 0 1 0-1.99 0A5.002 5.002 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901z" />
          </svg>
            <g>
                <path d="M48.523,73.196h18.131c5.597,0,10.137-4.536,10.137-10.134c0-5.6-4.54-10.137-10.137-10.137H48.523 c-5.599,0-10.137,4.537-10.137,10.137C38.387,68.66,42.925,73.196,48.523,73.196z" />
                <path d="M47.628,123.657c0-5.598-4.54-10.137-10.137-10.137H19.357c-5.599,0-10.135,4.539-10.135,10.137 c0,5.597,4.536,10.135,10.135,10.135h18.134C43.088,133.792,47.628,129.254,47.628,123.657z" />
                <path d="M277.643,95.387h-18.135c-5.597,0-10.137,4.539-10.137,10.135c0,5.601,4.54,10.137,10.137,10.137h18.135 c5.599,0,10.135-4.536,10.135-10.137C287.777,99.926,283.241,95.387,277.643,95.387z" />
                <path d="M140.148,203.69v83.173c0,5.598,4.54,10.137,10.137,10.137c5.599,0,10.137-4.539,10.137-10.137V203.69h93.406 c5.597,0,10.137-4.539,10.137-10.136c0-5.598-4.54-10.137-10.137-10.137H227.05c3.911-8.197,5.898-17.617,5.898-28.209 c0-29.299-21.058-60.583-39.637-88.187c-5.055-7.506-9.829-14.599-13.809-21.124c-1.689-3.791-1.094-19.677,1.284-34.106 c0.487-2.938-0.344-5.942-2.271-8.212c-1.926-2.27-4.752-3.58-7.73-3.58h-40.998c-2.977,0-5.803,1.313-7.729,3.58 c-1.924,2.268-2.755,5.271-2.273,8.21c2.383,14.432,2.978,30.316,1.288,34.107c-3.984,6.527-8.759,13.619-13.813,21.126 c-18.579,27.604-39.639,58.887-39.639,88.186c0,10.592,1.987,20.012,5.902,28.209H46.745c-5.601,0-10.137,4.539-10.137,10.137 c0,5.597,4.536,10.136,10.137,10.136H140.148z M202.707,183.418H97.864c-6.701-7.003-9.968-16.27-9.968-28.209 c0-23.111,19.222-51.669,36.182-76.865c5.209-7.738,10.13-15.05,14.363-21.993c4.769-7.819,4.27-23.774,2.954-36.077h17.781 c-1.316,12.302-1.813,28.257,2.952,36.077c4.233,6.943,9.153,14.252,14.362,21.992c16.96,25.197,36.184,53.755,36.184,76.866 C212.675,167.148,209.406,176.417,202.707,183.418z" />
              </g>
            </svg>
            
            <span class="badge">5</span>
            
          </div>

          <p>EcoTrade</p>
        </div>
        <!-- Notification Badge -->
          <!-- Dropdown menu -->
        <div class="dropdown-menu">
          <ul>
            <li><a href="admin_cashout_requests.php">Pending Cashout</a></li>
            <li><a href="#">Redemptions</a></li>
            <li><a href="achievements.php">Achievements</a></li>
            <li><a href="#">Messages</a></li>
          </ul>
        </div>

        <!--end of notification -->


        <div class="points-box">
          <span id="points">500</span>
        </div>

        <div class="popup-modal" id="popupModal">
          <div class="popup-content">
            <span class="close-btn" id="closeBtn">&times;</span>
            <p>You have <strong>500</strong> points available!</p>
            <input type="text" id="userId" placeholder="Enter User ID" class="w-full px-4 py-2 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <input type="number" id="pointsInput" placeholder="Enter points to Transfer" min="1" max="500" />
    
            <button onclick="convertPoints()">Transfer</button>
            
            <script>
  async function openModal() {
    try {
      const response = await fetch('get_admin_points.php');
      const data = await response.json();

      if (data.points !== undefined) {
        document.getElementById('pointsDisplay').textContent = data.points;
        document.getElementById('pointsInput').max = data.points;
        document.getElementById('popupModal').style.display = 'block';
      } else {
        alert("Could not fetch admin points.");
      }
    } catch (err) {
      console.error("Error fetching admin points:", err);
    }
  }

  // Close modal
  document.getElementById('closeBtn').onclick = () => {
    document.getElementById('popupModal').style.display = 'none';
  };
</script>

          </div>
        </div>




        </script>

        
        <div class="search">
          <input type="search" id="search" name="search" placeholder="Search">
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"  class="fa-solid fa-bottle-water" viewBox="0 0 16 16">
            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
          </svg>
        </div>



        <div class="profile">
          <!--space middle center search-->
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-gear-fill" viewBox="0 0 16 16">
            <path d="M120 0l80 0c13.3 0 24 10.7 24 24l0 40L96 64l0-40c0-13.3 10.7-24 24-24zM32 167.5c0-19.5 10-37.6 26.6-47.9l15.8-9.9C88.7 100.7 105.2 96 122.1 96l75.8 0c16.9 0 33.4 4.7 47.7 13.7l15.8 9.9C278 129.9 288 148 288 167.5c0 17-7.5 32.3-19.4 42.6C280.6 221.7 288 238 288 256c0 19.1-8.4 36.3-21.7 48c13.3 11.7 21.7 28.9 21.7 48s-8.4 36.3-21.7 48c13.3 11.7 21.7 28.9 21.7 48c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64c0-19.1 8.4-36.3 21.7-48C40.4 388.3 32 371.1 32 352s8.4-36.3 21.7-48C40.4 292.3 32 275.1 32 256c0-18 7.4-34.3 19.4-45.9C39.5 199.7 32 184.5 32 167.5zM96 240c0 8.8 7.2 16 16 16l96 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0c-8.8 0-16 7.2-16 16zm16 112c-8.8 0-16 7.2-16 16s7.2 16 16 16l96 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0z"/></svg>
          </svg>

          <!-- Arrow Down SVG (place dropdown log out)-->
           
          <div class="profile-container">
  <div class="profile-avatar" onclick="toggleDropdown('dropdownMenu')"></div>
  <div id="dropdownMenu" class="dropdown-menu-profile">
    <a href="admin_setting.php" class="dropdown-item">Account Settings</a>
    <div class="dropdown-item" onclick="confirmLogout()">Log out</div>
  </div>
</div>

<script>
  function confirmLogout() {
    if (confirm("Are you sure you want to log out?")) {
      window.location.href = "/eco_trades/logout.php";
    }
  }
</script>


                    
        </div>
        <div class="profile-small">
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
          </svg>
        </div>
      </div>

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

         <!-- END of Arrow Down SVG (place dropdown log out)-->




      <div class="ui-row-2">

        <div class="left-sidebar">

          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293l6-6zm5-.793V6l-2-2V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5z" />
              <path fill-rule="evenodd" d="M7.293 1.5a1 1 0 0 1 1.414 0l6.647 6.646a.5.5 0 0 1-.708.708L8 2.207 1.354 8.854a.5.5 0 1 1-.708-.708L7.293 1.5z" />
            </svg>
          </div>

          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-bar-chart-fill" viewBox="0 0 16 16">
              <path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2z" />
            </svg>
          </div>

          <div>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M120 0l80 0c13.3 0 24 10.7 24 24l0 40L96 64l0-40c0-13.3 10.7-24 24-24zM32 167.5c0-19.5 10-37.6 26.6-47.9l15.8-9.9C88.7 100.7 105.2 96 122.1 96l75.8 0c16.9 0 33.4 4.7 47.7 13.7l15.8 9.9C278 129.9 288 148 288 167.5c0 17-7.5 32.3-19.4 42.6C280.6 221.7 288 238 288 256c0 19.1-8.4 36.3-21.7 48c13.3 11.7 21.7 28.9 21.7 48s-8.4 36.3-21.7 48c13.3 11.7 21.7 28.9 21.7 48c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64c0-19.1 8.4-36.3 21.7-48C40.4 388.3 32 371.1 32 352s8.4-36.3 21.7-48C40.4 292.3 32 275.1 32 256c0-18 7.4-34.3 19.4-45.9C39.5 199.7 32 184.5 32 167.5zM96 240c0 8.8 7.2 16 16 16l96 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0c-8.8 0-16 7.2-16 16zm16 112c-8.8 0-16 7.2-16 16s7.2 16 16 16l96 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0z"/></svg>
            </svg>
          </div>

          
       
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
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
            <a href="javascript:void(0);" title="Explore">
            <a href="explore.php">Take a Look</a>
            </a>
          </div>
          <hr>
          <!-- Redeem School Supplies -->
                            <h2>School Supplies Inventory</h2>

                <div class="top-bar">
                    <button class="add-btn" onclick="document.getElementById('addModal').style.display='flex'">+ Add New Item</button>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Picture</th>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Points</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $items->fetch_assoc()): ?>
                        <tr>
                            <td><img src="<?= '../' . htmlspecialchars($row['image']) ?>" alt="Image"></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= $row['quantity'] ?></td>
                            <td><?= number_format($row['price'], 2) ?></td>
                            <td>
                                <button class="action-btn edit-btn" onclick="openEditModal(<?= $row['id'] ?>, '<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>', <?= $row['quantity'] ?>, <?= $row['price'] ?>, '<?= $row['image'] ?>')">Edit</button>
                                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this item?')">
                                    <button class="action-btn delete-btn">Delete</button>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <!-- Add Modal -->
                <div class="modal" id="addModal">
                    <div class="modal-content">
                        <span class="close-btn" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
                        <h3>Add New Item</h3>
                        <form method="POST" enctype="multipart/form-data">
                            <input type="text" name="name" placeholder="Item Name" required>
                            <input type="number" name="quantity" placeholder="Quantity" required>
                            <input type="number" name="price" placeholder="Price" step="0.01" required>
                            <input type="file" name="image" accept="image/*" required>
                            <button type="submit" name="add_item">Add Item</button>
                        </form>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal" id="editModal">
                    <div class="modal-content">
                        <span class="close-btn" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
                        <h3>Edit Item</h3>
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="item_id" id="edit_id">
                            <input type="hidden" name="existing_image" id="existing_image">
                            <input type="text" name="edit_name" id="edit_name" required>
                            <input type="number" name="edit_quantity" id="edit_quantity" required>
                            <input type="number" name="edit_price" id="edit_price" placeholder="Price" step="0.01" required>
                            <input type="file" name="edit_image" accept="image/*">
                            <button type="submit" name="edit_item">Update Item</button>
                        </form>
                    </div>
                </div>

                <script>
                    function openEditModal(id, name, quantity, price, imagePath) {
                        document.getElementById('edit_id').value = id;
                        document.getElementById('edit_name').value = name;
                        document.getElementById('edit_quantity').value = quantity;
                        document.getElementById('edit_price').value = price;
                        document.getElementById('existing_image').value = imagePath;
                        document.getElementById('editModal').style.display = 'flex';
                    }

                    window.onclick = function(e) {
                        if (e.target.classList.contains('modal')) {
                            e.target.style.display = 'none';
                        }
                    }
                </script>
       
          <!-- End of Redeem School Supplies-->
          <br>
          <br>

          <hr>
          
          <div class="featured-users">

            <h2>What the<br><span>Heck</span></h2>

            <!-- Start Social logo link-->
            <div>
              <div>
                <div></div>
                <div>
                  <h3>Social Platforms</h3> 
                  <div>
                      <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.582 0-.001 3.603-.001 8.05 0 12.06 2.926 15.396 6.75 16v-5.625H4.897V8.05H6.75V6.275c0-1.82 1.066-2.825 2.703-2.825.785 0 1.602.14 1.602.14v1.757h-.902c-.89 0-1.17.553-1.17 1.12V8.05h1.99l-.318 2.325H8.984V16c3.824-.604 6.75-3.94 6.75-7.951z"/>
                      </svg>                          
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z" />
                    </svg>    
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z" />
                    </svg>
                  </div>            
                </div>
              </div>
              <!-- End of Social logo link-->


              <!--CATEGORIES-->
              <div>
              </div>
              <!--end of CATEGORIES-->

            </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

</div>



<script>
  document.querySelector('.logo-comp').addEventListener('click', function () {
    const dropdown = document.querySelector('.dropdown-menu');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
  });

  // Optional: Click outside to close
  document.addEventListener('click', function (e) {
    const logoComp = document.querySelector('.logo-comp');
    const dropdown = document.querySelector('.dropdown-menu');

    if (!logoComp.contains(e.target)) {
      dropdown.style.display = 'none';
    }
  });
</script>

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

</body>
</html>