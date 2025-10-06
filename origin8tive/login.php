<?php
include("header.php");
include("db.php");

session_start();

$successMsg = "";
$errorMsg = "";

// Handle Signup
if (isset($_POST['signup'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($name) && !empty($email) && !empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashedPassword);

        if ($stmt->execute()) {
            $successMsg = "✅ Account created successfully. Please log in.";
        } else {
            $errorMsg = "⚠ Email already registered.";
        }
        $stmt->close();
    } else {
        $errorMsg = "⚠ All fields are required.";
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit;
        } else {
            $errorMsg = "⚠ Invalid email or password.";
        }
        $stmt->close();
    } else {
        $errorMsg = "⚠ Please enter your email and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign In / Sign Up</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
/* Minimal fix to keep footer at bottom */
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    margin: 0;
}

.page-wrapper {
    flex: 0.5;
}

/* Keep your existing CSS from login.css */
<?php include 'login.css'; ?>
</style>
</head>
<body>

<div class="page-wrapper">

    <div class="breadcrumb">
      <div class="container">
        <a href="index.php">Home</a> <i class="fas fa-chevron-right"></i>
        <a href="login.php">Login/Sign-up</a> <i class="fas fa-chevron-right"></i>
        <span>Login</span>
      </div>
    </div>

    <?php if(!empty($errorMsg)): ?>
    <div style="background:#f56565;color:white;padding:10px;text-align:center;margin-bottom:20px;">
        <?= $errorMsg ?>
    </div>
    <?php endif; ?>

    <?php if(!empty($successMsg)): ?>
    <div style="background:#48bb78;color:white;padding:10px;text-align:center;margin-bottom:20px;">
        <?= $successMsg ?>
    </div>
    <?php endif; ?>

    <div class="main-content">
        <div class="auth-container" id="container">
            <!-- SIGN UP FORM -->
            <div class="form-container sign-up-container">
                <form method="POST" autocomplete="on">
                    <h1>Create Account</h1>
                    <input type="text" name="name" placeholder="Name" required autocomplete="name" />
                    <input type="email" name="email" placeholder="Email" required autocomplete="email" />
                    <input type="password" name="password" placeholder="Password" required autocomplete="new-password" />
                    <button type="submit" name="signup">Sign Up</button>
                </form>
            </div>

            <!-- SIGN IN FORM -->
            <div class="form-container sign-in-container">
                <form method="POST" autocomplete="on">
                    <h1>Already Have an Account?</h1>
                    <input type="email" name="email" placeholder="Email" required autocomplete="email" />
                    <input type="password" name="password" placeholder="Password" required autocomplete="current-password" />
                    <a href="#">Forgot your password?</a>
                    <button type="submit" name="login">Sign In</button>
                </form>
            </div>

            <!-- OVERLAY -->
            <div class="overlay-container">
                <div class="overlay">
                    <div class="overlay-panel overlay-left">
                        <h1>Hello !</h1>
                        <p>To keep connected with us please login with your personal info</p>
                        <button class="ghost" id="signIn">Sign In</button>
                    </div>
                    <div class="overlay-panel overlay-right">
                        <h1>Welcome Back!</h1>
                        <p>Enter your personal details and start journey with us</p>
                        <button class="ghost" id="signUp">Sign Up</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div> <!-- end page-wrapper -->

<?php include("footer.php"); ?>

<script>
document.getElementById('signUp').addEventListener('click', () => {
    document.getElementById('container').classList.add("right-panel-active");
});
document.getElementById('signIn').addEventListener('click', () => {
    document.getElementById('container').classList.remove("right-panel-active");
});
</script>
</body>
</html>
