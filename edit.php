<?php include 'db.php'; include 'auth.php';
$id = $_GET['id'];
if(isset($_POST['update'])){
  $sql = "UPDATE companies SET company_name='".$_POST['company_name']."', industry='".$_POST['industry']."', email='".$_POST['email']."', phone='".$_POST['phone']."', location='".$_POST['location']."', county='".$_POST['county']."' WHERE id=$id";
  $conn->query($sql);
  header("Location: view.php?id=$id"); exit();
}
$row = $conn->query("SELECT * FROM companies WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html><html><body style="font-family:'Segoe UI';background:#f2f4f7">
<div style="background:white;max-width:500px;margin:30px auto;padding:30px;border-radius:12px">
<h2>Edit Company</h2>
<form method="POST">
Name <input style="width:100%;padding:12px;margin:8px 0" type="text" name="company_name" value="<?php echo $row['company_name']; ?>"><br>
Industry <input style="width:100%;padding:12px;margin:8px 0" type="text" name="industry" value="<?php echo $row['industry']; ?>"><br>
Email <input style="width:100%;padding:12px;margin:8px 0" type="email" name="email" value="<?php echo $row['email']; ?>"><br>
Phone <input style="width:100%;padding:12px;margin:8px 0" type="text" name="phone" value="<?php echo $row['phone']; ?>"><br>
Location <input style="width:100%;padding:12px;margin:8px 0" type="text" name="location" value="<?php echo $row['location']; ?>"><br>
County <input style="width:100%;padding:12px;margin:8px 0" type="text" name="county" value="<?php echo $row['county']; ?>"><br>
<button style="width:100%;padding:13px;background:#2563eb;color:white;border:none;border-radius:8px" name="update">Update</button>
</form>
<a href="view.php?id=<?php echo $id; ?>">Back</a>
</div></body></html>