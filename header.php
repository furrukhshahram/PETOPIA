<?php require_once __DIR__ . '/includes.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($page_title) ? e($page_title).' | ' : '' ?>PETOPIA</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg bg-white sticky-top border-bottom">
<div class="container"><a class="navbar-brand fw-bold" href="index.php">🐾 PET<span>OPIA</span></a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
<li class="nav-item"><a class="nav-link" href="buy.php">Find Pets</a></li>
<li class="nav-item"><a class="nav-link" href="sell.php">Sell a Pet</a></li>
<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
<?php if (user()): ?>
<li class="nav-item"><a class="nav-link" href="dashboard.php">My Account</a></li>
<?php if (user()['role']==='admin'): ?><li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li><?php endif; ?>
<li class="nav-item"><a class="btn btn-outline-success btn-sm" href="logout.php">Log out</a></li>
<?php else: ?><li class="nav-item"><a class="nav-link" href="login.php">Log in</a></li><li class="nav-item"><a class="btn btn-brand btn-sm" href="register.php">Join PETOPIA</a></li><?php endif; ?>
</ul></div></div></nav>
<main>
