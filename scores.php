<?php
require __DIR__.'/includes/db.php'; require __DIR__.'/includes/helpers.php';
$aid=(int)($_GET['id']??0);
$act=$mysqli->query("SELECT a.*, c.subject, c.section FROM lab_activities a JOIN classes c ON c.id=a.class_id WHERE a.id={$aid}")->fetch_assoc() or die('Activity not found');
$students=$mysqli->query("SELECT * FROM students WHERE class_id={$act['class_id']} ORDER BY last_name,first_name");

if($_SERVER['REQUEST_METHOD']==='POST'){
  foreach($_POST['score'] as $sid=>$val){
    $sid=(int)$sid; $val=(float)$val;
    $stmt=$mysqli->prepare("INSERT INTO lab_scores(activity_id,student_id,score) VALUES(?,?,?) ON DUPLICATE KEY UPDATE score=VALUES(score)");
    $stmt->bind_param('iid',$aid,$sid,$val); $stmt->execute();
  }
  header("Location: class_view.php?id=".$act['class_id']); exit;
}
$page_title='Encode Lab Scores – '.h($act['title']);
require __DIR__.'/partials/header.php';
?>
<form method="post">
  <div class="card p-3">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-0">Encode: <?=h($act['title'])?> <small class="text-muted">(<?=h($act['a_type'])?> • <?=h($act['lab_date'])?> • Max <?=h($act['max_score'])?> • W <?=pct($act['weight_percent'])?>)</small></h5>
        <small class="text-muted"><?=h($act['subject'])?> – <?=h($act['section'])?></small>
      </div>
      <a class="btn btn-outline-secondary btn-sm" href="class_view.php?id=<?=$act['class_id']?>">Back</a>
    </div>

    <div class="table-responsive mt-3">
      <table class="table align-middle">
        <thead><tr><th>#</th><th>Student No.</th><th>Name</th><th style="width:160px">Score</th></tr></thead>
        <tbody>
          <?php $i=1; while($s=$students->fetch_assoc()):
            $curr=$mysqli->query("SELECT score FROM lab_scores WHERE activity_id={$aid} AND student_id={$s['id']}")->fetch_assoc();
            $val=$curr['score']??'';
          ?>
          <tr>
            <td><?=$i++?></td>
            <td><?=h($s['student_no'])?></td>
            <td><?=h($s['last_name'])?>, <?=h($s['first_name'])?></td>
            <td><input type="number" step="0.01" class="form-control" name="score[<?=$s['id']?>]" value="<?=h($val)?>"></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-slsu"><i class="bi bi-save"></i> Save Scores</button>
      <a class="btn btn-outline-secondary" href="class_view.php?id=<?=$act['class_id']?>">Cancel</a>
    </div>
  </div>
</form>
<?php require __DIR__.'/partials/footer.php'; ?>
