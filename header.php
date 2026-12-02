<!-- header -->
 <?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="/school_managment/assets/style/bootstrap.min.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
      <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="/school_managment"><?php print isset($_SESSION['userName']) ? $_SESSION['userName']:"school managment"?></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/school_managment">Home</a>
                    </li>
                    <?php 
                    if(isset($_SESSION['userName'])){?>
                                   <li class="nav-item">
                                    <a class="nav-link" href="/school_managment/student">student</a>
                                    </li>
                   <?php }?>
                    
                  
                    <li class="nav-item">
                    <a class="nav-link" href="/school_managment/users">user</a>
                    </li>
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Auth
                    </a>
                    <ul class="dropdown-menu">
                        <?php 
                    if(!isset($_SESSION['userName'])){?>
                        <li><a class="dropdown-item" href="/school_managment/users/login.php">Login</a></li>
                        <li><a class="dropdown-item" href="/school_managment/users/add.php">registeration</a></li>       
                       <?php } else {?>
                        <li><a class="dropdown-item" href="/school_managment/users/logout.php">logout</a></li>
                        <?php }?>
                    </ul>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
                </div>
            </div>
       </nav>
       <!-- header end -->
        