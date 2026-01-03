<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include '../includes/db.php';
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 60px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #4b3f72;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        td {
            color: #333;
        }

        td img {
            width: 50px;
            height: auto;
            border-radius: 4px;
        }

        .actions a {
            margin: 0 6px;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .actions a:first-child {
            color: #667eea;
            border: 1px solid #667eea;
        }

        .actions a:first-child:hover {
            background-color: #667eea;
            color: white;
        }

        .actions a:last-child {
            color: #e53935;
            border: 1px solid #e53935;
        }

        .actions a:last-child:hover {
            background-color: #e53935;
            color: white;
        }

        .btn-back {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(118, 75, 162, 0.4);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manage Products</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Description</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($products as $product) : ?>
        <tr>
            <td><?= $product['id']; ?></td>
            <td><?= htmlspecialchars($product['name']); ?></td>
            <td>$<?= number_format($product['price'], 2); ?></td>
            <td><?= htmlspecialchars($product['description']); ?></td>
            <td>
                <img src="../images/<?= htmlspecialchars($product['image']); ?>" alt="Product Image">
            </td>
            <td class="actions">
                <a href="edit_product.php?id=<?= $product['id']; ?>">Edit</a>
                <a href="delete_product.php?id=<?= $product['id']; ?>" 
                   onclick="return confirm('Are you sure you want to delete this product?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>

</body>
</html>
