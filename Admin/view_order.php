<?php
    include_once('../Database/connect.php');
    include_once('session.php');
    include_once("header.php");

    // Query to get all bookings
    $list = mysqli_query($con, "SELECT * FROM booking");

    echo "<div class='codes'>
            <div class='container'>
                <h3 class='w3ls-hdg' align='center'>ORDERS</h3>
                <div class='grid_3 grid_5 '><br/>
                    <table class='table table-bordered'>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Theme</th>
                                <th>Theme Name</th>
                                <th>Price</th>
                                <th>Event Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>";

    // Loop through each booking entry and display in table
    while($q = mysqli_fetch_row($list)) {
        echo '<tbody>
                <tr>
                    <td><span class="badge">'.$q[0].'</span></td>
                    <td>'.$q[1].'</td>
                    <td>'.$q[2].'</td>
                    <td>'.$q[3].'</td>
                    <td><img src="../images/'.$q[4].'" height="150" width="220"></td>
                    <td>'.$q[5].'</td>
                    <td>'.$q[6].'</td>
                    <td>'.$q[7].'</td>
                    <td>
                        <!-- Dropdown for Take Action -->
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Take Action
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <!-- Delete option -->
                                <a class="dropdown-item" href="delete_book.php?id='.$q[0].'" onClick="return confirm(\'Do you want to Delete Y/N\')"><u>Delete</u></a>
                                <!-- You can add more actions like View or Update here -->
                                <a class="dropdown-item" href="view_details.php?id='.$q[0].'"><u>View Details</u></a>
                                <a class="dropdown-item" href="update_status.php?id='.$q[0].'"><u>Update Status</u></a>
                            </div>
                        </div>
                    </td>
                </tr>';
    }

    echo "</tbody></table></div></div></div>";

    include_once("footer.php");
?>
<?php
    include_once('../Database/connect.php');
    include_once('session.php');
    include_once("header.php");

    // Query to get all bookings
    $list = mysqli_query($con, "SELECT * FROM booking");

    echo "<div class='codes'>
            <div class='container'>
                <h3 class='w3ls-hdg' align='center'>ORDERS</h3>
                <div class='grid_3 grid_5 '><br/>
                    <table class='table table-bordered'>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Theme</th>
                                <th>Theme Name</th>
                                <th>Price</th>
                                <th>Event Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>";

    // Loop through each booking entry and display in table
    while($q = mysqli_fetch_row($list)) {
        echo '<tbody>
                <tr>
                    <td><span class="badge">'.$q[0].'</span></td>
                    <td>'.$q[1].'</td>
                    <td>'.$q[2].'</td>
                    <td>'.$q[3].'</td>
                    <td><img src="../images/'.$q[4].'" height="150" width="220"></td>
                    <td>'.$q[5].'</td>
                    <td>'.$q[6].'</td>
                    <td>'.$q[7].'</td>
                    <td>
                        <!-- Dropdown for Take Action -->
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Take Action
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <!-- Delete option -->
                                <a class="dropdown-item" href="delete_book.php?id='.$q[0].'" onClick="return confirm(\'Do you want to Delete Y/N\')"><u>Delete</u></a>
                                <!-- You can add more actions like View or Update here -->
                                <a class="dropdown-item" href="view_details.php?id='.$q[0].'"><u>View Details</u></a>
                                <a class="dropdown-item" href="update_status.php?id='.$q[0].'"><u>Update Status</u></a>
                            </div>
                        </div>
                    </td>
                </tr>';
    }

    echo "</tbody></table></div></div></div>";

    include_once("footer.php");
?>
<?php
    include_once('../Database/connect.php');
    include_once('session.php');
    include_once("header.php");

    // Query to get all bookings
    $list = mysqli_query($con, "SELECT * FROM booking");

    echo "<div class='codes'>
            <div class='container'>
                <h3 class='w3ls-hdg' align='center'>ORDERS</h3>
                <div class='grid_3 grid_5 '><br/>
                    <table class='table table-bordered'>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Theme</th>
                                <th>Theme Name</th>
                                <th>Price</th>
                                <th>Event Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>";

    // Loop through each booking entry and display in table
    while($q = mysqli_fetch_row($list)) {
        echo '<tbody>
                <tr>
                    <td><span class="badge">'.$q[0].'</span></td>
                    <td>'.$q[1].'</td>
                    <td>'.$q[2].'</td>
                    <td>'.$q[3].'</td>
                    <td><img src="../images/'.$q[4].'" height="150" width="220"></td>
                    <td>'.$q[5].'</td>
                    <td>'.$q[6].'</td>
                    <td>'.$q[7].'</td>
                    <td>
                        <!-- Dropdown for Take Action -->
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Take Action
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <!-- Delete option -->
                                <a class="dropdown-item" href="delete_book.php?id='.$q[0].'" onClick="return confirm(\'Do you want to Delete Y/N\')"><u>Delete</u></a>
                                <!-- You can add more actions like View or Update here -->
                                <a class="dropdown-item" href="view_details.php?id='.$q[0].'"><u>View Details</u></a>
                                <a class="dropdown-item" href="update_status.php?id='.$q[0].'"><u>Update Status</u></a>
                            </div>
                        </div>
                    </td>
                </tr>';
    }

    echo "</tbody></table></div></div></div>";

    include_once("footer.php");
