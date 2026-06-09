<?php
session_start();
require_once('../Connections/shop.php'); // এখান থেকে $shop কানেকশনটি পাচ্ছি

// Fetch offers
$queryOffers = "SELECT * FROM Offer_Master";
$resultOffers = mysqli_query($shop, $queryOffers);

// Fetch categories using the SAME connection ($shop)
$queryCategories = "SELECT * FROM Category_Master";
$resultCategories = mysqli_query($shop, $queryCategories);
?>

<?php include('Header.php'); ?>

<div id="wrapper">
  <div id="content" class="container">

    <h1 style="margin-bottom: 20px;">Welcome, <?php echo htmlspecialchars($_SESSION['Name'] ?? 'Guest'); ?></h1>

    <h2 style="text-align: center;">Available Offers</h2>

    <section class="features">
      <?php
      if ($resultOffers && mysqli_num_rows($resultOffers) > 0) {
        while ($row = mysqli_fetch_assoc($resultOffers)) {
      ?>
          <div class="feature-card">
            <h3><?= htmlspecialchars($row['Offer']) ?></h3>
            <p><?= htmlspecialchars($row['Detail']) ?></p>
            <small>Valid Until: <?= htmlspecialchars($row['Valid']) ?></small>
          </div>
      <?php
        }
      } else {
        echo "<p style='text-align:center; width:100%;'>No offers available at the moment.</p>";
      }
      ?>
    </section>

    <h2 style="margin: 40px 0 20px; text-align: center;">Trending Categories</h2>

    <section class="features">
      <?php
      if ($resultCategories && mysqli_num_rows($resultCategories) > 0) {
        while ($row = mysqli_fetch_assoc($resultCategories)) {
          $Id = $row['CategoryId'];
          $CategoryName = $row['CategoryName'];
          $Description = $row['Description'];
          $Image = $row['Image'];
      ?>
          <div class="feature-card">
            <img src="../Products/<?php echo htmlspecialchars($Image); ?>" alt="<?php echo htmlspecialchars($CategoryName); ?>">
            <h3><?php echo htmlspecialchars($CategoryName); ?></h3>
            <p><?php echo htmlspecialchars($Description); ?></p>
            <a href="Products.php?CategoryId=<?php echo $Id; ?>" class="btn">View Products</a>
          </div>
      <?php 
        }
      } else {
        echo "<p style='text-align:center; width:100%;'>No categories available.</p>";
      }
      ?>
    </section>

  </div>
  <?php include('Right.php'); ?>
</div>

<?php include('Footer.php'); ?>

<?php
// সব রেজাল্ট সেট মেমোরি থেকে ফ্রি করা হচ্ছে
if ($resultOffers) {
  mysqli_free_result($resultOffers);
}
if ($resultCategories) {
  mysqli_free_result($resultCategories);
}
?>