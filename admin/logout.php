<?php

include("auth.php");

admin_logout();

header("Location: login.php");
exit();

?>