<?php
session_start();

// Protect the dashboard from unauthorized access
if (!isset($_SESSION['user_id'])) {
    header("Location: loginnew.php");
   exit;
}
include("config/database.php");
include("connect.php");

/* =========================================
   DASHBOARD STATISTICS
========================================= */

/* CUSTOMER COUNT */
$customer_result = mysqli_query(
    $db_con,
    "SELECT COUNT(*) AS total FROM customer"
);

$customer_data = mysqli_fetch_assoc($customer_result);
$total_customer = $customer_data['total'];


/* STAFF COUNT */
$staff_result = mysqli_query(
    $db_con,
    "SELECT COUNT(*) AS total FROM staff"
);

$staff_data = mysqli_fetch_assoc($staff_result);
$total_staff = $staff_data['total'];


/* ADMIN COUNT */
$admin_result = mysqli_query(
    $db_con,
    "SELECT COUNT(*) AS total FROM admin"
);

$admin_data = mysqli_fetch_assoc($admin_result);
$total_admin = $admin_data['total'];





?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>AL-AMIN ACADEMY | Dashboard</title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

</head>


<body>


<!-- =========================================
     NAVIGATION
========================================= -->

 <?php include("includes/header.php")?>


<!-- =========================================
     MAIN DASHBOARD
========================================= -->

<main class="dashboard">


    <!-- =====================================
         DASHBOARD HEADER
    ====================================== -->

    <section class="dashboard-header">

        <div>

            <h1>
                school Management System
            </h1>

            <p>
                Welcome to the al-amin dashboard.
            </p>
<p>
            Welcome,
            <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
        </p>
        </div>

    </section>



    <!-- =====================================
         STATISTICS CARDS
    ====================================== -->

    <section class="stats">


        <!-- customer -->

        <div class="stat-card">

            <div class="stat-icon">
                &#128100;
            </div>


            <div>

                <h3>
                    customer
                </h3>

                <p>
                    <?php echo $total_customer; ?>
                </p>

            </div>

        </div>



        <!-- staff -->

        <div class="stat-card">

            <div class="stat-icon">
                &#128188;
            </div>


            <div>

                <h3>
                    staff
                </h3>

                <p>
                    <?php echo $total_staff; ?>
                </p>

            </div>

        </div>



        <!-- admin -->

        <div class="stat-card">

            <div class="stat-icon">
                &#128272;
            </div>


            <div>

                <h3>
                    Admin
                </h3>

                <p>
                    <?php echo $total_admin; ?>
                </p>

            </div>

        </div>


    </section>



    <!-- =====================================
         QUICK ACTIONS
    ====================================== -->

    <section class="quick-section">

        <h2>
            Quick Actions
        </h2>


        <div class="quick-actions">


            <!-- customer -->

            <a
                href="viewcustomer.php"
                class="action-card"
            >

                <span>
                    &#128100;
                </span>

                <h3>
                    customer
                </h3>

                <p>
                    Add, edit, view and delete customer.
                </p>

            </a>



            <!-- staff -->

            <a
                href="viewstaff.php"
                class="action-card"
            >

                <span>
                    &#128188;
                </span>

                <h3>
                    staff
                </h3>

                <p>
                    AL-AMIN staff records.
                </p>

            </a>



            <!-- admin -->

            <a
                href="viewadmin.php"
                class="action-card"
            >

                <span>
                    &#128272;
                </span>

                <h3>
                    admin
                </h3>

                <p>
                    admin records.
                </p>

            </a>


        </div>

    </section>


</main>



<!-- =========================================
     FOOTER
========================================= -->

 <?php include("includes/footer.php")?>


</body>

</html>