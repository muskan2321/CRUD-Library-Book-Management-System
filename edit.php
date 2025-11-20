<?php include("db.php"); ?>
<?php include("header.php"); ?>

<?php
$id = $_GET['id'];
$query = "SELECT * FROM books WHERE id='$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<div class="card shadow">
  <div class="card-header bg-warning">
    <h4> Edit Book</h4>
  </div>

  <div class="card-body">
    <form action="update.php?id=<?= $row['id']; ?>" method="POST">

      <div class="mb-3">
        <label>Book Title</label>
        <input type="text" name="title" value="<?= $row['title']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Author Name</label>
        <input type="text" name="author" value="<?= $row['author']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Publication</label>
        <input type="text" name="publication" value="<?= $row['publication']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?= $row['price']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" value="<?= $row['quantity']; ?>" class="form-control" required>
      </div>

      <button type="submit" name="update" class="btn btn-success"> Update Book</button>
      <a href="index.php" class="btn btn-secondary"> Back</a>

    </form>
  </div>
</div>

<?php include("footer.php"); ?>
