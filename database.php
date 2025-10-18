<?php
  // For Handling database

  // 4 arguments for mysqli
  $db_server = "localhost";
  $db_user = "root";
  $db_pass = "";
  $db_name = "businessdb";

  $conn = "";
  try {
      $conn = mysqli_connect($db_server,  $db_user, $db_pass, $db_name);
      echo "You are Connected <br>";
  } catch(mysqli_sql_exception) {
    echo "Could not Connect <br>";
  }