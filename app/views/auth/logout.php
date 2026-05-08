<?php
session_start();
session_destroy();
header("Location: /Tripverse/index.php");
exit();
