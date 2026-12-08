<?php include 'db.php'; session_start();
if(isset($_POST['register'])){
  $name = $_POST['full_name'];
  $email = $_POST['email'];
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $sql = "INSERT INTO users (full_name, email, password) VALUES ('$name','$email','$pass')";
  if($conn->query($sql)){
    echo "<script>alert('Account created! Now login'); window.location='login.php';</script>";
  } else {
    $err = "Email already used!";
  }
}
?>
<!DOCTYPE html>
<html><head><title>Register</title>
<style>*{font-family:'Segoe UI';box-sizing:border-box} body{background:#f2f4f7;margin:0} .box{background:white;max-width:400px;margin:50px auto;padding:30px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.1)} input{width:100%;padding:12px;margin:8px 0 15px;border:1px solid #ddd;border-radius:8px} button{width:100%;background:#2563eb;color:white;border:none;padding:13px;border-radius:8px;font-weight:700;cursor:pointer} a{color:#2563eb}</style>
</head><body>
<div class="box"><h2>Create Account</h2>
<?php if(isset($err)) echo "<p style='color:red'>$err</p>"; ?>
<form method="POST">
Full Name <input type="text" name="full_name" required>
Email <input type="email" name="email" required>
Password <input type="password" name="password" required minlength="6" placeholder="Min 6 characters">
<button name="register">Create Account</button>
</form>
<p>Already have account? <a href="login.php">Login</a></p>
</div></body></html>