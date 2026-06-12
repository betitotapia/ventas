<?php
// checking for minimum PHP version
if (version_compare(PHP_VERSION, '5.3.7', '<')) {
    exit("Sorry, Simple PHP Login does not run on a PHP version smaller than 5.3.7 !");
} else if (version_compare(PHP_VERSION, '5.5.0', '<')) {
    require_once("libraries/password_compatibility_library.php");
}

require_once("config/db.php");
require_once("classes/Login.php");

$login = new Login();

if ($login->isUserLoggedIn() == true) {
    header("location: facturas.php");
} else {
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>SUMED | Login</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7" crossorigin="anonymous">
  <link href="css/login.css" type="text/css" rel="stylesheet" media="screen,projection"/>
</head>
<body>
  <main class="login-page">
    <section class="login-panel" aria-label="Inicio de sesion">
      <div class="login-brand">
        <div class="login-wordmark">SUMED</div>
      </div>

      <form method="post" accept-charset="utf-8" action="login.php" name="loginform" autocomplete="off" role="form" class="form-signin">
        <?php
        if (isset($login)) {
            if ($login->errors) {
        ?>
              <div class="alert alert-danger" role="alert">
                <strong>Error!</strong>
                <?php
                foreach ($login->errors as $error) {
                    echo $error;
                }
                ?>
              </div>
        <?php
            }
            if ($login->messages) {
        ?>
              <div class="alert alert-info" role="alert">
                <strong>Aviso!</strong>
                <?php
                foreach ($login->messages as $message) {
                    echo $message;
                }
                ?>
              </div>
        <?php
            }
        }
        ?>

        <div class="form-group">
          <label for="user_name">Usuario</label>
          <div class="line-field">
            <span class="glyphicon glyphicon-envelope" aria-hidden="true"></span>
            <input class="form-control" id="user_name" placeholder="Usuario o correo" name="user_name" type="text" value="" autofocus required>
          </div>
        </div>

        <div class="form-group">
          <label for="user_password">Contrasena</label>
          <div class="line-field password-field">
            <span class="glyphicon glyphicon-lock" aria-hidden="true"></span>
            <input class="form-control" id="user_password" placeholder="Contrasena" name="user_password" type="password" value="" autocomplete="off" required>
            <button type="button" class="password-toggle" id="togglePassword" aria-label="Mostrar contrasena" aria-pressed="false">
              <span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>
            </button>
          </div>
        </div>

        <div class="login-actions">
          <button type="submit" class="btn btn-lg btn-info btn-signin" name="login" id="submit">LOGIN</button>
          <span class="forgot-password-text">Forgot Password?</span>
        </div>
      </form>

      <div class="register-panel">
        <span>REGISTER</span>
      </div>
    </section>
  </main>

  <script>
    (function () {
      var passwordInput = document.getElementById('user_password');
      var toggleButton = document.getElementById('togglePassword');
      if (!passwordInput || !toggleButton) {
        return;
      }

      toggleButton.addEventListener('click', function () {
        var isHidden = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
        toggleButton.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        toggleButton.setAttribute('aria-label', isHidden ? 'Ocultar contrasena' : 'Mostrar contrasena');
        toggleButton.querySelector('.glyphicon').className = isHidden ? 'glyphicon glyphicon-eye-close' : 'glyphicon glyphicon-eye-open';
      });
    })();
  </script>
</body>
</html>
<?php
}
?>
