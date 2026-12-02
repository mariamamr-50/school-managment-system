<?php include_once "./header.php"; ?>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-8 text-center">
      <?php 
      if (isset($_SESSION['userName'])) {
        echo "<h1>Welcome " . $_SESSION['userName'] . "</h1>";
      }
      ?>
    </div>
  </div>
  <!-- Carousel -->
  <div class="row justify-content-center mt-4">
    <div class="col-8">
      <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
          <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
          <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="./assets/image/classes.jpg" class="d-block w-100" alt="school">
          </div>
          <div class="carousel-item">
            <img src="./assets/image/classes.jpg" class="d-block w-100" alt="school">
          </div>
          <div class="carousel-item">
            <img src="./assets/image/classes.jpg" class="d-block w-100" alt="school">
          </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </div>
  </div>

  <!-- Cards Row -->
<div class="row justify-content-center mt-4">
  <!-- Card 1 -->
  <div class="col-3">
    <div class="card">
      <img src="assets\image\student.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Student Table</h5>
        <p class="card-text">Some quick example text to build on the card title.</p>
        <a href="<?php 
            if (isset($_SESSION['userName'])) {
                echo 'student/index.php';
            } else {
                echo 'users/login.php';
            }
        ?>" class="btn btn-primary">Go somewhere</a>
      </div>
    </div>
  </div>

  <!-- Card 2 -->
  <div class="col-3">
    <div class="card">
      <img src="assets/image/users.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">User Table</h5>
        <p class="card-text">Some quick example text to build on the card title.</p>
        <a href="<?php if(isset($_SESSION['userName'])){ echo 'users/index.php';
        }else{ echo 'users/login.php';
        } ?>"class="btn btn-primary">Go somewhere</a>
      </div>
    </div>
  </div>

  <!-- card 3 -->
   <div class="col-3">
    <div class="card">
      <img src="assets/image/teachers.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Teachers Table</h5>
        <p class="card-text">Some quick example text to build on the card title.</p>
        <a href="<?php 
            if (isset($_SESSION['userName'])) {
                echo 'teachers/index.php';
            } else {
                echo 'users/login.php';
            }
        ?>" class="btn btn-primary">Go somewhere</a>
      </div>
    </div>
  </div>

  <!-- card 4 -->
   <div class="col-3">
    <div class="card">
      <img src="assets/image/classroom.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Classroom Table</h5>
        <p class="card-text">Some quick example text to build on the card title.</p>
        
        <a href="<?php 
            if (isset($_SESSION['userName'])) {
                echo 'classroom/index.php';
            } else {
                echo 'users/login.php';
            }
        ?>" class="btn btn-primary">Go somewhere</a>


      </div>
    </div>
  </div>



</div>

<?php include_once "./footer.php"; ?>















