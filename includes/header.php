<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="header sticky-top">
    <nav class="navbar navbar-expand-md navbar-light">
        <a class="navbar-brand" href="index.php">
            <img src="img/logo.png" />
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#my-navbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="my-navbar">
            <ul class="navbar-nav">

                <?php
                // =====================
                // STUDENT NOT LOGGED IN
                // =====================
                if (!isset($_SESSION["user_id"])) {
                ?>

                    <!-- Student Signup -->
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-toggle="modal" data-target="#signup-modal">
                            <i class="fas fa-user"></i> <b>Signup</b>
                        </a>
                    </li>

                    <div class="nav-vl"></div>

                    <!-- Student Login -->
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-toggle="modal" data-target="#login-modal">
                            <i class="fas fa-sign-in-alt"></i> <b>Login</b>
                        </a>
                    </li>

                    <div class="nav-vl"></div>

                    <!-- PG Owner Login -->
                    <li class="nav-item">
                        <a class="nav-link" href="owner/register.php">
                            <i class="fas fa-user-plus"></i> PG Owner Register
                        </a>

                    </li>

                    <div class="nav-vl"></div>

                    <!-- PG Owner Register -->
                    <li class="nav-item">
                        
                            <a class="nav-link" href="owner/login.php">
                            <i class="fas fa-building"></i> PG Owner Login
                        </a>                    
                        
                    </li>


                    

                <?php
                }
                // =====================
                // STUDENT LOGGED IN
                // =====================
                else {
                ?>
                    <div class="nav-name">
                        Hi,
                        <a href="index.php" style="text-decoration: none; color: black;">
                            <?php echo $_SESSION["full_name"]; ?>
                        </a>
                    </div>

                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-user"></i> Dashboard
                        </a>
                    </li>

                    <div class="nav-vl"></div>

                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                <?php
                }
                ?>

            </ul>
        </div>
    </nav>
</div>

<div id="loading"></div>