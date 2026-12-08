<?php include 'db.php'; include 'auth.php';
if(isset($_POST['save'])){
  $name = $_POST['company_name'];
  $industry = $_POST['industry'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $location = $_POST['location'];
  $county = $_POST['county'];
  $sql = "INSERT INTO companies (company_name, industry, email, phone, location, county) VALUES ('$name','$industry','$email','$phone','$location','$county')";
  if($conn->query($sql)){ $msg = "✅ Company added successfully!"; }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Company</title>
<style>
* { font-family:'Segoe UI', Arial; box-sizing:border-box; }
body { background:#f2f4f7; margin:0; }
header { background:#0f172a; color:white; padding:20px; }
header a { color:white; text-decoration:none; }
.form-box { background:white; width:90%; max-width:500px; margin:30px auto; padding:30px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
.form-box h2 { margin-top:0; }
input { width:100%; padding:12px; margin:8px 0 15px; border:1px solid #ddd; border-radius:8px; }
button { width:100%; background:#2563eb; color:white; border:none; padding:13px; border-radius:8px; font-size:16px; cursor:pointer; font-weight:700; }
.msg { background:#dcfce7; padding:10px; border-radius:8px; margin-bottom:15px; }
</style>
</head>
<body>
<header><a href="index.php">← Back to Companies</a></header>
<div class="form-box">
  <h2>Add New Company</h2>
  <?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>
  <form method="POST">
    Company Name <input type="text" name="company_name" required placeholder="e.g. Kutus Traders Ltd">
    Industry <input type="text" name="industry" placeholder="e.g. Retail">
    Email <input type="email" name="email">
    Phone <input type="text" name="phone">
    Location <input type="text" name="location" placeholder="e.g. Kutus Town">
    County <input type="text" name="county" placeholder="e.g. Kirinyaga">
    <button name="save">Save Company</button>
  </form>
</div>
</body>
</html>