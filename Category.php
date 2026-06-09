<?php
include('Header.php'); 

// ডাটাবেজ কানেকশন তৈরি
$con = mysqli_connect("localhost", "root", "", "shopping");

// ক্যাটাগরি ডাটা তুলে আনার কুয়েরি
$sql = "SELECT * FROM Category_Master";
$result = mysqli_query($con, $sql);
?>

<div id="wrapper">
  <div id="content" class="container">
    <h2 style="margin-bottom: 20px;">Product Categories</h2>
    <section class="features">
      <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <div class="feature-card">
            <img src="Products/<?= htmlspecialchars($row['Image']) ?>" alt="<?= htmlspecialchars($row['CategoryName']) ?>">
            <h3><?= htmlspecialchars($row['CategoryName']) ?></h3>
            <p><?= htmlspecialchars($row['Description']) ?></p>
            <a href="Products.php?CategoryId=<?= $row['CategoryId'] ?>" class="btn" style="margin-top: 10px; display: inline-block;">View Products</a>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="text-align: center; width: 100%;">No categories found.</p>
      <?php endif; ?>
    </section>
  </div>

  <?php include('Right.php'); ?>
</div>

<?php
// মেমোরি ফ্রি করা এবং কানেকশন ক্লোজ করা
if ($result) {
  mysqli_free_result($result);
}
mysqli_close($con);
include('Footer.php');
?>