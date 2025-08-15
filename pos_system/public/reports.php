<?php
// Include session check and database connection
require_once "../includes/session.php";
require_once "../includes/db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Reports</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .wrapper{
            width: 800px;
            margin: 0 auto;
        }
        .pull-right { float: right; }
        .pull-left { float: left; }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        .mt-5 { margin-top: 3rem; }
        .mb-3 { margin-bottom: 1rem; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table-bordered th, .table-bordered td { border: 1px solid #dee2e6; padding: .75rem; }
        .table-striped tbody tr:nth-of-type(odd) { background-color: rgba(0,0,0,.05); }
    </style>
</head>
<body>
    <div class="wrapper">
        <a href="index.php" class="btn">Dashboard</a>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="mt-5 mb-3 clearfix">
                        <h2 class="pull-left">Sales Report</h2>
                        <a href="new_sale.php" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> Record New Sale</a>
                    </div>
                    <?php
                    // Attempt select query execution
                    $sql = "SELECT s.id, p.name as product_name, s.quantity, s.total_price, s.sale_date
                            FROM sales s
                            JOIN products p ON s.product_id = p.id
                            ORDER BY s.sale_date DESC";

                    if($result = $mysqli->query($sql)){
                        if($result->num_rows > 0){
                            echo '<table class="table table-bordered table-striped">';
                                echo "<thead>";
                                    echo "<tr>";
                                        echo "<th>Sale ID</th>";
                                        echo "<th>Product</th>";
                                        echo "<th>Quantity</th>";
                                        echo "<th>Total Price</th>";
                                        echo "<th>Date</th>";
                                    echo "</tr>";
                                echo "</thead>";
                                echo "<tbody>";
                                $total_revenue = 0;
                                while($row = $result->fetch_assoc()){
                                    echo "<tr>";
                                        echo "<td>" . $row['id'] . "</td>";
                                        echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                                        echo "<td>" . $row['quantity'] . "</td>";
                                        echo "<td>$" . number_format($row['total_price'], 2) . "</td>";
                                        echo "<td>" . $row['sale_date'] . "</td>";
                                    echo "</tr>";
                                    $total_revenue += $row['total_price'];
                                }
                                echo "</tbody>";
                            echo "</table>";
                            echo "<h3>Total Revenue: $" . number_format($total_revenue, 2) . "</h3>";
                            // Free result set
                            $result->free();
                        } else{
                            echo '<div class="alert alert-info" style="margin-top:20px;"><em>No sales records found.</em></div>';
                        }
                    } else{
                        echo "Oops! Something went wrong. Please try again later.";
                    }

                    // Close connection
                    $mysqli->close();
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
