<?php
require_once 'includes.php';require_login();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$required=['name','category','breed','age','gender','price','location','description'];foreach($required as $f){if(trim((string)($_POST[$f]??''))==='')$error='Please complete all required fields.';}
if(!$error && (!is_numeric($_POST['price']) || $_POST['price']<0))$error='Enter a valid price.';
if(!$error){$s=$pdo->prepare("INSERT INTO pets(user_id,name,category,breed,age,gender,price,location,vaccination,description,status) VALUES(?,?,?,?,?,?,?,?,?,?,'pending')");
$s->execute([user()['id'],trim($_POST['name']),$_POST['category'],trim($_POST['breed']),trim($_POST['age']),$_POST['gender'],$_POST['price'],trim($_POST['location']),$_POST['vaccination'],trim($_POST['description'])]);$id=(int)$pdo->lastInsertId();
foreach(upload_images($_FILES['images']??[]) as $path){$q=$pdo->prepare("INSERT INTO pet_images(pet_id,image_path) VALUES(?,?)");$q->execute([$id,$path]);}
header('Location: dashboard.php?submitted=1');exit;}}
$page_title='List a pet';include 'header.php';?>
<section class="section"><div class="container" style="max-width:850px"><div class="form-card"><div class="eyebrow">Find them a loving home</div><h2 class="section-title">Create a pet listing</h2><p class="text-muted">Your listing will be reviewed by an administrator before going live.</p><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><div class="row g-3">
<?php foreach(['name'=>'Pet name','breed'=>'Breed','age'=>'Age (e.g. 8 months)','location'=>'City / area'] as $k=>$label): ?><div class="col-md-6"><label class="form-label"><?= $label ?></label><input class="form-control" name="<?= $k ?>" required></div><?php endforeach; ?>
<div class="col-md-4"><label class="form-label">Category</label><select class="form-select" name="category"><?php foreach(['Dogs','Cats','Birds','Rabbits','Fish','Other'] as $c): ?><option><?= $c ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Gender</label><select class="form-select" name="gender"><option>Male</option><option>Female</option><option>Unknown</option></select></div>
<div class="col-md-4"><label class="form-label">Price (Rs)</label><input class="form-control" type="number" min="0" name="price" required></div>
<div class="col-md-6"><label class="form-label">Vaccination</label><select class="form-select" name="vaccination"><option>Vaccinated</option><option>Not vaccinated</option><option>Unknown</option></select></div>
<div class="col-12"><label class="form-label">Description and health information</label><textarea class="form-control" name="description" rows="4" required></textarea></div>
<div class="col-12"><label class="form-label">Pet photos (up to 5, JPG/PNG/WEBP, max 4MB each)</label><input class="form-control" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple><small class="file-note text-muted">Choose clear, recent photos.</small></div>
<div class="col-12"><button class="btn btn-brand">Submit for approval</button></div></div></form></div></div></section><?php include 'footer.php';?>
