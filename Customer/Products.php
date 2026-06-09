<?php
session_start();
require_once('../Connections/shop.php');

// Get category ID from URL, default to -1 if not set
$categoryId = isset($_GET['CategoryId']) ? intval($_GET['CategoryId']) : -1;

$resultItems = null;
$resultAllItems = null;

// Fetch items based on selected category
if ($categoryId != -1) {
    $queryItems = "SELECT ItemId, ItemName, Description, Size, Image, Price, Discount, Total FROM item_master WHERE CategoryId = $categoryId";
    $resultItems = mysqli_query($shop, $queryItems);
} else {
    // If no category is selected, fetch all items
    $queryAllItems = "SELECT ItemId, ItemName, Description, Size, Image, Price, Discount, Total FROM item_master";
    $resultAllItems = mysqli_query($shop, $queryAllItems);
}
?>

<?php include('Header.php'); ?>

<div id="wrapper">
    <div id="content" class="container">

        <h2 style="margin-bottom: 20px;">Welcome <?php echo htmlspecialchars($_SESSION['Name'] ?? 'Guest'); ?></h2>

        <div>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead style="background-color: #9cd99c;">
                    <tr>
                        <th style="padding: 10px;">Item Name</th>
                        <th style="padding: 10px;">Description</th>
                        <th style="padding: 10px;">Size</th>
                        <th style="padding: 10px;">Image</th>
                        <th style="padding: 10px;">Price</th>
                        <th style="padding: 10px;">Discount %</th>
                        <th style="padding: 10px;">Total</th>
                        <th style="padding: 10px;">Cart</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($categoryId != -1 && $resultItems && mysqli_num_rows($resultItems) > 0) {
                        while ($item = mysqli_fetch_assoc($resultItems)) {
                    ?>
                            <tr style="border-top: 1px solid #ccc;">
                                <td style="padding: 10px;"><?php echo htmlspecialchars($item['ItemName']); ?></td>
                                <td style="padding: 10px;"><?php echo htmlspecialchars($item['Description']); ?></td>
                                <td style="padding: 10px;"><?php echo htmlspecialchars($item['Size']); ?></td>
                                <td style="padding: 10px;">
                                    <img src="../Products/<?php echo htmlspecialchars($item['Image']); ?>" height="125px" width="125px" alt="Product Image" />
                                </td>
                                <td style="padding: 10px;"><?php echo number_format($item['Price'], 2); ?></td>
                                <td style="padding: 10px;"><?php echo number_format($item['Discount']); ?></td>
                                <td style="padding: 10px;"><?php echo number_format($item['Total'], 2); ?></td>
                                <td style="padding: 10px;">
                                    <a href="InsertCart.php?ItemId=<?php echo $item['ItemId']; ?>"><img src="img/shopping-cart.png" class="icon-small" alt="Add to Cart" /></a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else if ($resultAllItems && mysqli_num_rows($resultAllItems) > 0) {
                        while ($item = mysqli_fetch_assoc($resultAllItems)) {
                    ?>
                            <tr style="border-top: 1px solid #ccc;">
                                <td style="padding: 10px;"><?php echo htmlspecialchars($item['ItemName']); ?></td>
                                <td style="padding: 10px;"><?php echo htmlspecialchars($item['Description']); ?></td>
                                <td style="padding: 10px;"><?php echo htmlspecialchars($item['Size']); ?></td>
                                <td style="padding: 10px;">
                                    <img src="../Products/<?php echo htmlspecialchars($item['Image']); ?>" height="125px" width="125px" alt="Product Image" />
                                </td>
                                <td style="padding: 10px;"><?php echo number_format($item['Price'], 2); ?></td>
                                <td style="padding: 10px;"><?php echo number_format($item['Discount']); ?></td>
                                <td style="padding: 10px;"><?php echo number_format($item['Total'], 2); ?></td>
                                <td style="padding: 10px;">
                                    <a href="InsertCart.php?ItemId=<?php echo $item['ItemId']; ?>"><img src="img/shopping-cart.png" class="icon-small" alt="Add to Cart" /></a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align:center; padding:20px;'>No Products Found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div> 
    <?php include('Right.php'); ?>
</div> 

<?php include('Footer.php'); ?>

<?php
if ($resultItems) {
    mysqli_free_result($resultItems);
}
if ($resultAllItems) {
    mysqli_free_result($resultAllItems);
}
?>