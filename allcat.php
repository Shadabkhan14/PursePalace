<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}
include 'db.php'; // database connection

// Fetch all categories
$sql = "SELECT * FROM categories ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>All Categories - Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin_style.css">
  <style>
    /* Table Styling to match premium look */
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      border-radius: 12px;
      overflow: hidden;
      margin-top: 20px;
    }

    th, td {
      padding: 18px;
      text-align: left;
    }

    th {
      background-color: #fcfcfc;
      font-weight: 600;
      color: var(--text-light);
      border-bottom: 2px solid #f0f0f0;
      font-size: 0.9rem;
      text-transform: uppercase;
    }

    td {
      border-bottom: 1px solid #f9f9f9;
      font-size: 1rem;
    }

    tr:hover {
      background-color: #fbfbfb;
    }

    .btn-icon {
      width: 36px;
      height: 36px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
      text-decoration: none;
      transition: 0.3s;
      font-size: 1rem;
    }

    .btn-edit { 
      background-color: var(--secondary); 
      color: white;
      margin-right: 8px; 
    }
    .btn-delete { 
      background-color: #feebeb; 
      color: #ff7675; 
    }

    .btn-edit:hover { 
      background-color: var(--primary); 
      color: var(--secondary); 
      transform: translateY(-2px);
    }
    .btn-delete:hover { 
      background-color: #ff7675; 
      color: white; 
      transform: translateY(-2px);
    }

    .actions-cell {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .btn-add {
      background: var(--primary);
      color: var(--secondary);
      padding: 12px 25px;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
      font-size: 0.9rem;
    }

    .btn-add:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
    }
  </style>
</head>

<body>

  <?php include 'admin_sidebar.php'; ?>

  <!-- Main Content -->
  <div class="main">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; border-bottom: 2px solid var(--primary); padding-bottom: 5px;">Categories</h2>
        <a href="addcat.php" class="btn-add"><i class="fas fa-plus"></i> New Category</a>
    </div>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while ($categories = $result->fetch_assoc()): ?>
            <tr>
              <td data-label="ID"><?php echo $categories['id']; ?></td>
              <td data-label="Name"><?php echo $categories['name']; ?></td>
              <td data-label="Action" class="actions-cell">
                <a href="editcat.php?id=<?php echo $categories['id']; ?>" class="btn-icon btn-edit" title="Edit Category"><i class="fas fa-edit"></i></a>
                <a href="deletecat.php?id=<?php echo $categories['id']; ?>" class="btn-icon btn-delete" title="Delete Category" onclick="return confirm('Are you sure?');"><i class="fas fa-trash-alt"></i></a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="3">No categories found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</body>

</html>
<style>
  .sidebar a:hover, .sidebar a.active {
    background-color: var(--primary);
    color: var(--secondary);
}
</style>