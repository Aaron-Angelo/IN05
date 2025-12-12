<?php
require __DIR__.'/includes/db.php'; require __DIR__.'/includes/helpers.php';
$page_title='New Class – QF-IN05';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $stmt=$mysqli->prepare("INSERT INTO classes(subject,section,instructor,semester,school_year) VALUES(?,?,?,?,?)");
  $stmt->bind_param('sssss', $_POST['subject'],$_POST['section'],$_POST['instructor'],$_POST['semester'],$_POST['school_year']);
  $stmt->execute(); header('Location: index.php'); exit;
}
require __DIR__.'/partials/header.php';
?>
<form method="post">
  <div class="card p-3">
    <h5 class="mb-3">Create Class</h5>
    <div class="row g-3">
      <div class="col-md-4"><label class="form-label">Subject</label><input name="subject" class="form-control" required></div>
      <div class="col-md-3"><label class="form-label">Section</label><input name="section" class="form-control" required></div>
      <div class="col-md-5"><label class="form-label">Instructor</label><input name="instructor" class="form-control" required></div>
      <div class="col-md-3"><label class="form-label">Semester</label><input name="semester" class="form-control" placeholder="1st / 2nd" required></div>
      <div class="col-md-3"><label class="form-label">School Year</label><input name="school_year" class="form-control" placeholder="2025–2026" required></div>
    </div>
    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-slsu"><i class="bi bi-save"></i> Save</button>
      <a class="btn btn-outline-secondary" href="index.php">Cancel</a>
    </div>
  </div>
</form>
<?php require __DIR__.'/partials/footer.php'; ?>
