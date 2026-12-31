
<?php

include 'connect.php';
session_start();

require_once "config/database.php";


/* =========================================
   SEARCH STAFF
========================================= */

$search = "";

if (isset($_GET['search'])) {

    $search = mysqli_real_escape_string(
        $db_con,
        $_GET['search']
    );

}


/* =========================================
   STAFF QUERY
========================================= */

if ($search != "") {

    $sql = mysqli_query(
        $db_con,
        "SELECT * FROM staff
         WHERE name LIKE '%$search%'
         OR age LIKE '%$search%'
         OR email LIKE '%$search%'
         OR qlf LIKE '%$search%'"
    );

} else {

    $sql = mysqli_query(
        $db_con,
        "SELECT * FROM staff"
    );

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>AL-AMIN ACADEMY | Customers</title>

    <link rel="stylesheet"
          href="css/style.css">

</head>


<body>


<!-- =========================================
     HEADER
========================================= -->
<?php include("includes/header.php")?>



<!-- =========================================
     CUSTOMER SECTION
========================================= -->

<main class="staff-page">


    <div class="staff-header">

        <div>

            <h1>Customer Management</h1>

            <p>
                View and manage ZenithBank customer records.
            </p>

        </div>


        <a href="createstaff.php"
           class="add-staff-btn">

            + Add staff

        </a>

    </div>



    <!-- =====================================
         SEARCH
    ====================================== -->

    <div class="staff-search">

        <form method="GET"
              action="viewstaff.php">

            <input
                type="text"
                name="search"
                placeholder="Search customer by name, address, age or balance..."
                value="<?php echo htmlentities($search); ?>"
            >


            <button type="submit">
                Search
            </button>


            <?php if ($search != "") { ?>

                <a href="viewstaff.php"
                   class="clear-search">

                    Clear

                </a>

            <?php } ?>

        </form>

    </div>



    <!-- =====================================
         CUSTOMER TABLE
    ====================================== -->

    <div class="staff-table-card">


        <!-- CUSTOMER LIST HEADER -->

        <div class="table-title">

            <h2>
                staff List
            </h2>


            <a href="exportcustomer.php<?php
                echo ($search != "")
                    ? '?search=' . urlencode($search)
                    : '';
            ?>"
               class="export-excel-btn">

                📊 Export Excel

            </a>

        </div>


        <?php if ($search != "") { ?>

            <p class="search-result-text">

                Search results for:

                <strong>
                    <?php echo htmlentities($search); ?>
                </strong>

            </p>

        <?php } ?>


        <div class="table-responsive">

            <table class="customer-table">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Name</th>

                        <th>Age</th>

                        <th>email</th>

                        <th>qlf</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>


                <?php

                $cnt = 1;

                if (mysqli_num_rows($sql) > 0) {

                    while ($row = mysqli_fetch_array($sql)) {

                ?>


                    <tr>

                        <td>

                            <?php echo $cnt; ?>

                        </td>


                        <td class="customer-name">

                            <?php

                            echo htmlentities(
                                $row['name']
                            );

                            ?>

                        </td>


                        <td>

                            <?php

                            echo htmlentities(
                                $row['age']
                            );

                            ?>

                        </td>


                        <td>

                            <?php

                            echo htmlentities(
                                $row['email']
                            );

                            ?>

                        </td>


                        <td class="balance">

                            ₦<?php

                            echo htmlentities(
                                $row['qlf']
                            );

                            ?>

                        </td>


                        <td>

                            <div class="action-buttons">


                                <a
                                    href="editstaff.php?id=<?php echo $row['id']; ?>"
                                    class="edit-btn"
                                >

                                    Edit

                                </a>


                                <a
                                    href="deletestaff.php?id=<?php echo $row['id']; ?>"
                                    class="delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this customer?');"
                                >

                                    Delete

                                </a>


                            </div>

                        </td>

                    </tr>


                <?php

                        $cnt++;

                    }

                } else {

                ?>


                    <tr>

                        <td
                            colspan="6"
                            class="no-staff"
                        >

                            No customer records found.

                        </td>

                    </tr>


                <?php } ?>


                </tbody>

            </table>

        </div>

    </div>


</main>



<!-- =========================================
     FOOTER
========================================= -->

 <?php include("includes/footer.php")?>

</body>

</html>
