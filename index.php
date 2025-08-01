<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/fontawesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>
    <div class="header">
        <div class="container" id="sign_up" style="display:none;">
            <h1>Sign Up</h1>
            <form method="post" action="/admin/register.php">
                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="Name" id="Name" placeholder="Name" required>

                </div>

                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="user" id="user" placeholder="User" required>

                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Password" required>

                </div>
                <input type="submit" class="btn btn-primary" value="Sign Up" name="signUp">
                <p>Already have an account? <a href="#" id="sign_in_btn">Sign In</a></p>
            </form>
        </div>

        <div class="container" id="sign_in">
            <h1>Sign In</h1>
            <form method="post" action="/admin/register.php">

                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="user" id="user" placeholder="User" required>

                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Password" required>

                </div>
                <input type="submit" class="btn btn-primary" value="Sign In" name="signIn">
                <p>Don't have an account? <a href="#" id="sign_up_btn">Sign Up</a></p>
            </form>
        </div>
    </div>
</body>
<script>
    $(document).ready(function() {
        $('#sign_up').hide();
        $('#sign_in').show();

        $('#sign_up_btn').click(function() {
            $('#sign_in').hide();
            $('#sign_up').show();
        });

        $('#sign_in_btn').click(function() {
            $('#sign_up').hide();
            $('#sign_in').show();
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-1CmrxMRARb6aLqgBO7fN4pP4p6d5e5e5l5e5l5e5l5e5l5e5l5e5l5e5l5e5l5" crossorigin="anonymous"></script>

</html>