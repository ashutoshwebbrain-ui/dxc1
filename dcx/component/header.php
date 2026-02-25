<?php session_start(); ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark" style="z-index:1030;">
  <div class="container-fluid">
    <p class="nabvar-brand text-white">dxc</p>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a href="index.php" class="nav-link">home</a>
        </li>
        
      </ul>
      <ul class=" navbar-nav d-flex ">
        <li class="nav-item">
          <form method="post">
            <?php if (empty($_SESSION['user_id'])): ?>
              <a href="login.php" class="btn btn-success btn-sm">
                Login
              </a>
            <?php elseif ($_SESSION['user_id']): ?>
              <a href="#" class="nav-link dropdown-toggle p-0" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">

                <img src="media/images.jpg" alt="user" class="img-fluid rounded-circle" style="width:35px;height:35px;">

              </a>
              <ul class="dropdown-menu dropdown-menu-end border-0">
                <li><a href="dashboard.php" class="dropdown-item text-center small ">Dashboard</a></li>
                <li><a href="#" class="dropdown-item text-center small">Profile</a></li>
                <li><a href="logout.php" class="dropdown-item text-bg-warning  text-center rounded-2 small">logout</a></li>
              </ul>
            <?php endif; ?>
          </form>
        </li>
      </ul>
    </div>

  </div>

</nav>