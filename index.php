<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "notes";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* ================= DELETE NOTE ================= */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $sql = "DELETE FROM notes WHERE `s.no.` = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

/* ================= EDIT NOTE (LOAD DATA) ================= */
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];

    $result = mysqli_query($conn, "SELECT * FROM notes WHERE `s.no.` = $id");
    $row = mysqli_fetch_assoc($result);

    $edit_id = $row['s.no.'];
    $edit_title = $row['title'];
    $edit_description = $row['description'];
}

/* ================= UPDATE NOTE ================= */
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $sql = "UPDATE notes SET title='$title', description='$description' WHERE `s.no.` = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

/* ================= INSERT NOTE ================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $sql = "INSERT INTO notes (title, description) VALUES ('$title', '$description')";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "Error: " . mysqli_error($conn);
    } else {
        header("Location: index.php");
        exit();
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<title>PHP CRUD</title>
</head>
<body>

<div class="container my-3">
    <h2><?php echo $edit ? "Edit Note" : "Add a Note"; ?></h2>

    <!-- FORM -->
    <form method="POST">
        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
        <?php endif; ?>

        <div class="mb-3 my-3">
            <label class="form-label">Note Title</label>
            <input type="text" class="form-control" name="title"
                   value="<?php echo $edit ? $edit_title : ''; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Note description</label>
            <textarea class="form-control" name="description" required><?php echo $edit ? $edit_description : ''; ?></textarea>
        </div>

        <?php if ($edit): ?>
            <button type="submit" name="update" class="btn btn-warning">Update</button>
        <?php else: ?>
            <button type="submit" name="add" class="btn btn-primary">Add Note</button>
        <?php endif; ?>
    </form>
</div>

<div class="container my-4">
  <h2>Your Notes</h2>

  <table class="table table-dark table-striped table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Timestamp</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

<?php
$sql = "SELECT * FROM notes";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
  while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
            <td>".$row['s.no.']."</td>
            <td>".$row['title']."</td>
            <td>".$row['description']."</td>
            <td>".$row['tstamp']."</td>
            <td>
              <a href='?edit=".$row['s.no.']."' class='btn btn-sm btn-warning'>Edit</a>
              <a href='?delete=".$row['s.no.']."' 
                 class='btn btn-sm btn-danger'
                 onclick='return confirm(\"Are you sure?\")'>
                 Delete
              </a>
            </td>
          </tr>";
  }
} else {
  echo "<tr><td colspan='5' class='text-center'>No Notes Found</td></tr>";
}
?>

    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>