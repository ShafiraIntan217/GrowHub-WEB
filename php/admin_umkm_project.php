<?php
  include 'db_connect.php';

  // Delete Project
  if(isset($_GET['delete_project_id'])){
      $delete_id = intval($_GET['delete_project_id']);
      $sql = "DELETE FROM project WHERE project_id=$delete_id";
      if(mysqli_query($conn, $sql)){
          echo "<script>alert('Project berhasil dihapus!'); window.location.href='admin_umkm_project.php';</script>";
          exit;
      } else {
          echo "Error menghapus project: " . mysqli_error($conn);
      }
  }

  // Update Project
  if(isset($_POST['update'])){
      $id = isset($_POST['project_id']) ? intval($_POST['project_id']) : 0;
      
      $project_title  = mysqli_real_escape_string($conn, $_POST['project_title']);
      $category       = mysqli_real_escape_string($conn, $_POST['category']);
      $description    = mysqli_real_escape_string($conn, $_POST['description']);
      $project_budget = mysqli_real_escape_string($conn, $_POST['project_budget']);
      $deadline       = mysqli_real_escape_string($conn, $_POST['deadline']);
      $address        = mysqli_real_escape_string($conn, $_POST['address']); 
      $requirements   = mysqli_real_escape_string($conn, $_POST['requirements']);
      $reference_file = mysqli_real_escape_string($conn, $_POST['reference_file']);
      $status         = mysqli_real_escape_string($conn, $_POST['status']);

      if($id > 0){
          $sql = "UPDATE project SET 
                  project_title   = '$project_title', 
                  category        = '$category', 
                  description     = '$description', 
                  project_budget  = '$project_budget', 
                  deadline        = '$deadline', 
                  project_address = '$address', 
                  requirements    = '$requirements', 
                  reference_file  = '$reference_file', 
                  status          = '$status' 
                  WHERE project_id = $id";
          
          if(mysqli_query($conn, $sql)){
              echo "<script>alert('Data project berhasil diupdate!'); window.location.href='admin_umkm_project.php';</script>";
              exit;
          } else {
              echo "Error updating project: " . mysqli_error($conn);
          }
      }
  }

  // Ambil data untuk edit
  $project = null;
  if(isset($_GET['project_id'])){
      $id = intval($_GET['project_id']);
      $sql = "SELECT * FROM project WHERE project_id=$id";
      $result = mysqli_query($conn, $sql);
      $project = mysqli_fetch_assoc($result);
  }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin - Kelola Proyek</title>
</head>
<body>
  <h1>DAFTAR PROJECT</h1>
  <table border="1">
    <tr>
      <th>JUDUL</th><th>KATEGORI</th><th>DESCRIPTION</th><th>BUDGET</th><th>DEADLINE</th><th>ALAMAT</th><th>STATUS</th><th>Actions</th>
    </tr>
    <?php
      $sql = "SELECT * FROM project";
      $result = mysqli_query($conn, $sql);
      while($data = mysqli_fetch_assoc($result)){
          echo "<tr>
                  <td>{$data['project_title']}</td>
                  <td>{$data['category']}</td>
                  <td>{$data['description']}</td>
                  <td>{$data['project_budget']}</td>
                  <td>{$data['deadline']}</td>
                  <td>{$data['project_address']}</td>
                  <td>{$data['status']}</td>
                  <td>
                    <a href='admin_umkm_project.php?project_id={$data['project_id']}'>Edit</a> |
                    <a href='admin_umkm_project.php?delete_project_id={$data['project_id']}' onclick=\"return confirm('Yakin hapus?');\">Delete</a>
                  </td>
                </tr>";
      }
    ?>
  </table>

  <br>
  <h2>UPDATE PROJECT</h2>
  <form method="POST" action="">
    <input type="hidden" name="project_id" value="<?php echo $project['project_id'] ?? ''; ?>">

    <label>Project Title:</label><br>
    <input type="text" name="project_title" value="<?php echo $project['project_title'] ?? ''; ?>" required><br><br>

    <label>Category:</label><br>
    <input type="text" name="category" value="<?php echo $project['category'] ?? ''; ?>" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required><?php echo $project['description'] ?? ''; ?></textarea><br><br>

    <label>Project Budget:</label><br>
    <input type="number" name="project_budget" value="<?php echo $project['project_budget'] ?? ''; ?>" required><br><br>

    <label>Deadline:</label><br>
    <input type="date" name="deadline" value="<?php echo $project['deadline'] ?? ''; ?>" required><br><br>

    <label>Address:</label><br>
    <textarea name="address" required><?php echo $project['project_address'] ?? ''; ?></textarea><br><br>

    <label>Requirements:</label><br>
    <textarea name="requirements" required><?php echo $project['requirements'] ?? ''; ?></textarea><br><br>

    <label>Reference File:</label><br>
    <input type="text" name="reference_file" value="<?php echo $project['reference_file'] ?? ''; ?>"><br><br>

      <label>Status:</label><br>
      <select name="status">
        <option value ="open"<?php echo ($id && $id['status']=='open') ? 'selected':'';?>open</option>
         <option value ="pending"<?php echo ($id && $id['status']=='pending') ? 'selected':'';?>pending</option>
          <option value ="completed"<?php echo ($id && $id['status']=='completed') ? 'selected':'';?>completed</option>
</select>

    <button type="submit" name="update">Update</button>
  </form>
</body>
</html>