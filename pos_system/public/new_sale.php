<?php
// Include session check and database connection
require_once "../includes/session.php";
require_once "../includes/db.php";

// Fetch products for the dropdown
$products = [];
$sql_fetch_products = "SELECT id, name, quantity, price FROM products WHERE quantity > 0 ORDER BY name";
if($result = $mysqli->query($sql_fetch_products)){
    while($row = $result->fetch_assoc()){
        $products[] = $row;
    }
    $result->free();
}

// Define variables and initialize with empty values
$product_id = $quantity = "";
$product_id_err = $quantity_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Validate product
    if(empty($_POST["product_id"])){
        $product_id_err = "Please select a product.";
    } else {
        $product_id = $_POST["product_id"];
    }

    // Validate quantity
    $input_quantity = trim($_POST["quantity"]);
    if(empty($input_quantity)){
        $quantity_err = "Please enter the quantity.";
    } elseif(!ctype_digit($input_quantity) || $input_quantity <= 0){
        $quantity_err = "Please enter a positive integer value.";
    } else {
        $quantity = $input_quantity;
    }

    // Check stock availability
    $selected_product = null;
    if(empty($product_id_err) && empty($quantity_err)){
        // Re-fetch product details to ensure latest data
        $sql_check_stock = "SELECT quantity, price FROM products WHERE id = ?";
        if($stmt_check = $mysqli->prepare($sql_check_stock)){
            $stmt_check->bind_param("i", $product_id);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            if($result_check->num_rows === 1){
                $selected_product = $result_check->fetch_assoc();
                if ($quantity > $selected_product['quantity']) {
                    $quantity_err = "Not enough stock. Only " . $selected_product['quantity'] . " available.";
                }
            } else {
                $product_id_err = "Selected product not found.";
            }
            $stmt_check->close();
        }
    }

    // Check input errors before processing
    if(empty($product_id_err) && empty($quantity_err)){
        $total_price = $selected_product['price'] * $quantity;
        $new_quantity = $selected_product['quantity'] - $quantity;

        // Start transaction
        $mysqli->begin_transaction();

        try {
            // 1. Insert into sales table
            $sql_sale = "INSERT INTO sales (product_id, quantity, total_price) VALUES (?, ?, ?)";
            $stmt_sale = $mysqli->prepare($sql_sale);
            $stmt_sale->bind_param("iid", $product_id, $quantity, $total_price);
            $stmt_sale->execute();
            $stmt_sale->close();

            // 2. Update products table
            $sql_product = "UPDATE products SET quantity = ? WHERE id = ?";
            $stmt_product = $mysqli->prepare($sql_product);
            $stmt_product->bind_param("ii", $new_quantity, $product_id);
            $stmt_product->execute();
            $stmt_product->close();

            // Commit transaction
            $mysqli->commit();

            // Redirect to reports page
            header("location: reports.php");
            exit();

        } catch (mysqli_sql_exception $exception) {
            $mysqli->rollback();
            die("Error: Could not process the sale. " . $exception->getMessage());
        }
    }
}

// Close the database connection
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Sale</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="wrapper">
        <h2>Record a New Sale</h2>
        <p>Select a product and enter the quantity sold.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Product</label>
                <select name="product_id" class="form-control <?php echo (!empty($product_id_err)) ? 'is-invalid' : ''; ?>">
                    <option value="">Select a product</option>
                    <?php foreach($products as $product): ?>
                        <option value="<?php echo $product['id']; ?>" <?php echo ($product_id == $product['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($product['name']); ?> (In Stock: <?php echo $product['quantity']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="invalid-feedback"><?php echo $product_id_err; ?></span>
            </div>
            <div class="form-group">
                <label>Quantity</label>
                <input type="text" name="quantity" class="form-control <?php echo (!empty($quantity_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($quantity); ?>">
                <span class="invalid-feedback"><?php echo $quantity_err; ?></span>
            </div>
            <input type="submit" class="btn btn-primary" value="Record Sale">
            <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
        </form>
    </div>
</body>
</html>
