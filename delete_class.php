<?php require __DIR__.'/includes/db.php'; $id=(int)($_GET['id']??0); if($id){ $mysqli->query("DELETE FROM classes WHERE id={$id}"); } header('Location: index.php');
