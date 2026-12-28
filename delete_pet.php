<?php
require_once 'includes.php';require_login();$id=(int)($_GET['id']??0);$s=$pdo->prepare("DELETE FROM pets WHERE id=? AND user_id=?");$s->execute([$id,user()['id']]);header('Location: dashboard.php');exit;