?>
<?php
    include_once('../Database/connect.php');
    include_once('session.php');
    include_once("header.php");

    // Query to get all bookings
    $list = mysqli_query($con, "SELECT * FROM booking");

    echo "<div class='codes'>
            <div class='container'>
                <h3 class='w3ls-hdg' align='center'>ORDERS</h3>
                <div class='grid_3 grid_5 '><br/>
                    <table class='table table-bordered'>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Theme</th>
                                <th>Theme Name</th>
                                <th>Price</th>
                                <th>Event Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>";

    // Loop through each booking entry and display in table
    while($q = mysqli_fetch_row($list)) {
        echo '<tbody>
                <tr>
                    <td><span class="badge">'.$q[0].'</span></td>
                    <td>'.$q[1].'</td>
                    <td>'.$q[2].'</td>
                    <td>'.$q[3].'</td>
                    <td><img src="../images/'.$q[4].'" height="150" width="220"></td>
                    <td>'.$q[5].'</td>
                    <td>'.$q[6].'</td>
                    <td>'.$q[7].'</td>
                    <td>
                        <!-- Dropdown for Take Action -->
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Take Action
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <!-- Delete option -->
                                <a class="dropdown-item" href="delete_book.php?id='.$q[0].'" onClick="return confirm(\'Do you want to Delete Y/N\')"><u>Delete</u></a>
                                <!-- You can add more actions like View or Update here -->
                                <a class="dropdown-item" href="view_details.php?id='.$q[0].'"><u>View Details</u></a>
                                <a class="dropdown-item" href="update_status.php?id='.$q[0].'"><u>Update Status</u></a>
                            </div>
                        </div>
                    </td>
                </tr>';
    }

    echo "</tbody></table></div></div></div>";

    include_once("footer.php");
?>
<?php
    include_once('../Database/connect.php');
    include_once('session.php');
    include_once("header.php");

    // Query to get all bookings
    $list = mysqli_query($con, "SELECT * FROM booking");

    echo "<div class='codes'>
            <div class='container'>
                <h3 class='w3ls-hdg' align='center'>ORDERS</h3>
                <div class='grid_3 grid_5 '><br/>
                    <table class='table table-bordered'>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Theme</th>
                                <th>Theme Name</th>
                                <th>Price</th>
                                <th>Event Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>";

    // Loop through each booking entry and display in table
    while($q = mysqli_fetch_row($list)) {
        echo '<tbody>
                <tr>
                    <td><span class="badge">'.$q[0].'</span></td>
                    <td>'.$q[1].'</td>
                    <td>'.$q[2].'</td>
                    <td>'.$q[3].'</td>
                    <td><img src="../images/'.$q[4].'" height="150" width="220"></td>
                    <td>'.$q[5].'</td>
                    <td>'.$q[6].'</td>
                    <td>'.$q[7].'</td>
                    <td>
                        <!-- Dropdown for Take Action -->
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Take Action
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <!-- Delete option -->
                                <a class="dropdown-item" href="delete_book.php?id='.$q[0].'" onClick="return confirm(\'Do you want to Delete Y/N\')"><u>Delete</u></a>
                                <!-- You can add more actions like View or Update here -->
                                <a class="dropdown-item" href="view_details.php?id='.$q[0].'"><u>View Details</u></a>
                                <a class="dropdown-item" href="update_status.php?id='.$q[0].'"><u>Update Status</u></a>
                            </div>
                        </div>
                    </td>
                </tr>';
    }

    echo "</tbody></table></div></div></div>";

    include_once("footer.php");
?>
<?php
    include_once('../Database/connect.php');
    include_once('session.php');
    include_once("header.php");

    // Query to get all bookings
    $list = mysqli_query($con, "SELECT * FROM booking");

    echo "<div class='codes'>
            <div class='container'>
                <h3 class='w3ls-hdg' align='center'>ORDERS</h3>
                <div class='grid_3 grid_5 '><br/>
                    <table class='table table-bordered'>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Theme</th>
                                <th>Theme Name</th>
                                <th>Price</th>
                                <th>Event Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>";

    // Loop through each booking entry and display in table
    while($q = mysqli_fetch_row($list)) {
        echo '<tbody>
                <tr>
                    <td><span class="badge">'.$q[0].'</span></td>
                    <td>'.$q[1].'</td>
                    <td>'.$q[2].'</td>
                    <td>'.$q[3].'</td>
                    <td><img src="../images/'.$q[4].'" height="150" width="220"></td>
                    <td>'.$q[5].'</td>
                    <td>'.$q[6].'</td>
                    <td>'.$q[7].'</td>
                    <td>
                        <!-- Dropdown for Take Action -->
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Take Action
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <!-- Delete option -->
                                <a class="dropdown-item" href="delete_book.php?id='.$q[0].'" onClick="return confirm(\'Do you want to Delete Y/N\')"><u>Delete</u></a>
                                <!-- You can add more actions like View or Update here -->
                                <a class="dropdown-item" href="view_details.php?id='.$q[0].'"><u>View Details</u></a>
                                <a class="dropdown-item" href="update_status.php?id='.$q[0].'"><u>Update Status</u></a>
                            </div>
                        </div>
                    </td>
                </tr>';
    }

    echo "</tbody></table></div></div></div>";

    include_once("footer.php");
?>
