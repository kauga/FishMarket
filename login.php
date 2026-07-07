<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Ocean Fresh Market</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <?php
    include "header.php";
    ?>

    <h1 class="primary-heading">Welcome - Fish Market</h1>

    <div class="auth-container">
        <!-- LOGIN FORM -->
        <div id="login-form">
            <div class="auth-header">
                <h2>Sign In</h2>
                <p>Access the Ocean Fresh Marketplace</p>
            </div>

            <form action="login_process.php" method="POST">
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="FullName" placeholder="Enter your full Name" required>
                </div>

                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input type="email" id="login-email" name="Email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="Password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn-auth">Login</button>
            </form>

            <div class="toggle-link">
                Don't have an account? <a href="#" onclick="toggleAuth()">Register Here</a>
            </div>
        </div>


        <div id="register-form" class="hidden">
            <div class="auth-header">
                <h2>Create Account</h2>
                <p>Join as a fresh fish buyer or verified seller</p>
            </div>

            <form action="register_process.php" method="POST">
                <div class="form-group">
                    <label for="reg-name">Full Name</label>
                    <input type="text" id="reg-name" name="Username" placeholder="e.g Alex John" required>
                </div>

                <div class="form-group">
                    <label for="reg-email">Email</label>
                    <input type="email" id="reg-email" name="Email" placeholder="name@example.com" required>
                </div>

                <div class="form-group">
                    <label for="reg-password">Password</label>
                    <input type="password" id="reg-password" name="Password" placeholder="Create a strong password" required>
                </div>

                <div class="form-group">
                    <label for="reg-role">I want to join as a:</label>
                    <select id="reg-role" name="Role" required>
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                    </select>
                </div>

                <button type="submit" class="btn-auth">Register Account</button>
            </form>

            <div class="toggle-link">
                Already have an account? <a href="#" onclick="toggleAuth()">Sign In Here</a>
            </div>
        </div>
    </div>

    <?php
    include "footer.php";
    ?>

    <script>
        // Simple interface toggle between Login and Registration windows
        function toggleAuth() {
            document.getElementById('login-form').classList.toggle('hidden');
            document.getElementById('register-form').classList.toggle('hidden');
        }
    </script>

</body>

</html>