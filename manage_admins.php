<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] !== 'master') {
    header("Location: myaccount.php");
    exit;
}
include 'db.php';

// Handle Add Admin
if (isset($_POST['add_admin'])) {
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO admins (email, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $password, $role);
    if ($stmt->execute()) {
        $success = "✅ Admin added successfully!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }
    $stmt->close();
}

// Handle Delete Admin
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Prevent self-deletion
    $check_stmt = $conn->prepare("SELECT email FROM admins WHERE id = ?");
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    $res = $check_stmt->get_result();
    $admin_to_del = $res->fetch_assoc();
    
    if ($admin_to_del && $admin_to_del['email'] !== $_SESSION['admin_email']) {
        $del_stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
        $del_stmt->bind_param("i", $id);
        $del_stmt->execute();
        $success = "🗑️ Admin removed successfully!";
        $del_stmt->close();
    } else {
        $error = "🚫 You cannot delete yourself!";
    }
    $check_stmt->close();
}

// Handle Update Admin
if (isset($_POST['update_admin'])) {
    $id = intval($_POST['admin_id']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    
    // Check if password reset is requested
    if (!empty($_POST['new_password'])) {
        $password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE admins SET email = ?, password = ?, role = ? WHERE id = ?");
        $stmt->bind_param("sssi", $email, $password, $role, $id);
    } else {
        $stmt = $conn->prepare("UPDATE admins SET email = ?, role = ? WHERE id = ?");
        $stmt->bind_param("ssi", $email, $role, $id);
    }

    if ($stmt->execute()) {
        $success = "✅ Admin updated successfully!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }
    $stmt->close();
}

// Fetch Admin for Editing
$edit_admin = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM admins WHERE id = $edit_id");
    $edit_admin = $res->fetch_assoc();
}

$admins = $conn->query("SELECT * FROM admins ORDER BY role DESC, created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admins - Purse Palace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .admin-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 30px;
        }

        .section-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }

        .section-card h3 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 25px;
            font-size: 1.5rem;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 15px;
            border-bottom: 1px solid #f2f2f2;
        }

        th {
            color: var(--text-light);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .role-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .role-master { background: #fff8e6; color: #b8860b; border: 1px solid #ffd700; }
        .role-admin { background: #f0f4ff; color: #4361ee; border: 1px solid #d0e0ff; }

        .btn-action {
            text-decoration: none;
            font-size: 1.1rem;
            transition: 0.3s;
            margin-right: 10px;
        }

        .btn-edit { color: var(--primary); }
        .btn-edit:hover { transform: scale(1.1); }

        .btn-delete { color: #ff4757; }
        .btn-delete:hover { transform: scale(1.1); }

        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-main); }
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
        }

        .btn-submit {
            background: var(--luxury-black);
            color: var(--luxury-gold);
            padding: 15px;
            border: none;
            border-radius: 12px;
            width: 100%;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-submit:hover { background: var(--luxury-gold); color: var(--luxury-black); }

        .status-msg {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
        }
        .success { background: #e3fcef; color: #00b894; border: 1px solid #00b894; }
        .error { background: #feebeb; color: #ff7675; border: 1px solid #ff7675; }

        @media (max-width: 900px) {
            .admin-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php include 'admin_sidebar.php'; ?>

    <div class="main">
        <header style="margin-bottom: 40px;">
            <h1 style="font-family: 'Playfair Display', serif; font-size: 2.2rem; color: var(--secondary);">Manage Team 👑</h1>
            <p style="color: var(--text-light);">Master Admin control panel for administrator accounts.</p>
        </header>

        <?php if(isset($success)): ?>
            <div class="status-msg success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <div class="status-msg error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="admin-container">
            <!-- Admin List -->
            <div class="section-card">
                <h3>Current Administrators</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $admins->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['email']); ?></strong></td>
                            <td>
                                <span class="role-badge role-<?php echo $row['role']; ?>">
                                    <?php echo $row['role']; ?>
                                </span>
                            </td>
                            <td><small><?php echo date('M d, Y', strtotime($row['created_at'])); ?></small></td>
                            <td>
                                <?php if($row['email'] !== $_SESSION['admin_email']): ?>
                                    <a href="?edit=<?php echo $row['id']; ?>" class="btn-action btn-edit" title="Edit Admin">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Remove this administrator?')" title="Delete Admin">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="?edit=<?php echo $row['id']; ?>" class="btn-action btn-edit" title="Edit Profile">
                                        <i class="fas fa-user-edit"></i>
                                    </a>
                                    <span style="color: var(--text-light); font-size: 0.8rem;">(You)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Add/Edit Admin Form -->
            <div class="section-card">
                <?php if ($edit_admin): ?>
                    <h3>Edit Administrator</h3>
                    <form method="POST">
                        <input type="hidden" name="admin_id" value="<?php echo $edit_admin['id']; ?>">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($edit_admin['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>New Password (Leave blank to keep current)</label>
                            <input type="password" name="new_password" placeholder="••••••••">
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" <?php echo ($edit_admin['email'] == $_SESSION['admin_email']) ? 'disabled' : ''; ?>>
                                <option value="admin" <?php echo ($edit_admin['role'] == 'admin') ? 'selected' : ''; ?>>Normal Admin</option>
                                <option value="master" <?php echo ($edit_admin['role'] == 'master') ? 'selected' : ''; ?>>Master Admin</option>
                            </select>
                            <?php if ($edit_admin['email'] == $_SESSION['admin_email']): ?>
                                <input type="hidden" name="role" value="master">
                                <small style="color: var(--text-light);">* You cannot change your own role.</small>
                            <?php endif; ?>
                        </div>
                        <button type="submit" name="update_admin" class="btn-submit">Update Admin Account</button>
                        <a href="manage_admins.php" style="display: block; text-align: center; margin-top: 15px; color: var(--text-light); text-decoration: none;">Cancel Edit</a>
                    </form>
                <?php else: ?>
                    <h3>Add Administrator</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="admin@example.com" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role">
                                <option value="admin">Normal Admin</option>
                                <option value="master">Master Admin</option>
                            </select>
                        </div>
                        <button type="submit" name="add_admin" class="btn-submit">Add Admin Account</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
