<?php include 'db.php'; session_start();
if(isset($_POST['login'])){
  $email = $_POST['email'];
  $pass = $_POST['password'];
  $result = $conn->query("SELECT * FROM users WHERE email='$email'");
  if($row = $result->fetch_assoc()){
    if(password_verify($pass, $row['password'])){
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['user_name'] = $row['full_name'];
      header("Location: index.php"); exit();
    } else { $err = "Wrong password!"; }
  } else { $err = "No account with that email!"; }
}
?>
<!DOCTYPE html><html><head><title>Login</title>
<style>*{font-family:'Segoe UI';box-sizing:border-box} body{background:#f2f4f7;margin:0} .box{background:white;max-width:400px;margin:50px auto;padding:30px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.1)} input{width:100%;padding:12px;margin:8px 0 15px;border:1px solid #ddd;border-radius:8px} button{width:100%;background:#0f172a;color:white;border:none;padding:13px;border-radius:8px;font-weight:700;cursor:pointer} a{color:#2563eb}</style>
</head><body>
<div class="box"><h2>Login</h2>
<?php if(isset($err)) echo "<p style='color:red'>$err</p>"; ?>
<form method="POST">
Email <input type="email" name="email" required>
Password <input type="password" name="password" required>
<button name="login">Login</button>
</form>
<p>No account? <a href="register.php">Create one</a></p>
</div></body></html>