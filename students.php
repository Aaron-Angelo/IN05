<?php
require __DIR__.'/includes/db.php'; require __DIR__.'/includes/helpers.php';
$class=(int)($_GET['class']??0);
$info=$mysqli->query("SELECT subject,section FROM classes WHERE id={$class}")->fetch_assoc() or die('Class not found');

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['add'])){
    $stmt=$mysqli->prepare("INSERT INTO students(class_id,student_no,last_name,first_name,middle_name) VALUES(?,?,?,?,?)");
    $stmt->bind_param('issss',$class,$_POST['student_no'],$_POST['last_name'],$_POST['first_name'],$_POST['middle_name']);
    $stmt->execute();
  }
  header("Location: students.php?class={$class}"); exit;
}
$page_title='Students – '.h($info['subject']).' ('.h($info['section']).')';
require __DIR__.'/partials/header.php';
$rows=$mysqli->query("SELECT * FROM students WHERE class_id={$class} ORDER BY last_name,first_name");
?>
<div class="card p-3">
  <div class="d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Students • <?=h($info['subject'])?> – <?=h($info['section'])?></h5>
    <a class="btn btn-outline-secondary btn-sm" href="class_view.php?id=<?=$class?>"><i class="bi bi-arrow-left"></i> Back</a>
  </div>
  <form class="row g-2 mt-2" method="post">
    <input type="hidden" name="add" value="1">
    <div class="col-md-2"><input name="student_no" class="form-control" placeholder="Student No." required></div>
    <div class="col-md-3"><input name="last_name" class="form-control" placeholder="Last Name" required></div>
    <div class="col-md-3"><input name="first_name" class="form-control" placeholder="First Name" required></div>
    <div class="col-md-2"><input name="middle_name" class="form-control" placeholder="Middle"></div>
    <div class="col-md-2 d-grid"><button class="btn btn-slsu"><i class="bi bi-person-plus"></i> Add</button></div>
  </form>

  <div class="table-responsive mt-3">
    <table class="table table-hover">
      <thead><tr><th>#</th><th>Student No.</th><th>Name</th><th style="width:80px">Action</th></tr></thead>
      <tbody>
        <?php $i=1; while($s=$rows->fetch_assoc()): ?>
        <tr>
          <td><?=$i++?></td>
          <td><?=h($s['student_no'])?></td>
          <td><?=h($s['last_name'])?>, <?=h($s['first_name'])?> <?=h($s['middle_name'])?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="delete_student.php?id=<?=$s['id']?>&class=<?=$class?>" onclick="return confirm('Remove student?')"><i class="bi bi-trash"></i></a></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
