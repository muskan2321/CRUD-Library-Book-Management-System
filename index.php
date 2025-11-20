<?php include("db.php"); ?>
<?php include("header.php"); ?>

<div class="d-flex justify-content-between mb-3">
    <h3> All Books</h3>
    <a href="add.php" class="btn btn-primary"> Add New Book</a>
</div>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Title</th>
      <th>Author</th>
      <th>Publication</th>
      <th>Price</th>
      <th>Quantity</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
  <?php
    $query = "SELECT * FROM books";
    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)){
  ?>
    <tr>
      <td><?= $row['id']; ?></td>
      <td><?= $row['title']; ?></td>
      <td><?= $row['author']; ?></td>
      <td><?= $row['publication']; ?></td>
      <td><?= $row['price']; ?></td>
      <td><?= $row['quantity']; ?></td>
      <td>
        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning"> Edit</a>
        <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger"> Delete</a>
      </td>
    </tr>
  <?php } ?>
  </tbody>
</table>

<?php include("footer.php"); ?>
