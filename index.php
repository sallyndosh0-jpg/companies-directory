<?php include 'db.php'; include 'auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Companies Directory</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Arial, sans-serif; }
body { background:#f2f4f7; color:#222; }
header { background:#0f172a; color:white; padding:20px 0; }
.container { width:90%; max-width:1000px; margin:auto; }
header .container { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; }
header h1 { font-size:24px; }
.btn { background:#2563eb; color:white; padding:10px 18px; text-decoration:none; border-radius:8px; font-weight:600; }
.logout { background:#dc2626; color:white; padding:10px 15px; text-decoration:none; border-radius:8px; }
.search-box { background:white; padding:20px; margin:20px 0; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.08); display:flex; gap:10px; }
.search-box input { flex:1; padding:12px; border:1px solid #ddd; border-radius:8px; font-size:15px; }
.search-box button { background:#0f172a; color:white; border:none; padding:12px 20px; border-radius:8px; cursor:pointer; }
.grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:20px; }
.card { background:white; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.08); }
.card h3 { color:#0f172a; margin-bottom:8px; font-size:19px; }
.card h3 a { color:#0f172a; text-decoration:none; }
.card h3 a:hover { color:#2563eb; text-decoration:underline; }
.badge { display:inline-block; background:#dbeafe; color:#1e40af; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:700; margin-bottom:10px; }
.card p { color:#555; font-size:14px; line-height:1.6; }
.card .phone { margin-top:10px; font-weight:600; color:#0f172a; }
.view-link { display:inline-block; margin-top:12px; color:#2563eb; font-weight:600; text-decoration:none; }
</style>
</head>
<body>
<header>
  <div class="container">
    <h1>🏢 Companies Directory</h1>
    <div>
      <span>Welcome, <?php echo $_SESSION['user_name']; ?> </span>
      <a class="btn" href="add.php">+ Add Company</a>
      <a class="logout" href="logout.php">Logout</a>
    </div>
  </div>
</header>
<div class="container">
  <form class="search-box" method="GET">
    <input type="text" name="search" placeholder="Search by name or industry... e.g. Banking" value="<?php echo $_GET['search'] ?? ''; ?>">
    <button>Search</button>
  </form>
  <div class="grid">
  <?php
  $search = $_GET['search'] ?? '';
  $sql = "SELECT * FROM companies WHERE company_name LIKE '%$search%' OR industry LIKE '%$search%' ORDER BY id DESC";
  $result = $conn->query($sql);
  if($result->num_rows == 0){ echo "<p>No companies found.</p>"; }
  while($row = $result->fetch_assoc()){
  ?>
    <div class="card">
      <span class="badge"><?php echo $row['industry']; ?></span>
      <h3><a href="view.php?id=<?php echo $row['id']; ?>"><?php echo $row['company_name']; ?></a></h3>
      <p>📍 <?php echo $row['location']; ?>, <?php echo $row['county']; ?></p>
      <p>✉️ <?php echo $row['email']; ?></p>
      <p class="phone">📞 <?php echo $row['phone']; ?></p>
      <a class="view-link" href="view.php?id=<?php echo $row['id']; ?>">View Details →</a>
    </div>
  <?php } ?>
  </div>
</div>
</body>
</html>