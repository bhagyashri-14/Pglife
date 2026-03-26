<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PG Owner Registration | PG Life</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    height:100vh;
    background:linear-gradient(135deg,#6a71d8,#7a63b8);
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:900px;
    background:#fff;
    border-radius:12px;
    display:flex;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

/* LEFT IMAGE */
.left-box{
    width:45%;
    background:#f5f6fb;
    display:flex;
    justify-content:center;
    align-items:center;
}

.left-box img{
    width:280px;
}

/* RIGHT FORM */
.right-box{
    width:55%;
    padding:40px;
}

.right-box h2{
    font-size:26px;
    margin-bottom:8px;
}

.subtitle{
    color:#777;
    margin-bottom:25px;
}

.input-group{
    margin-bottom:18px;
}

.input-group label{
    display:block;
    font-size:14px;
    margin-bottom:6px;
}

.input-field{
    position:relative;
}

.input-field i{
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    color:#888;
}

.input-field input{
    width:100%;
    padding:12px 40px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
}

.hint{
    font-size:12px;
    color:#888;
    margin-top:5px;
}

.btn{
    width:100%;
    background:#6b4fa0;
    color:#fff;
    border:none;
    padding:12px;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
    margin-top:10px;
}

.btn:hover{
    background:#5b3f90;
}

.login-link{
    text-align:center;
    margin-top:18px;
    font-size:14px;
}

.login-link a{
    color:#6b4fa0;
    text-decoration:none;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">

    <!-- LEFT IMAGE -->
    <div class="left-box">
       <img src="../img/pg_owner.jpeg" alt="PG Owner">
    </div>

    <!-- RIGHT FORM -->
    <div class="right-box">
        <h2>Create Owner Account</h2>
        <p class="subtitle">Start listing your PG rooms today</p>
        <form action="register_submit.php" method="POST">

            <div class="input-group">
                <label>Full Name</label>
                <div class="input-field">
                    <i class="fa fa-user"></i>
                    <input type="text" name="name" required>
                </div>
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <div class="input-field">
                    <i class="fa fa-envelope"></i>
                    <input type="email" name="email" required>
                </div>
            </div>

            <div class="input-group">
                <label>Phone Number</label>
                <div class="input-field">
                    <i class="fa fa-phone"></i>
                    <input type="text" name="phone" required>
                </div>
            </div>

            <div class="input-group">
                <label>Password</label>
                <div class="input-field">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" required>
                </div>
                <div class="hint">Must be at least 6 characters</div>
            </div>

            <div class="input-group">
                <label>Confirm Password</label>
                <div class="input-field">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="cpassword" required>
                </div>
            </div>

            <button class="btn">Register Account</button>

            <div class="login-link">
                Already have an account?
                <a href="login.php">Login here</a>
            </div>

        </form>
    </div>

</div>

</body>
</html>