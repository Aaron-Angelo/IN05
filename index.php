<?php
require __DIR__.'/includes/db.php'; require __DIR__.'/includes/helpers.php';
$page_title='Classes – QF-IN05';
$q = trim($_GET['q'] ?? '');
if ($q!==''){ $like="%$q%"; $stmt=$mysqli->prepare("SELECT * FROM classes WHERE subject LIKE ? OR section LIKE ? OR instructor LIKE ? ORDER BY created_at DESC"); $stmt->bind_param('sss',$like,$like,$like); $stmt->execute(); $classes=$stmt->get_result(); }
else { $classes=$mysqli->query("SELECT * FROM classes ORDER BY created_at DESC"); }
require __DIR__.'/partials/header.php';
?>
<div class="card p-3">
  <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <form class="d-flex" method="get">
      <input name="q" class="form-control form-control-sm" value="<?=h($q)?>" placeholder="Search subject, section, instructor">
      <button class="btn btn-outline-success btn-sm"><i class="bi bi-search"></i></button>
    </form>
    <a class="btn btn-slsu btn-sm" href="class_create.php"><i class="bi bi-plus-lg"></i> New Class</a>
  </div>
  <div class="table-responsive mt-3">
    <table class="table table-hover align-middle">
      <thead><tr><th>#</th><th>Subject</th><th>Section</th><th>Instructor</th><th>Sem</th><th>SY</th><th style="width:160px">Actions</th></tr></thead>
      <tbody>
        <?php if($classes->num_rows===0): ?><tr><td colspan="7" class="text-center text-muted py-4">No classes yet.</td></tr><?php endif; ?>
        <?php while($c=$classes->fetch_assoc()): ?>
        <tr>
          <td><?= (int)$c['id'] ?></td>
          <td><?= h($c['subject']) ?></td>
          <td><?= h($c['section']) ?></td>
          <td><?= h($c['instructor']) ?></td>
          <td><?= h($c['semester']) ?></td>
          <td><?= h($c['school_year']) ?></td>
          <td>
            <div class="btn-group btn-group-sm">
              <a class="btn btn-outline-primary" href="class_view.php?id=<?=$c['id']?>"><i class="bi bi-eye"></i> Open</a>
              <a class="btn btn-outline-danger" href="delete_class.php?id=<?=$c['id']?>" onclick="return confirm('Delete class and all data?')"><i class="bi bi-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
