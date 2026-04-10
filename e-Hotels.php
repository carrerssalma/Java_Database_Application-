<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>e-Hotels</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="description" content="" />
  <link rel="icon" href="favicon.png">

  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
    }
    .accordion {
      background-color: #343a40;
      color: #ffffff;
      cursor: pointer;
      padding: 18px;
      width: 100%;
      border: none;
      text-align: left;
      outline: none;
      font-size: 18px;
      transition: 0.4s;
    }
    .accordion-panel {
      padding: 18px;
      background-color: white;
      display: none;
      overflow: hidden;
    }
    .accordion__indicator::after {
      content: "+";
      float: right;
    }
    .accordion--open .accordion__indicator::after {
      content: "-";
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    table, th, td {
      border: 1px solid #dee2e6;
    }
    th, td {
      padding: 12px;
      text-align: left;
    }
    th {
      background-color: #343a40;
      color: white;
    }
    .bigboi {
      width: 100%;
      height: 300px;
      margin: 10px 0;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
    }
    .btn-primary:hover {
      background-color: #0056b3;
      border-color: #0056b3;
    }
    .alert {
      margin-top: 20px;
    }

  </style>
</head>
<body>
  <div class="container mt-5">
    
    <h1 class="text-center">e-Hotels</h1>
    <?php
      session_start();

      if (isset($_SESSION['message'])) {
        echo '<div class="alert alert-' . $_SESSION['message_type'] . '">' . $_SESSION['message'] . '</div>';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
      }
    ?>
    <div class="accordion-group">
      <button class="accordion">
        Employee <span class="accordion__indicator"></span>
      </button>
      <div class="accordion-panel">

        <br>
        <?php
          $cn = pg_connect("host=localhost port=5432 dbname=ehotel_db user=postgres password=salma12345");
          $result = pg_query($cn, "SELECT * FROM employee");

          $arr = pg_fetch_all($result);
        ?>
        <?php
          $result = pg_query($cn, "SELECT * FROM available_room");
          $roomsview = pg_fetch_all($result);
        ?>
        <form action="" method="post">
          <div class="form-group">

            <label for="bookrent">Select rooms to switch between rented and booked (format is hotel_ID room_number availability):</label>
            <select name="bookrent[]" multiple class="form-control bigboi">

              <option value="">--BOOKED--</option>

              <?php
                $result = pg_query($cn, "SELECT * FROM archived_room");
                $archrooms = pg_fetch_all($result);

                for($i = 0; $i < count($archrooms); $i++) {
                    if ($archrooms[$i]['availability'] == "booked"){
                        $test = strval($archrooms[$i]['hotel_id'])."#";
                        $test = $test.strval($archrooms[$i]['room_number']);

                        $test = $test."#";
                        $test = $test.strval($archrooms[$i]['availability']);
                        $test = $test."#";
                        $test = $test.strval($archrooms[$i]['date_book']);
                       
                        $not = strval($archrooms[$i]['hotel_id'])." ";
                        $not = $not.strval($archrooms[$i]['room_number']);
                        $not = $not." ";
                        $not = $not.strval($archrooms[$i]['availability']);
                        echo "<option value='$test'>$not</option>";
                        
                    }
                }
                ?>
              <option value="">--RENTED--</option>
              <?php
                $result = pg_query($cn, "SELECT * FROM archived_room");
                $archrooms = pg_fetch_all($result);
                for($i = 0; $i < count($archrooms); $i++) {
                    if ($archrooms[$i]['availability'] == "rented"){
                        $test = strval($archrooms[$i]['hotel_id'])."#";
                        $test = $test.strval($archrooms[$i]['room_number']);
                        $test = $test."#";
                        $test = $test.strval($archrooms[$i]['availability']);
                        $test = $test."#";
                        $test = $test.strval($archrooms[$i]['date_book']);
                       
                        $not = strval($archrooms[$i]['hotel_id'])." ";
                        $not = $not.strval($archrooms[$i]['room_number']);
                        $not = $not." ";
                        $not = $not.strval($archrooms[$i]['availability']);
                        echo "<option value='$test'>$not</option>";
                       
                    }
                }
              ?>
            </select>

          </div>

          <button type="submit" name="sub" class="btn btn-primary">Swap</button>
          <?php

            if(isset($_POST['sub']) ){
                foreach ($_POST['bookrent'] as $dumbkey => $toexplode){
                    $toswap = explode("#", $toexplode);
                    if ($toswap[2] == 'booked'){

                        $yup = "UPDATE archived_room SET availability = 'rented' WHERE hotel_id = $toswap[0] AND room_number = $toswap[1] AND date_book = '$toswap[3]';";
                        pg_send_query($cn, $yup);
                    }else if ($toswap[2] == 'rented'){
                        $yup = "UPDATE archived_room SET availability = 'booked' WHERE hotel_id = $toswap[0] AND room_number = $toswap[1] AND date_book = '$toswap[3]';";
                        pg_send_query($cn, $yup);

                    }
                }
                pg_get_result($cn);
                $_SESSION['message'] = "Rooms swapped successfully!";
                $_SESSION['message_type'] = "success";
                header("Location: ".$_SERVER['PHP_SELF']);
                    exit();
            }
          ?>
        </form>
        <br>
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Area</th>
              <th>Hotel Room Count</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($roomsview as $item): ?>
              <tr>
                <td><?php echo $item['area']; ?></td>
                <td><?php echo $item['count']; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <br>
        <div class="form-group">
          <label for="nothing">Enter Customer Payment:</label>
          <input type="number" id="nothing" class="form-control">
        </div>
        <div class="form-group">
          <label for="two">Billing Address:</label>
          <input type="text" id="two" class="form-control">
        </div>
        <button type="button" class="btn btn-primary" onclick="submitForm()">Submit</button>
        <script>
          function submitForm() {
            document.getElementById('nothing').value = '';
            document.getElementById('two').value = '';
          }
        </script>
      </div>
      <button class="accordion">
        Customer <span class="accordion__indicator"></span>
      </button>
      <div class="accordion-panel">
        <p>Pick Your Options (Hold Ctrl while clicking for multiple):</p>
        <form action="" method="post">
          <div class="form-group">
            <select name="hotelsearch[]" multiple class="form-control bigboi">
              <option value="">--HOTEL CHAINS--</option>

              <?php
                $alreadyA = array();
                $result = pg_query($cn, "SELECT * FROM hotel_chain");
                $chains = pg_fetch_all($result);
                foreach ($chains as $chain) {
                  $test = "chain_name#{$chain['chain_name']}";
                  if (!in_array($test, $alreadyA)) {
                    echo "<option value='$test'>{$chain['chain_name']}</option>";
                    array_push($alreadyA, $test);
                  }
                }
              ?>
              <option value="">--HOTEL AREA--</option>
              <?php
                $alreadyA = array();
                $result = pg_query($cn, "SELECT * FROM hotel");

                $hotels = pg_fetch_all($result);
                foreach ($hotels as $hotel) {
                  $test = "area#{$hotel['area']}";

                  if (!in_array($test, $alreadyA)) {
                    echo "<option value='$test'>{$hotel['area']}</option>";
                    
                    array_push($alreadyA, $test);
                  }
                }
              ?>
              <option value="">--HOTEL RATING(Category)--</option>
              <?php
                $alreadyA = array();
                
                $result = pg_query($cn, "SELECT * FROM hotel");
                $hotels = pg_fetch_all($result);
                foreach ($hotels as $hotel) {
                  $test = "rating#{$hotel['rating']}";

                  if (!in_array($test, $alreadyA)) {
                    echo "<option value='$test'>{$hotel['rating']}</option>";
                    array_push($alreadyA, $test);
                  }
                }
              ?>
              <option value="">--CAPACITY--</option>

              <?php
                $alreadyA = array();
                $result = pg_query($cn, "SELECT * FROM room");
                $rooms = pg_fetch_all($result);

                foreach ($rooms as $room) {
                  $test = "capacity#{$room['capacity']}";
                  if (!in_array($test, $alreadyA)) {

                    echo "<option value='$test'>{$room['capacity']}</option>";
                    array_push($alreadyA, $test);
                  }
                }
              ?>
              <option value="">--PRICE--</option>
              <?php
                $alreadyA = array();

                $result = pg_query($cn, "SELECT * FROM room");
                $rooms = pg_fetch_all($result);
                foreach ($rooms as $room) {

                  $test = "price#{$room['price']}";
                  if (!in_array($test, $alreadyA)) {

                    echo "<option value='$test'>{$room['price']}</option>";
                    array_push($alreadyA, $test);
                  }
                }
              ?>
              <option value="">--VIEW--</option>
              <option value="sea_view#true">Yes Sea View</option>
              <option value="sea_view#false">No Sea View</option>
              <option value="mountain_view#true">Yes Mountain View</option>
              <option value="mountain_view#false">No Mountain View</option>
            </select>
          </div>

          <div class="form-group">
            <label for="book">Date to Book:</label>
            <input type="date" name="book" class="form-control" min="2023-01-01" max="2033-12-31">
          </div>
          <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </form>
        <?php
          if (isset($_POST['submit'])) {
            $result = pg_query($cn, "SELECT * FROM room");
            $rooms = pg_fetch_all($result);
            $result = pg_query($cn, "SELECT * FROM hotel join room on hotel.hotel_ID = room.hotel_ID join hotel_chain on hotel.hotel_chain_ID = hotel_chain.hotel_chain_ID");
            $hotelchains = pg_fetch_all($result);

            $validrooms = array();
            $validroomstemp = array();

            foreach ($_POST['hotelsearch'] as $dumbkey => $toexplode){
                array_push($validroomstemp, array());
                $searchitem = explode("#", $toexplode);
                foreach ($hotelchains as $key => $curr){

                    foreach ($curr as $category => $thing){
                        if ($searchitem[0] == $category){
                            if ($searchitem[1] == $thing){

                                $toadd = $curr['room_number']."-";
                                $toadd = $toadd.$curr['hotel_id'];
                                
                                array_push($validroomstemp[$dumbkey], $toadd);
                            }
                        }
                    }
                }
            }
            $validrooms = call_user_func_array('array_intersect', $validroomstemp);

            echo "<h3>Search Criteria:</h3>";
            foreach ($_POST['hotelsearch'] as $toexplode) {
              $searchitem = explode("#", $toexplode);
              echo "<p>{$searchitem[0]} => {$searchitem[1]}</p>";

            }
            $dvalidrooms = array();
            $fvalidrooms = array();


            $result = pg_query($cn, "SELECT * FROM archived_room");
            $arooms = pg_fetch_all($result);


            $result = pg_query($cn, "SELECT * FROM room");

            $drooms = pg_fetch_all($result);
            $date = $_POST['book'];
            foreach ($arooms as $key => $curr){
                if ($curr['date_book'] == $date){
                    $toadd = $curr['room_number']."-";
                    $toadd = $toadd.$curr['hotel_id'];
                    array_push($dvalidrooms, $toadd);
                }
            }
            
            foreach ($drooms as $key => $curr){

                foreach ($dvalidrooms as $bkey => $remove){
                    $toadd = $curr['room_number']."-";

                    $toadd = $toadd.$curr['hotel_id'];
                    if ($toadd == $remove){
                        unset($drooms[$key]);

                    }
                }
            }

            foreach ($drooms as $key => $curr){
                $toadd = $curr['room_number']."-";
                $toadd = $toadd.$curr['hotel_id'];
                array_push($fvalidrooms, $toadd);      
            }

            $finalrooms = array_intersect($fvalidrooms, $validrooms);
            echo "<h3>Compatible Rooms on {$date}:</h3>";

            if (empty($finalrooms)) {
              echo "<p>No Rooms found. Try searching a different date or with more general criteria.</p>";
            } else {
              foreach ($finalrooms as $curr) {
                echo "<p>$curr</p>";
              }
            }
          }
        ?>

        <h2>---Booking---</h2>

        <p>Enter the room details below:</p>
        <form method="post">
          <div class="form-group">
            <label for="hotel_ID_room_book">Hotel Id:</label>

            <input type="number" name="hotel_ID_room_book" class="form-control">
          </div>
          <div class="form-group">



            <label for="roomNumber_book">Room Number:</label>
            <input type="number" name="roomNumber_book" class="form-control">
          </div>
          <div class="form-group">
            <label for="date_book">Date to Book:</label>
            <input type="text" name="date_book" class="form-control">
          </div>



          <h3>Enter your personal information</h3>
          <div class="form-group">
            <label for="SSN_or_SIN_book">SSN/SIN:</label>
            <input type="number" name="SSN_or_SIN_book" class="form-control">
          </div>
          <div class="form-group">
            <label for="first_name_book">First Name:</label>
            <input type="text" name="first_name_book" class="form-control">
          </div>
          <div class="form-group">
            <label for="last_name_book">Last Name:</label>
            <input type="text" name="last_name_book" class="form-control">
          </div>
          <div class="form-group">
            <label for="address_book">Address:</label>


            <input type="text" name="address_book" class="form-control">
          </div>
          <button type="submit" name="insertbooking" class="btn btn-primary">Book</button>

          <button type="submit" name="deletebooking" class="btn btn-danger">Cancel Booking</button>
        </form>
        <p>To cancel you need hotel id, room number, and date booked</p>
        <?php
          if (isset($_POST['insertbooking'])) {
            $hotel_ID = $_POST['hotel_ID_room_book'];

            $room_number = $_POST['roomNumber_book'];

            $date_book = $_POST['date_book'];
            $SSN_or_SIN = $_POST['SSN_or_SIN_book'];
            $first_name = $_POST['first_name_book'];
            $last_name = $_POST['last_name_book'];
            $address = $_POST['address_book'];

            $sqlcustomer = "INSERT INTO customer (SSN_or_SIN, first_name, last_name, address) VALUES ($SSN_or_SIN, '$first_name', '$last_name', '$address')";
            $resultcustomer = pg_query($cn, $sqlcustomer);
            $resultrow = pg_query($cn, "SELECT * FROM room WHERE hotel_ID=$hotel_ID AND room_number = $room_number");
            $roomdata = pg_fetch_all($resultrow);
            $a = $roomdata[0]['price'];
            $b = $roomdata[0]['amenities'];
            $c = $roomdata[0]['capacity'];
            $d = $roomdata[0]['sea_view'];
            $e = $roomdata[0]['mountain_view'];
            $sql = "INSERT INTO archived_room (hotel_ID, room_number, price, amenities, capacity, sea_view, mountain_view, date_book) VALUES ($hotel_ID, $room_number, '$a', '$b', $c, '$d', '$e', '$date_book')";
            $result = pg_query($cn, $sql);
            $sqlrents = "INSERT INTO rent (SSN_or_SIN, hotel_ID, room_number, date_book) VALUES ($SSN_or_SIN, $hotel_ID, $room_number, '$date_book')";
            $resultrents = pg_query($cn, $sqlrents);
            if ($resultcustomer && $result && $resultrents) {
              $_SESSION['message'] = "Booking inserted successfully!";
              $_SESSION['message_type'] = "success";
            } else {
              $_SESSION['message'] = "Failed to insert booking.";
              $_SESSION['message_type'] = "danger";
            }
          }
          if (isset($_POST['deletebooking'])) {
            $hotel_ID = $_POST["hotel_ID_room_book"];
            $room_number = $_POST["roomNumber_book"];
            $date_book = $_POST["date_book"];
            $sql = "DELETE FROM archived_room WHERE hotel_ID = $hotel_ID AND room_number = $room_number AND date_book = '$date_book'";
            $result = pg_query($cn, $sql);
            if ($result) {
              $_SESSION['message'] = "Booking deleted successfully!";
              $_SESSION['message_type'] = "success";
            } else {
              $_SESSION['message'] = "Failed to delete booking.";
              $_SESSION['message_type'] = "danger";
            }
          }
        ?>
      </div>
      <button class="accordion">
        Edit <span class="accordion__indicator"></span>
      </button>
      <div class="accordion-panel">
        <h3>Hotel insert/delete/update</h3>
        <p> To add a hotel, please fill in all the information (Hotel ID, Chain ID, Rating, Contact Email, etc.). To delete, simply provide the Hotel ID. To update, provide the Hotel ID and the fields to be modified. <p>
        <form method="post">
          <div class="form-group">
            <label for="hotel_ID">Hotel ID:</label>
            <input type="number" name="hotel_ID" class="form-control">
          </div>
          <div class="form-group">
            <label for="chainName">Chain ID:</label>
            <input type="text" name="chainName" class="form-control">
          </div>
          <div class="form-group">
            <label for="rate">Rating:</label>
            <input type="number" name="rate" class="form-control">
          </div>
          <div class="form-group">
            <label for="email">Contact Email:</label>
            <input type="text" name="email" class="form-control">
          </div>
          <div class="form-group">
            <label for="phoneNum">Phone Number:</label>
            <input type="number" name="phoneNum" class="form-control">
          </div>
          <div class="form-group">
            <label for="add">Address:</label>
            <input type="text" name="add" class="form-control">
          </div>
          <div class="form-group">
            <label for="areaHotel">Area:</label>
            <input type="text" name="areaHotel" class="form-control">
          </div>
          <button type="submit" name="insertHotel" class="btn btn-primary">Insert</button>
          <button type="submit" name="deleteHotel" class="btn btn-danger">Delete</button>
          <button type="submit" name="updateHotel" class="btn btn-warning">Update</button>
        </form>
        <h3>Customer insert/delete/update</h3>
        <p> To add a Customer, please fill in all the information (SSN/SIN, First Name , Last Name, Address.). To delete, simply provide the SSN/SIN . To update, provide SSN/SIN and the fields to be modified. <p>
        <form method="post">
          <div class="form-group">
            <label for="SSN_or_SIN_cust">SSN/SIN:</label>
            <input type="number" name="SSN_or_SIN_cust" class="form-control">
          </div>
          <div class="form-group">
            <label for="first_name_cust">First Name:</label>
            <input type="text" name="first_name_cust" class="form-control">
          </div>
          <div class="form-group">
            <label for="last_name_cust">Last Name:</label>
            <input type="text" name="last_name_cust" class="form-control">
          </div>
          <div class="form-group">
            <label for="address_cust">Address:</label>
            <input type="text" name="address_cust" class="form-control">
          </div>
          <button type="submit" name="insertCust" class="btn btn-primary">Insert</button>
          <button type="submit" name="deleteCust" class="btn btn-danger">Delete</button>
          <button type="submit" name="updateCust" class="btn btn-warning">Update</button>
        </form>
        <h3>Employee insert/delete/update</h3>
        <p> To add an employee, please fill in all the information (SSN/SIN, first name, last name, address, role/position, hotel ID). To delete an employee, simply provide the SSN/SIN. To update an employee, simply enter the SSN/SIN and the fields to be modified. <p>
        <form method="post">
          <div class="form-group">
            <label for="SSN_or_SIN_emp">SSN/SIN:</label>

            <input type="number" name="SSN_or_SIN_emp" class="form-control">
          </div>
          <div class="form-group">
            <label for="first_name_emp">First Name:</label>

            <input type="text" name="first_name_emp" class="form-control">
          </div>
          <div class="form-group">
            <label for="last_name_emp">Last Name:</label>

            <input type="text" name="last_name_emp" class="form-control">
          </div>
          <div class="form-group">
            <label for="address_emp">Address:</label>

            <input type="text" name="address_emp" class="form-control">
          </div>
          <div class="form-group">
            <label for="role_position">Role/Position:</label>

            <input type="text" name="role_position" class="form-control">
          </div>
          <div class="form-group">
            <label for="hotel_ID_emp">Hotel Id:</label>

            <input type="text" name="hotel_ID_emp" class="form-control">
          </div>
          <button type="submit" name="insertEmp" class="btn btn-primary">Insert</button>
          <button type="submit" name="deleteEmp" class="btn btn-danger">Delete</button>
          <button type="submit" name="updateEmp" class="btn btn-warning">Update</button>
        </form>
        <h3>Room insert/delete/update</h3>

        <p> To add a Room, please fill in all the information (hotel ID,Room Number, Price, Ameneties, Capacity, Sea view, Mountain view). To delete a room, simply provide the hotel ID and the room number. To update a room , enter the hotel ID , the room number and  the fields to be modified. <p>
        <form method="post">
          <div class="form-group">
            <label for="hotel_ID_room">Hotel Id:</label>

            <input type="number" name="hotel_ID_room" class="form-control">
          </div>
          <div class="form-group">
            <label for="roomNumber">Room Number:</label>

            <input type="number" name="roomNumber" class="form-control">
          </div>
          <div class="form-group">

            <label for="price">Price:</label>
            <input type="text" name="price" class="form-control">
          </div>
          <div class="form-group">

            <label for="amenities">Amenities:</label>
            <input type="text" name="amenities" class="form-control">
          </div>
          <div class="form-group">
            <label for="capacity">Capacity:</label>
            <input type="number" name="capacity" class="form-control">
          </div>
          <div class="form-group">

            <label for="seaView">Sea View:</label>
            <select name="seaView" class="form-control">

              <option value="true">True</option>
              <option value="false">False</option>
            </select>
          </div>
          <div class="form-group">

            <label for="mountView">Mountain View:</label>

            <select name="mountView" class="form-control">

              <option value="true">True</option>
              <option value="false">False</option>
            </select>
          </div>
          <button type="submit" name="insertRoom" class="btn btn-primary">Insert</button>
          <button type="submit" name="deleteRoom" class="btn btn-danger">Delete</button>

          <button type="submit" name="updateRoom" class="btn btn-warning">Update</button>

        </form>
        <?php
          if (isset($_POST['insertHotel'])) {
            $hotel_ID = $_POST['hotel_ID'];
            $hotel_chain_ID = $_POST['chainName'];
            $rating = $_POST['rate'];
            $contact_email = $_POST['email'];
            $phone_number = $_POST['phoneNum'];
            $address = $_POST['add'];
            $area = $_POST['areaHotel'];
            $sql = "INSERT INTO hotel (hotel_ID, hotel_chain_ID, rating, contact_email, address, area) VALUES ($hotel_ID, $hotel_chain_ID, $rating, '$contact_email', '$address', '$area')";
            $result = pg_query($cn, $sql);
            $sqlPhonenum = "INSERT INTO phone_numbers_hotel (phone_number_ID, phone_number) VALUES ($hotel_ID, $phone_number)";
            $resultPhonenum = pg_query($cn, $sqlPhonenum);
            if ($result && $resultPhonenum) {
              $_SESSION['message'] = "Hotel inserted successfully!";
              $_SESSION['message_type'] = "success";
            } else {
              $_SESSION['message'] = "Failed to insert hotel.";
              $_SESSION['message_type'] = "danger";
            }
            header("Location: ".$_SERVER['PHP_SELF']);
            exit();
          }
          if (isset($_POST['deleteHotel'])) {
            $hotel_ID = $_POST['hotel_ID'];
            $sql = "DELETE FROM hotel WHERE hotel_ID = $hotel_ID";
            $result = pg_query($cn, $sql);
            if ($result) {
              $_SESSION['message'] = "Hotel deleted successfully!";
              $_SESSION['message_type'] = "success";
            } else {
              $_SESSION['message'] = "Failed to delete hotel.";
              $_SESSION['message_type'] = "danger";

            }
          }
          if (isset($_POST['insertCust'])) {
            $SSN_or_SIN = $_POST['SSN_or_SIN_cust'];
            $first_name = $_POST['first_name_cust'];
            $last_name = $_POST['last_name_cust'];
            $address = $_POST['address_cust'];
            $sql = "INSERT INTO customer (SSN_or_SIN, first_name, last_name, address) VALUES ($SSN_or_SIN, '$first_name', '$last_name', '$address')";
            $result = pg_query($cn, $sql);
            if ($result) {
              $_SESSION['message'] = "Customer inserted successfully!";
              $_SESSION['message_type'] = "success";
            } else {
              $_SESSION['message'] = "Failed to insert customer.";
              $_SESSION['message_type'] = "danger";
            }
          }
          if (isset($_POST['deleteCust'])) {
            $SSN_or_SIN = $_POST['SSN_or_SIN_cust'];
            $sql = "DELETE FROM customer WHERE SSN_or_SIN = $SSN_or_SIN";
            $result = pg_query($cn, $sql);
            if ($result) {
              $_SESSION['message'] = "Customer deleted successfully!";
              $_SESSION['message_type'] = "success";
            } else {
              $_SESSION['message'] = "Failed to delete customer.";
              $_SESSION['message_type'] = "danger";
            }
          }
          if (isset($_POST['insertEmp'])) {
            $SSN_or_SIN = $_POST['SSN_or_SIN_emp'];

            $first_name = $_POST['first_name_emp'];
            $last_name = $_POST['last_name_emp'];
            $address = $_POST['address_emp'];
            $role_positions = $_POST['role_position'];
            $hotel_ID = $_POST['hotel_ID_emp'];

            $sql = "INSERT INTO employee (SSN_or_SIN, address, roles_and_positions, first_name, last_name) VALUES ($SSN_or_SIN, '$address', '$role_positions','$first_name', '$last_name')";
            $result = pg_query($cn, $sql);
            $sqlworks = "INSERT INTO works_for (hotel_ID, SSN_or_SIN) VALUES ($hotel_ID, $SSN_or_SIN)";
            $resultworks = pg_query($cn, $sqlworks);
            if ($result && $resultworks) {
              $_SESSION['message'] = "Employee inserted successfully!";
              $_SESSION['message_type'] = "success";
            } else {

              $_SESSION['message'] = "Failed to insert employee.";
              $_SESSION['message_type'] = "danger";
            }
          }
          if (isset($_POST['deleteEmp'])) {
            $SSN_or_SIN = $_POST['SSN_or_SIN_emp'];

            $sql = "DELETE FROM employee WHERE SSN_or_SIN = $SSN_or_SIN";
            $result = pg_query($cn, $sql);
            if ($result) {
              $_SESSION['message'] = "Employee deleted successfully!";
              $_SESSION['message_type'] = "success";
            } else {
              $_SESSION['message'] = "Failed to delete employee.";

              $_SESSION['message_type'] = "danger";
            }
          }
          if (isset($_POST['insertRoom'])) {
            $hotel_ID = $_POST['hotel_ID_room'];
            $room_number = $_POST['roomNumber'];
            $price = $_POST['price'];
            $amenities = $_POST['amenities'];
            $capacity = $_POST['capacity'];

            $sea_view = $_POST['seaView'];
            $mountain_view = $_POST['mountView'];

            $sql = "INSERT INTO room (hotel_ID, room_number, price, amenities, capacity, sea_view, mountain_view) VALUES ($hotel_ID, $room_number, $price, '$amenities', $capacity, '$sea_view', '$mountain_view')";
            $result = pg_query($cn, $sql);
            if ($result) {
              $_SESSION['message'] = "Room inserted successfully!";
              $_SESSION['message_type'] = "success";

            } else {
              $_SESSION['message'] = "Failed to insert room.";
              $_SESSION['message_type'] = "danger";
            }
          }
          if (isset($_POST['deleteRoom'])) {
            $hotel_ID = $_POST['hotel_ID_room'];
            $room_number = $_POST['roomNumber'];
            $sql = "DELETE FROM room WHERE hotel_ID = $hotel_ID AND room_number = $room_number";
            $result = pg_query($cn, $sql);
            if ($result) {

              $_SESSION['message'] = "Room deleted successfully!";
              $_SESSION['message_type'] = "success";
            } else {
              $_SESSION['message'] = "Failed to delete room.";
              $_SESSION['message_type'] = "danger";
            }
          }
          if (isset($_POST['updateHotel'])) {
            $hotel_ID = $_POST['hotel_ID'];
            $hotel_chain_ID = $_POST['chainName'];
            $rating = $_POST['rate'];
            $contact_email = $_POST['email'];

            $phone_number = $_POST['phoneNum'];
            $address = $_POST['add'];
            $area = $_POST['areaHotel'];

            $str = "UPDATE hotel SET ";
            $counter = 0;
            if (!empty($hotel_chain_ID)) {
              if ($counter == 0) {
                $str .= "hotel_chain_ID = $hotel_chain_ID";
              } else {
                $str .= ", hotel_chain_ID = $hotel_chain_ID";
              }
              $counter++;

            }
            if (!empty($rating)) {
              if ($counter == 0) {
                $str .= "rating = $rating";
              } else {
                $str .= ", rating = $rating";
              }
              $counter++;

            }
            if (!empty($contact_email)) {
              if ($counter == 0) {

                $str .= "contact_email = '$contact_email'";
              } else {
                $str .= ", contact_email = '$contact_email'";
              }
              $counter++;
            }
            if (!empty($phone_number)) {
              $sqlphone = "UPDATE hotel SET phone_number = $phone_number  WHERE phone_number_ID = $hotel_ID";
              $result = pg_query($cn, $sqlphone);
            }
            if (!empty($address)) {
              if ($counter == 0) {
                $str .= "address = '$address'";

              } else {
                $str .= ", address = '$address'";
              }
              $counter++;
            }
            if (!empty($area)) {
              if ($counter == 0) {

                $str .= "area = '$area'";
              } else {

                $str .= ", area = '$area'";
              }
              $counter++;
            }
            if ($counter > 0) {
              $str .= " WHERE hotel_ID = $hotel_ID";
              $sql = $str;
              $result = pg_query($cn, $sql);
              if ($result) {
                $_SESSION['message'] = "Hotel updated successfully!";
                $_SESSION['message_type'] = "success";
              } else {
                $_SESSION['message'] = "Failed to update hotel.";
                $_SESSION['message_type'] = "danger";
              }
            }
          }
          if (isset($_POST['updateCust'])) {
            $SSN_or_SIN = $_POST['SSN_or_SIN_cust'];
            $first_name = $_POST['first_name_cust'];

            $last_name = $_POST['last_name_cust'];
            $address = $_POST['address_cust'];
            $str = "UPDATE customer SET ";
            $counter = 0;
            if (!empty($first_name)) {
              if ($counter == 0) {
                $str .= "first_name = '$first_name'";
              } else {
                $str .= ", first_name = '$first_name'";
              }
              $counter++;

            }
            if (!empty($last_name)) {
              if ($counter == 0) {
                $str .= "last_name = '$last_name'";
              } else {
                $str .= ", last_name = '$last_name'";
              }
              $counter++;
            }
            if (!empty($address)) {
              if ($counter == 0) {
                $str .= "address = '$address'";

              } else {
                $str .= ", address = '$address'";
              }
              $counter++;
            }
            if ($counter > 0) {
              $str .= " WHERE SSN_or_SIN = $SSN_or_SIN";
              $sql = $str;
              $result = pg_query($cn, $sql);

              if ($result) {
                $_SESSION['message'] = "Customer updated successfully!";
                $_SESSION['message_type'] = "success";
              } else {
                $_SESSION['message'] = "Failed to update customer.";
                $_SESSION['message_type'] = "danger";
              }
            }

          }
          if (isset($_POST['updateEmp'])) {
            $SSN_or_SIN = $_POST['SSN_or_SIN_emp'];
            $first_name = $_POST['first_name_emp'];
            $last_name = $_POST['last_name_emp'];
            $address = $_POST['address_emp'];
            $role_positions = $_POST['role_position'];
            $hotel_ID_emp = $_POST['hotel_ID_emp'];
            
            $resultrow = pg_query($cn, "SELECT * FROM employee WHERE SSN_or_SIN=$SSN_or_SIN");
            $empdata = pg_fetch_all($resultrow);
            $resultid = pg_query($cn, "SELECT * FROM works_for WHERE SSN_or_SIN=$SSN_or_SIN");
            $id = pg_fetch_all($resultid);
            $a = $empdata[0]['first_name'];
            $b = $empdata[0]['last_name'];
            $c = $empdata[0]['address'];

            $d = $empdata[0]['roles_and_positions'];

            $e = $id[0]['hotel_ID'];
            $tempa = empty($first_name) ? $a : $first_name;
            $tempb = empty($last_name) ? $b : $last_name;
            $tempc = empty($address) ? $c : $address;
            $tempd = empty($role_positions) ? $d : $role_positions;
            $tempe = empty($hotel_ID_emp) ? $e : $hotel_ID_emp;
            $sqldel = "DELETE FROM employee WHERE SSN_or_SIN = $SSN_or_SIN";
            $resultdel = pg_query($cn, $sqldel);
            $sql = "INSERT INTO employee (SSN_or_SIN, first_name, last_name, address, roles_and_positions) VALUES ($SSN_or_SIN, '$tempa', '$tempb','$tempc', '$tempd')";
            $result = pg_query($cn, $sql);

            $sqlworks = "INSERT INTO works_for (hotel_ID, SSN_or_SIN) VALUES ($tempe, $SSN_or_SIN)";
            $resultworks = pg_query($cn, $sqlworks);
            if ($result && $resultworks) {
              $_SESSION['message'] = "Employee updated successfully!";
              $_SESSION['message_type'] = "success";
            } else {
              $_SESSION['message'] = "Failed to update employee.";
              $_SESSION['message_type'] = "danger";
            }
          }
          if (isset($_POST['updateRoom'])) {
            $hotel_ID = $_POST['hotel_ID_room'];
            $room_number = $_POST['roomNumber'];

            $price = $_POST['price'];
            $amenities = $_POST['amenities'];
            $capacity = $_POST['capacity'];

            $sea_view = $_POST['seaView'];

            $mountain_view = $_POST['mountView'];
            $str = "UPDATE room SET ";
            $counter = 0;
            if (!empty($price)) {
              if ($counter == 0) {
                $str .= "price = $price";

              } else {
                $str .= ", price = $price";
              }
              $counter++;
            }
            if (!empty($amenities)) {
              if ($counter == 0) {

                $str .= "amenities = '$amenities'";
              } else {
                $str .= ", amenities = '$amenities'";
              }
              $counter++;
            }
            if (!empty($capacity)) {
              if ($counter == 0) {
                $str .= "capacity = $capacity";
              } else {
                $str .= ", capacity = $capacity";
              }

              $counter++;
            }
            if (!empty($sea_view)) {

              if ($counter == 0) {
                $str .= "sea_view = $sea_view";
              } else {
                $str .= ", sea_view = $sea_view";
              }
              $counter++;
            }
            if (!empty($mountain_view)) {
              if ($counter == 0) {
                $str .= "mountain_view = $mountain_view";
              } else {
                $str .= ", mountain_view = $mountain_view";

              }
              $counter++;
            }
            if ($counter > 0) {
              $str .= " WHERE room_number = $room_number AND hotel_ID = $hotel_ID";
              $sql = $str;
              $result = pg_query($cn, $sql);
              if ($result) {
                $_SESSION['message'] = "Room updated successfully!";
                $_SESSION['message_type'] = "success";
              } else {

                $_SESSION['message'] = "Failed to update room.";
                $_SESSION['message_type'] = "danger";
              }
            }
          }
        ?>
      </div>
    </div>
  </div>
  <script>
    var acc = document.getElementsByClassName("accordion");

    for (var i = 0; i < acc.length; i++) {
      acc[i].addEventListener("click", function() {
        this.classList.toggle("accordion--open");

        var panel = this.nextElementSibling;

        if (panel.style.display === "block") {
          panel.style.display = "none";
        } else {

          panel.style.display = "block";
        }
      });

    }
  </script>
  
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
