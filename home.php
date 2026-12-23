<?php
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'Dashboard';
$active = 'home';
$logged = is_logged_in();

$modules = [
    ['student', 'Students', 'student/', 'student', 'Enrol students and see who added each record.', 'student.jpg', 'tone-1', 'student_info'],
    ['teachers', 'Teachers', 'teachers/', 'teacher', 'Keep teaching staff details in one place.', 'teachers.jpg', 'tone-2', 'teachers'],
    ['classroom', 'Classrooms', 'classroom/', 'classroom', 'Manage rooms, capacity and subjects.', 'classroom.jpg', 'tone-3', 'classroom'],
    ['staff', 'Staff', 'staff/', 'staff', 'Administrative and support employees, with status and department.', 'staff.jpg', 'tone-4', 'staff'],
    ['users', 'Admins', 'users/', 'users', 'Control who can sign in and administer the system.', 'users.jpg', 'tone-5', 'users'],
];
$slides = [
    ['slide1.jpg', 'One place for every school record', 'Fast, secure and always up to date.'],
    ['slide2.jpg', 'Know every student', 'Records stay organised, and each shows who added it.'],
    ['slide3.jpg', 'Support your teachers', 'Keep teachers, classrooms and staff in sync.'],
];
$counts = [];
if ($logged) {
    foreach ($modules as $m) {
        $counts[$m[7]] = db()->count($m[7]);
    }
}
include __DIR__ . '/header.php';
echo flash_render();
?>

<section class="hero">
  <?php if ($logged): ?>
    <h1>Welcome, <?= e($_SESSION['userName']) ?> 👋</h1>
    <p>Here is a quick overview of your school today.</p>
    <?php if (!empty($_COOKIE['laststudent'])): ?>
      <span class="hero-pill">Last student you added: <strong><?= e($_COOKIE['laststudent']) ?></strong></span>
    <?php endif; ?>
  <?php else: ?>
    <h1>School Management System</h1>
    <p>Manage students, teachers, classrooms and staff securely from one place.</p>
    <div class="mt-3 d-flex gap-2">
      <a class="btn btn-light" href="<?= url('users/login.php') ?>"><?= icon('login', 16) ?> Log in</a>
      <a class="btn btn-outline-light" href="<?= url('users/add.php') ?>">Create account</a>
    </div>
  <?php endif; ?>
</section>

<?php if ($logged): ?>
<div class="stat-grid">
  <?php foreach ($modules as $m): ?>
    <a class="stat-card" href="<?= url($m[2]) ?>">
      <span class="ico <?= $m[6] ?>"><?= icon($m[3], 22) ?></span>
      <div><strong><?= $counts[$m[7]] ?></strong><span class="l"><?= e($m[1]) ?></span></div>
    </a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div id="mainCarousel" class="carousel slide carousel-card" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-indicators">
    <?php foreach ($slides as $i => $s): ?>
      <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i ? '' : 'active' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
    <?php endforeach; ?>
  </div>
  <div class="carousel-inner">
    <?php foreach ($slides as $i => $s): ?>
      <div class="carousel-item <?= $i ? '' : 'active' ?>">
        <img src="<?= url('assets/image/' . $s[0]) ?>" class="d-block w-100" alt="<?= e($s[1]) ?>">
        <div class="carousel-caption"><h5 class="text-white fw-bold"><?= e($s[1]) ?></h5><p class="mb-0"><?= e($s[2]) ?></p></div>
      </div>
    <?php endforeach; ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span></button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></button>
</div>

<h2 class="section-title">Modules</h2>
<div class="row g-3">
  <?php foreach ($modules as $m): ?>
    <div class="col-sm-6 col-xl-4">
      <div class="module-card">
        <?php if ($m[5]): ?><img src="<?= url('assets/image/' . $m[5]) ?>" alt="<?= e($m[1]) ?>">
        <?php else: ?><div class="module-ph <?= $m[6] ?>"><?= icon($m[3], 44) ?></div><?php endif; ?>
        <div class="body">
          <h3><?= e($m[1]) ?></h3>
          <p><?= e($m[4]) ?></p>
          <a href="<?= $logged ? url($m[2]) : url('users/login.php') ?>"><?= $logged ? 'Open ' . e(strtolower($m[1])) : 'Log in to open' ?> <?= icon('arrow', 16) ?></a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . '/footer.php';
