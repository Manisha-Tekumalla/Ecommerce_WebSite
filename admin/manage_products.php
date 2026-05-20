<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';


// DELETE PRODUCT
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");

    $stmt->bind_param("i", $id);

    $stmt->execute();

    header("Location: manage_products.php");
    exit();
}


// FETCH PRODUCT FOR EDIT
$edit_product = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $result = $stmt->get_result();

    $edit_product = $result->fetch_assoc();
}


// UPDATE PRODUCT
if (isset($_POST['update_product'])) {

    $id = $_POST['id'];

    $name = $_POST['name'];

    $price = $_POST['price'];

    $description = $_POST['description'];

    $stmt = $conn->prepare(
        "UPDATE products 
         SET name=?, price=?, description=? 
         WHERE id=?"
    );

    $stmt->bind_param(
        "sdsi",
        $name,
        $price,
        $description,
        $id
    );

    $stmt->execute();

    header("Location: manage_products.php");
    exit();
}


// FETCH ALL PRODUCTS
$stmt = $conn->query("SELECT * FROM products");

$products = $stmt->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>

    <style>

        body{
            font-family:Arial;
            background:#f4f7fa;
        }

        .container{
            width:85%;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:8px;
        }

        h2{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th, td{
            border:1px solid #ddd;
            padding:12px;
        }

        th{
            background:#28a745;
            color:white;
        }

        img{
            width:50px;
        }

        .btn{
            padding:6px 12px;
            text-decoration:none;
            border-radius:5px;
            color:white;
        }

        .edit{
            background:#007bff;
        }

        .delete{
            background:red;
        }

        form{
            margin-top:30px;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-bottom:15px;
        }

        button{
            padding:12px 20px;
            background:#28a745;
            color:white;
            border:none;
            cursor:pointer;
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

        <?php foreach($products as $product): ?>

        <tr>

            <td><?= $product['id']; ?></td>

            <td><?= htmlspecialchars($product['name']); ?></td>

            <td>₹<?= number_format($product['price'],2); ?></td>

            <td><?= htmlspecialchars($product['description']); ?></td>

            <td>

                <?php if(!empty($product['image'])): ?>

                    <img 
                        src="../images/<?= htmlspecialchars($product['image']); ?>"
                    >

                <?php endif; ?>

            </td>

            <td>

                <a 
                    href="manage_products.php?edit=<?= $product['id']; ?>" 
                    class="btn edit"
                >
                    Edit
                </a>

                <a 
                    href="manage_products.php?delete=<?= $product['id']; ?>" 
                    class="btn delete"
                    onclick="return confirm('Delete this product?')"
                >
                    Delete
                </a>

            </td>

        </tr>

        <?php endforeach; ?>

    </table>


    <?php if($edit_product): ?>

        <h2>Edit Product</h2>

        <form method="POST">

            <input 
                type="hidden" 
                name="id"
                value="<?= $edit_product['id']; ?>"
            >

            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($edit_product['name']); ?>"
                required
            >

            <input
                type="number"
                step="0.01"
                name="price"
                value="<?= $edit_product['price']; ?>"
                required
            >

            <textarea
                name="description"
                required
            ><?= htmlspecialchars($edit_product['description']); ?></textarea>

            <button type="submit" name="update_product">
                Update Product
            </button>

        </form>

    <?php endif; ?>

</div>

</body>
</html>