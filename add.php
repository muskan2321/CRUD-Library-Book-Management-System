<?php include("header.php"); ?>

<div class="card shadow">
  <div class="card-header bg-primary text-white">
    <h4> Add New Book</h4>
  </div>

  <div class="card-body">
    <form action="insert.php" method="POST">

      <div class="mb-3">
        <label>Book Title</label>
        <input type="text" name="title" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Author Name</label>
        <input type="text" name="author" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Publication</label>
        <input type="text" name="publication" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" required>
      </div>

      <button type="submit" name="save" class="btn btn-success"> Save Book</button>
      <a href="index.php" class="btn btn-secondary"> Back</a>

    </form>
  </div>
</div>

<?php include("footer.php"); ?>
