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

        <form id="container-blank1" method="POST" enctype="multipart/form-data">
            <h1>Welcome</h1>
            <label>E-mail</label>
            <input class="input-email" name="email" id="email" type="email" placeholder="Ex: sarahiJim@gmail.com" required>
            <label>Password</label>
            <input class="input-password" name="password" id="password" type="password" required minlength="8">

            <input class="btn-gral" type="button" id="submit" name="submit" value="LOG IN">

            <div style="width: 100%; text-align: center; line-height: 28px; font-size: 14px;">
                <a href="forgotPass.php">Forgot your password?</a><br>
                <a href="createAccount.php">No account? Create One!</a>
            </div>
        </form>

        <script>
        document.getElementById("submit").addEventListener("click", function () {
            const form = document.getElementById("container-blank1");
            const formData = new FormData(form);

            fetch("../includes/login_process.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    alert("Log in successful!");

                    sessionStorage.setItem('isLoggedIn', 'true');
                    sessionStorage.setItem("role", data.role);
                    sessionStorage.setItem("id_user", data.id_user);

                    const redirectTo = sessionStorage.getItem('redirectAfterLogin');
                    if (redirectTo) {
                        sessionStorage.removeItem('redirectAfterLogin');
                        window.location.href = redirectTo;
                    } else {
                        window.location.href = '../index.php';
                    }
                } else {
                    alert(data);
                }
            })
            .catch(error => {
                alert("There was an error logging in.");
            });
        });

        </script>
    </body>
</html>