<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 60%;
            margin: 80px auto;
            background-color: #ffffff;
            padding: 35px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            text-align: center;
        }

        h2 {
            color: #4b3f72;
            margin-bottom: 30px;
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            padding: 14px 28px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-size: 16px;
            border-radius: 8px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        nav a:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(118, 75, 162, 0.4);
        }

        .logout {
            background: linear-gradient(135deg, #ff6a6a, #e53935);
        }

        .logout:hover {
            box-shadow: 0 6px 18px rgba(229, 57, 53, 0.4);
        }

        footer {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
            color: #f1f1f1;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Admin Dashboard</h2>
        <nav>
            <a href="add_product.php">Add Product</a>
            <a href="manage_products.php">Manage Products</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Admin Dashboard</p>
    </footer>

</body>
</html>
