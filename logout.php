<?php
session_start();
session_unset();   // સેશન ડેટા ખાલી
session_destroy(); // સેશન પૂરો
header("Location: index.php"); // પાછા index પર મોકલો
exit();
?>
