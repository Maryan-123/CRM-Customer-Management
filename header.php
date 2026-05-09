<?php
session_start();

if(!isset($_SESSION["user_id"])) {
    header("Location: login.php?message=An Authentication access is not allowed!");
}

$s = "SELECT * FROM users WHERE user_session = '" . $_SESSION['user_session_id'] . "' AND id = " . $_SESSION["user_id"];

$r = $conn->query($s);

if ($r->num_rows > 0) {

} else {
    header("Location: login.php?message=User session expire!");
}

?>


<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#"> <b>Example Project </b> </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item <?php basename($_SERVER["PHP_SELF"]) == "index.php" ? print 'active' : '';?>">
        <a class="nav-link" href="index.php">New Contact <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item <?php basename($_SERVER["PHP_SELF"]) == "contact_list.php" ? print 'active' : '';?>">
        <a class="nav-link" href="contact_list.php">Contact List</a>
      </li>
      <li class="nav-item <?php basename($_SERVER["PHP_SELF"]) == "customer.php" ? print 'active' : '';?>">
        <a class="nav-link" href="customer.php">Customers</a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <?php if(isset($_SESSION["name"])) echo $_SESSION["name"]; ?>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#">Profile</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="logout.php">Logout</a>
        </div>
      </li>
    </ul>
  </div>
</nav>