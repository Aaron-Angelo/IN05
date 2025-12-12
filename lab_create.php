<?php
require __DIR__.'/includes/db.php'; require __DIR__.'/includes/helpers.php';
$class=(int)($_GET['class']??0);
$info=$mysqli->query("SELECT subject,section FROM classes WHERE id={$class}")->fetch_assoc() or die('Class not found');

if($_SERVER['REQUEST_METHOD']==='POST'){
  $stmt=$mysqli->prepare("INSERT INTO lab_activities(class_id,lab_date,title,a_type,max_score,weight_percent) VALUES(?,?,?,?,?,?)");
  $stmt->bind_param('isssdd',$class,$_POST['lab_date'],$_POST['title'],$_POST['a_type'],$_POST['max_score'],$_POST['weight_percent']);
  $stmt->execute(); header("Location: class_view.php?id={$class}"); exit;
}
$page_title='New Lab Activity – '.h($info['subject']).' ('.h($info['section']).')';
require __DIR__.'/partials/header.php';
?>
<form method="post">
  <div class="card p-3">
    <div class="d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Add Lab Activity</h5>
      <a class="btn btn-outline-secondary btn-sm" href="class_view.php?id=<?=$class?>">Back</a>
    </div>
    <div class="row g-3 mt-1">
      <div class="col-md-3"><label class="form-label">Date</label><input type="date" name="lab_date" class="form-control" required></div>
      <div class="col-md-5"><label class="form-label">Title / Experiment</label><input name="title" class="form-control" required></div>
      <div class="col-md-4"><label class="form-label">Type</label>
        <select name="a_type" class="form-select">
          <option>Experiment</option><option>Practical</option><option>Hands-on</option><option>Project</option><option>Other</option>
        </select>
      </div>
      <div class="col-md-3"><label class="form-label">Max Score</label><input type="number" step="0.01" name="max_score" class="form-control" value="100" required></div>
      <div class="col-md-3"><label class="form-label">Weight (%)</label><input type="number" step="0.01" name="weight_percent" class="form-control" value="0" required></div>
    </div>
    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-slsu"><i class="bi bi-save"></i> Save</button>
      <a class="btn btn-outline-secondary" href="class_view.php?id=<?=$class?>">Cancel</a>
    </div>
  </div>
</form>
<?php require __DIR__.'/partials/footer.php'; ?>
