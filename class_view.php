<?php
require __DIR__.'/includes/db.php'; require __DIR__.'/includes/helpers.php';
$id=(int)($_GET['id']??0);
$stmt=$mysqli->prepare("SELECT * FROM classes WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute();
$class=$stmt->get_result()->fetch_assoc(); if(!$class) die('Class not found');

$students = $mysqli->query("SELECT * FROM students WHERE class_id={$id} ORDER BY last_name,first_name");
$labs     = $mysqli->query("SELECT * FROM lab_activities WHERE class_id={$id} ORDER BY lab_date,id");

$page_title='Class (Lab) • '.h($class['subject']).' ('.h($class['section']).')';
require __DIR__.'/partials/header.php';
?>
<div class="card p-3">
  <div class="d-flex flex-wrap justify-content-between align-items-center">
    <div>
      <h5 class="mb-0"><?=h($class['subject'])?> – <?=h($class['section'])?></h5>
      <small class="text-muted">Instructor: <?=h($class['instructor'])?> • <?=h($class['semester'])?> • SY <?=h($class['school_year'])?></small>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-success btn-sm" href="students.php?class=<?=$id?>"><i class="bi bi-people"></i> Students</a>
      <a class="btn btn-outline-primary btn-sm" href="lab_create.php?class=<?=$id?>"><i class="bi bi-plus-lg"></i> Lab Activity</a>
      <a class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</a>
    </div>
  </div>

  <div class="table-responsive mt-3">
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th rowspan="2"># / Student</th>
          <?php while($a=$labs->fetch_assoc()): ?>
            <th class="text-center">
              <div class="small fw-semibold"><?=h($a['title'])?></div>
              <div class="small text-muted"><?=h($a['a_type'])?> • <?=h($a['lab_date'])?> • Max <?=h($a['max_score'])?> • W <?=pct($a['weight_percent'])?></div>
              <a href="scores.php?id=<?=$a['id']?>" class="btn btn-sm btn-outline-primary mt-1">Encode</a>
              <a href="delete_lab.php?id=<?=$a['id']?>&class=<?=$id?>" class="btn btn-sm btn-outline-danger mt-1" onclick="return confirm('Delete activity?')">Delete</a>
            </th>
          <?php endwhile; $labs->data_seek(0); ?>
          <th class="text-center">Final Lab Grade</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; while($s=$students->fetch_assoc()): $final=0; $labs->data_seek(0); ?>
        <tr>
          <td><span class="text-muted"><?=$i++?>.</span> <?=h($s['last_name'])?>, <?=h($s['first_name'])?> <small class="text-muted">(<?=h($s['student_no'])?>)</small></td>
          <?php while($a=$labs->fetch_assoc()):
            $row=$mysqli->query("SELECT score FROM lab_scores WHERE activity_id={$a['id']} AND student_id={$s['id']}")->fetch_assoc();
            $got=(float)($row['score'] ?? 0);
            $pctScore = $a['max_score']>0 ? ($got/$a['max_score']*100.0) : 0;
            $final += $pctScore * ((float)$a['weight_percent']/100.0);
          ?>
            <td class="text-center"><?=number_format($got,2)?></td>
          <?php endwhile; ?>
          <td class="text-center fw-semibold"><?=number_format($final,2)?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
