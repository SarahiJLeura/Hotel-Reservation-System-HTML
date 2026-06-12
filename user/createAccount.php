<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <link href="../assets/css/login.css" rel="stylesheet" type="text/css" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LOGIN</title>
    </head>
    <body>
        <div class="fondo"></div>
        <div class="overlay"></div>

        <form id="container-blank2" method="POST" enctype="multipart/form-data"> 
            <div class="content" id="content1" style="display: block;">
                <h1>Create Account</h1>

                <div class="input-group">
                    <label for="name">Full name</label>
                    <input class="input-name" name="name" id="name" type="text" placeholder="Ex: Patricia Sarahi Jimenez" required>
                </div>
                
                <div class="input-group">
                    <label for="email">E-mail</label>
                    <input class="input-email" name="email" id="email" type="email" placeholder="Ex: sarahiJim@gmail.com" required>
                </div>
                
                <div class="input-group">
                    <label for="birthdate">Birthdate</label>
                    <input type="date" id="birthdate" name="birthdate" required>
                </div>
                
                <div class="input-group">
                    <label for="country">Country</label>
                    <select id="country" name="country" required>
                        <option value="">-- Select a country --</option>
                    </select>
                </div>

                <div style="text-align: center; font-size: 14px;">
                    <a href="login.php">Already have an Account? Log in</a>
                </div>

                <div class="buttons">
                    <button class="btn-gral" id="home-btn">HOME</button>
                    <button class="btn-gral" id="next-btn">NEXT</button>
                </div>
            </div>
        
            <div class="content" id="content2" style="display: none;">
                <h1>Create Account</h1>
                <label>Phone number</label>
                <input class="input-phone" name="phone" id="phone" type="tel" pattern="[0-9]{10}" placeholder="Ex: 4441234567" required>
                <label>Password</label>
                <input class="input-password" name="password" id="password" type="password" required minlength="8">
                <label>Confirm your password</label>
                <input class="input-password" name="confirm-password" id="confirm-password" type="password" required>

                <div class="buttons">
                    <button class="btn-gral" id="back-btn">BACK</button>
                    <input type="button" id="submit-btn" name="submit" class="btn-gral" value="CREATE ACCOUNT">
                </div>
            </div>

            <div class="content" id="content3" style="display: none;">
                <h1>Verify your Account</h1>
                <p>You're almost done! We just need verify your account. We sent you a message to your email</p>
                <div class="buttons">
                    <button class="btn-gral" id="exit-btn">HOME</button>
                    <button class="btn-gral" id="verify-btn">LOG IN</button>
                </div>
            </div>
        </form>        

        <script src="../assets/js/login.js"></script>
    </body>
</html>
