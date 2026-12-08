<?php include 'db.php'; include 'auth.php';
$id = $_GET['id'];
$company = $conn->query("SELECT * FROM companies WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html><html><head><title><?php echo $company['company_name']; ?></title>
<style>*{font-family:'Segoe UI';box-sizing:border-box} body{background:#f2f4f7;margin:0} header{background:#0f172a;color:white;padding:20px} header a{color:white;text-decoration:none} .box{background:white;max-width:700px;margin:20px auto;padding:25px;border-radius:12px} .btn{padding:8px 15px;border-radius:8px;text-decoration:none;color:white} .edit{background:#2563eb} .del{background:#dc2626} h3{border-bottom:2px solid #eee;padding-bottom:5px}</style>
</head><body>
<header><a href="index.php">← Back</a></header>
<div class="box">
<h1><?php echo $company['company_name']; ?></h1>
<p><b>Industry:</b> <?php echo $company['industry']; ?></p>
<p><b>Location:</b> <?php echo $company['location']; ?>, <?php echo $company['county']; ?></p>
<p><b>Email:</b> <?php echo $company['email']; ?> | <b>Phone:</b> <?php echo $company['phone']; ?></p>
<p><?php echo $company['description']; ?></p>
<a class="btn edit" href="edit.php?id=<?php echo $id; ?>">Edit</a>
<a class="btn del" href="delete.php?id=<?php echo $id; ?>" onclick="return confirm('Delete this company?')">Delete</a>
<h3>Contacts</h3>
<?php $c = $conn->query("SELECT * FROM contacts WHERE company_id=$id");
while($r=$c->fetch_assoc()){ echo "<p>👤 <b>".$r['full_name']."</b> - ".$r['position']." | ".$r['email']." | ".$r['phone']."</p>"; } ?>
<h3>Branches</h3>
<?php $b = $conn->query("SELECT * FROM branches WHERE company_id=$id");
while($r=$b->fetch_assoc()){ echo "<p>📍 ".$r['town']." - ".$r['address']." | ".$r['phone']."</p>"; } ?>
</div></body></html>