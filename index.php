<?php
  include("database.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Form</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&family=Pacifico&family=Roboto:ital,wght@0,100..900;1,100..900&family=SUSE+Mono:ital,wght@0,100..800;1,100..800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/style.css">
</head>
<body>
  <section class="registration-form">
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?> " method="post">
      <div class="register-text">
        <h4>Enter some details</h4>
        <h2>REGISTER HERE</h2>
      </div>
      <div class="user-input">
        <div class="username-input">
          <input type="text" name="username" placeholder="username">
        </div>
        <div class="password-input">
          <input type="password" name="password" placeholder="password"> 
        </div>
      </div>
      <div class="remember-forgot">
        <section class="section-checkbox">
          <input type="checkbox" name="remember">
          <span>Remember for 30 days</span>
        </section>
        <section>
          <a href="mocklink"><span>Forgot password</span></a>
        </section>
      </div>
      <div class="submit-btn">
        <input type="submit" name="submit" value="Register">
      </div>
    </form>
  </section>
</body>
</html>
<?php
  if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);

    if(empty($username)){
      echo "Please enter a username";
    } else if(empty($password)) {
      echo "Please enter a password";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $sql = "INSERT INTO users (user, password)
              VALUES ('$username', '$hash')";
      try {
        mysqli_query($conn, $sql);
        echo "You are now registered!";
      }catch(mysqli_sql_exception) {
        echo "That username is taken";
      }
    }
  }
  
  mysqli_close($conn);
?>
