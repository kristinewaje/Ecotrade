<?php
session_start();

require_once __DIR__ . '/../includes/connection.php';

// Check admin session (super_admin in this case)
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Assume super_admin id is stored in session for point updates
$super_admin_username = $_SESSION['admin'];
$super_admin = null;

// Fetch super_admin info once for points adjustments
$stmt = $conn->prepare("SELECT * FROM super_admin WHERE username = ?");
$stmt->bind_param("s", $super_admin_username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 1) {
    $super_admin = $result->fetch_assoc();
}
$stmt->close();

if (!$super_admin) {
    die("Super Admin not found.");
}

// === ACTION HANDLERS ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // When adding new admin, get points from super_admin points field
    // For edit, points come from POST input.
    $points_posted = intval($_POST['points'] ?? 0);

    if ($id) {
        // EDIT admin
        // Get old points from DB for comparison
        $stmt = $conn->prepare("SELECT points FROM admins WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $old_admin = $res->fetch_assoc();
        $stmt->close();

        if (!$old_admin) {
            die("Admin not found.");
        }

        $old_points = intval($old_admin['points']);
        $points_diff = $points_posted - $old_points;

        // Check if super_admin has enough points if points_diff > 0
        if ($points_diff > 0 && $points_diff > $super_admin['points']) {
            die("Not enough points in Super Admin to increase Admin points.");
        }

        // Update admins table
        if (!empty($password)) {
            $stmt = $conn->prepare("UPDATE admins SET username=?, password=?, points=? WHERE id=?");
            if (!$stmt) die("Prepare failed: " . $conn->error);
            $stmt->bind_param("ssii", $username, $password, $points_posted, $id);
        } else {
            $stmt = $conn->prepare("UPDATE admins SET username=?, points=? WHERE id=?");
            if (!$stmt) die("Prepare failed: " . $conn->error);
            $stmt->bind_param("sii", $username, $points_posted, $id);
        }
        if (!$stmt->execute()) die("Execute failed: " . $stmt->error);
        $stmt->close();

        // Adjust super_admin points
        $new_super_admin_points = $super_admin['points'] - $points_diff;
        if ($new_super_admin_points < 0) $new_super_admin_points = 0; // Safety check

        $stmt = $conn->prepare("UPDATE super_admin SET points = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_super_admin_points, $super_admin['id']);
        $stmt->execute();
        $stmt->close();

    } else {
        // ADD new admin

        // Get points input from user
$points = intval($_POST['points'] ?? 0);

if ($points <= 0) {
    die("Points must be greater than zero.");
}

// Check if super_admin has enough points to assign
if ($points > $super_admin['points']) {
    die("Points exceed available Super Admin points.");
}

if (empty($username) || empty($password)) {
    die("Username and password are required");
}

// Insert new admin with input points
$stmt = $conn->prepare("INSERT INTO admins (username, password, points, is_active) VALUES (?, ?, ?, 0)");
if (!$stmt) die("Prepare failed: " . $conn->error);
$stmt->bind_param("ssi", $username, $password, $points);
if (!$stmt->execute()) die("Execute failed: " . $stmt->error);
$stmt->close();

// Deduct assigned points from super_admin
$new_super_admin_points = $super_admin['points'] - $points;

$stmt = $conn->prepare("UPDATE super_admin SET points = ? WHERE id = ?");
$stmt->bind_param("ii", $new_super_admin_points, $super_admin['id']);
$stmt->execute();
$stmt->close();

    }

    // Refresh super_admin points from DB after update for further use
    $stmt = $conn->prepare("SELECT points FROM super_admin WHERE id = ?");
    $stmt->bind_param("i", $super_admin['id']);
    $stmt->execute();
    $res = $stmt->get_result();
    $super_admin = $res->fetch_assoc();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// === DELETE HANDLER ===
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Get admin points before delete
    $stmt = $conn->prepare("SELECT points FROM admins WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $admin = $res->fetch_assoc();
    $stmt->close();

    if (!$admin) {
        die("Admin not found.");
    }

    $admin_points = intval($admin['points']);

    // Delete admin
    $stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }
    $stmt->close();

    // Return points to super_admin
    $new_super_admin_points = $super_admin['points'] + $admin_points;
    $stmt = $conn->prepare("UPDATE super_admin SET points = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_super_admin_points, $super_admin['id']);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// === EDIT HANDLER ===
$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM admins WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $editData = $result->fetch_assoc();
    $stmt->close();
}

// === GET ALL ADMINS ===
$result = $conn->query("SELECT * FROM admins ORDER BY id DESC");
if (!$result) {
    die("Query failed: " . $conn->error);
}
$admins = [];
while ($row = $result->fetch_assoc()) {
    $admins[] = $row;
}
$result->free();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Super Admin Panel</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { padding: 10px 14px; border: 1px solid #ccc; text-align: left; }
        th { background-color: #f0f0f0; }
        .form-box { max-width: 400px; background: #f9f9f9; padding: 20px; border: 1px solid #ddd; margin-bottom: 30px; }
        .btn { padding: 6px 12px; border: none; cursor: pointer; }
        .btn-edit { background: #007bff; color: white; }
        .btn-delete { background: #dc3545; color: white; }
        .status-dot { height: 12px; width: 12px; border-radius: 50%; display: inline-block; }
        .green { background-color: green; }
        .red { background-color: red; }
    </style>
</head>
<body>

<h2>Super Admin Settings</h2>

<div class="form-box">
    <h3><?= $editData ? "Edit Admin" : "Add New Admin" ?></h3>
    <form method="post">
        <?php if ($editData): ?>
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
        <?php endif; ?>

        <label>Username:</label><br>
        <input type="text" name="username" value="<?= htmlspecialchars($editData['username'] ?? '') ?>" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" <?= $editData ? '' : 'required' ?>><br>
        <?php if ($editData): ?>
            <small>Leave blank to keep current password</small><br>
        <?php endif; ?>
        <br>

        <label>Points:</label><br>
        <input type="number" name="points" value="<?= htmlspecialchars($editData['points'] ?? 0) ?>" required><br><br>

        <!-- Removed is_active checkbox as requested -->

        <button type="submit" class="btn btn-edit"><?= $editData ? "Update" : "Add" ?> Admin</button>
    </form>
</div>

<h3>Registered Admins</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Points</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($admins as $admin): ?>
        <tr>
            <td><?= $admin['id'] ?></td>
            <td><?= htmlspecialchars($admin['username']) ?></td>
            <td><?= $admin['points'] ?></td>
            <td>
                <span class="status-dot <?= $admin['is_active'] ? 'green' : 'red' ?>"></span>
                <?= $admin['is_active'] ? 'Active' : 'Offline' ?>
            </td>
            <td>
                <a href="?edit=<?= $admin['id'] ?>"><button class="btn btn-edit">Edit</button></a>
                <a href="?delete=<?= $admin['id'] ?>" onclick="return confirm('Are you sure?')">
                    <button class="btn btn-delete">Delete</button>
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
