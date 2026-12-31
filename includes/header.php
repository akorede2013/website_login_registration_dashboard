<?php


// Protect the dashboard from unauthorized access
if (!isset($_SESSION['user_id'])) {
    header("Location: loginnew.php");
   exit;
}




?>
<header class="navbar">

    <div class="logo">

        <span>AL-AMIN</span>ACADEMY


    <nav>
<a>
            Welcome,
           <a <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></a>
        </a>
        <a
            href="index.php"
            class="active"
        >
            Home
        </a>

        <a href="viewcustomer.php">
            Customer
        </a>

        <a href="viewstaff.php">
            Staff
        </a>

        <a href="viewadmin.php">
            Admin
        </a>
		

        <a
            href="logout.php"
            class="logout"
        >
            Logout
        </a>

    </nav>

</header>
