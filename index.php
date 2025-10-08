<?php

	include 'dbh_inc.php';
	include 'user_inc.php';
?>
<!-- VIEW -->
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="search.php">
  <p>Search:
    <label for="txtsid_search"> </label>
    <input name="txtsid_search" type="text" id="txtsid_search" placeholder="student number">
    <input type="submit" name="search" id="search" value="search">
  </p>
</form>
<p>&nbsp;</p>
<p>&nbsp;</p>
</body>
</html>