<?php
  include 'db_connect.php';

  if(isset($_GET['delete_umkm_id'])){
      $delete_id = intval($_GET['delete_umkm_id']);
      $sql = "DELETE FROM umkm WHERE umkm_id=$delete_id";
      if(mysqli_query($conn, $sql)){
          echo "Data UMKM berhasil dihapus!";
          header("Location: admin_umkm.php");
          exit;
      } else {
          echo "Error menghapus UMKM: " . mysqli_error($conn);
      }
  }

  if(isset($_POST['update'])){
      $id = isset($_POST['umkm_id']) ? intval($_POST['umkm_id']) : 0;
      $business_name = mysqli_real_escape_string($conn, $_POST['business_name']);
      $description = mysqli_real_escape_string($conn, $_POST['description']);
      $supporting_file = mysqli_real_escape_string($conn, $_POST['supporting_file']);
      $category = mysqli_real_escape_string($conn, $_POST['category']);
      $address = mysqli_real_escape_string($conn, $_POST['address']);
      $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
      $rating = mysqli_real_escape_string($conn, $_POST['rating']);

      if($id > 0){
          $sql = "UPDATE umkm SET business_name='$business_name', description='$description', supporting_file='$supporting_file', category='$category', address='$address', phone_number='$phone_number', rating='$rating' WHERE umkm_id=$id";
          if(mysqli_query($conn, $sql)){
              echo "Data UMKM berhasil diupdate!";
          } else {
              echo "Error updating UMKM: " . mysqli_error($conn);
          }
      } else {
          echo "UMKM belum dipilih untuk diupdate!";
      }
  }

  $umkm = null;
  if(isset($_GET['umkm_id'])){
      $id = intval($_GET['umkm_id']);
      $sql = "SELECT * FROM umkm WHERE umkm_id=$id";
      $result = mysqli_query($conn, $sql);
      $umkm = mysqli_fetch_assoc($result);
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h1>PANEL ADMIN CEK UMKM</h1>
  <h2>Data UMKM</h2>
  <?php
    $sql = "SELECT * FROM umkm";
    $result = mysqli_query($conn, $sql);
    echo "<table border='1'> 
    <tr> 
    <th>Nama UMKM</th> 
    <th>Deskripsi UMKM</th> 
    <th>File Pendukung (BUKTI)</th> 
    <th>Category UMKM</th> 
    <th>Alamat UMKM</th>
    <th>Nomor Telepon (Optional)</th>
    <th>Rating</th>
    <th>Actions</th>
    </tr>";
    while($data = mysqli_fetch_assoc($result)){
        echo "<tr>
            <td>".$data['business_name']."</td>
            <td>".$data['description']."</td>
            <td>".$data['supporting_file']."</td>
            <td>".$data['category']."</td>
            <td>".$data['address']."</td>
            <td>".$data['phone_number']."</td>
            <td>".$data['rating']."</td>
            <td>
              <a href='admin_umkm.php?umkm_id=".$data['umkm_id']."'>Edit</a> |
              <a href='admin_umkm.php?delete_umkm_id=".$data['umkm_id']."' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Delete</a>
            </td>
        </tr>";
    }
    echo "</table>";

  ?>
  <h2>Update Data UMKM</h2>
  <form method="POST" action="">
    <input type="hidden" name="umkm_id" value="<?php echo $umkm ? $umkm['umkm_id'] : ''; ?>">

    <label>Business Name:</label><br>
    <input type="text" name="business_name" value="<?php echo $umkm ? htmlspecialchars($umkm['business_name']) : ''; ?>" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description" required><?php echo $umkm ? htmlspecialchars($umkm['description']) : ''; ?></textarea>
    <br><br>

    <label>Supporting File:</label><br>
    <input type="text" name="supporting_file" value="<?php echo $umkm ? htmlspecialchars($umkm['supporting_file']) : ''; ?>" required>
    <br><br>

    <label>Category:</label><br>
    <input type="text" name="category" value="<?php echo $umkm ? htmlspecialchars($umkm['category']) : ''; ?>" required>
    <br><br>

    <label>Address:</label><br>
    <textarea name="address" required><?php echo $umkm ? htmlspecialchars($umkm['address']) : ''; ?></textarea>
    <br><br>

    <label>Phone Number:</label><br>
    <input type="text" name="phone_number" value="<?php echo $umkm ? htmlspecialchars($umkm['phone_number']) : ''; ?>">
    <br><br>

    <label>Rating:</label><br>
    <input type="number" name="rating" min="0" max="5" step="0.1" value="<?php echo $umkm ? htmlspecialchars($umkm['rating']) : ''; ?>" required>
    <br><br>
    <button type="submit" name="update">Update</button>
  </form>
  <br>
  <br>
  <div style="margin-bottom: 20px;">
    <button onclick="window.location.href='admin_umkm_project.php'" style="background-color: #0d47a1; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 10px;">UMKM Management</button>
  </div>

</body>
</html>