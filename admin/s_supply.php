<?php
include '../includes/connection.php';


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



<!-- Redeem School Supplies -->
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/admin/supply.css">
</head>

<div class="dashboard-river">

  <div class="dashboard-container">

    <div class="dashboard">

      <div class="ui-row-1">

      <div class="logo-comp" style="display: flex; align-items: center; gap: 10px;">
 
 <a href="/eco_trades/admin/admin_dash.php " style="display: flex; align-items: center; text-decoration: none;">
   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
     <path d="M10 6 L6 10 L10 14" stroke="#526E48" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
     <path d="M6 10 H15 C18 10 18 17 15 17" stroke="#526E48" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
   </svg>
 </a>

 <!-- Logo Text -->
 <a href="/eco_trades/admin/admin_dash.php" style="text-decoration: none; color: inherit;">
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