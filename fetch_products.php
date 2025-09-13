<?php
include_once "class/Product.php";
include_once "db/ProductDB.php";

$minPrice = isset($_GET['min']) ? (int)$_GET['min'] : 0;
$maxPrice = isset($_GET['max']) ? (int)$_GET['max'] : 10000;

$query = $conn->prepare("SELECT * FROM products WHERE price BETWEEN ? AND ?");
$query->bind_param("ii", $minPrice, $maxPrice);
$query->execute();
$result = $query->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='product'>";
        echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
        echo "<p>Price: " . htmlspecialchars($row['price']) . " Kč</p>";
        echo "</div>";
    }
} else {
    echo "<p>No products found in this range.</p>";
}
?>