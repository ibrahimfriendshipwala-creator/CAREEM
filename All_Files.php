php<?php
// index.php - Homepage
session_start();
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careem Clone - Homepage</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        header { background-color: #00a859; color: white; padding: 20px; text-align: center; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .services { display: flex; justify-content: space-around; flex-wrap: wrap; }
        .service { background-color: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 20px; margin: 10px; width: 300px; text-align: center; transition: transform 0.3s; }
        .service:hover { transform: scale(1.05); }
        .service img { width: 100%; height: auto; border-radius: 10px; }
        button { background-color: #00a859; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-size: 16px; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
        footer { background-color: #333; color: white; text-align: center; padding: 10px; position: fixed; width: 100%; bottom: 0; }
        @media (max-width: 768px) { .services { flex-direction: column; align-items: center; } .service { width: 80%; } }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Careem Clone</h1>
        <p>Your go-to app for rides and deliveries</p>
    </header>
    <div class="container">
        <div class="services">
            <div class="service">
                <img src="https://via.placeholder.com/300x200?text=Ride+Hailing" alt="Ride Hailing">
                <h2>Ride Hailing</h2>
                <p>Book a car or bike ride easily.</p>
                <button onclick="redirectTo('book_ride.php')">Book Ride</button>
            </div>
            <div class="service">
                <img src="https://via.placeholder.com/300x200?text=Parcel+Delivery" alt="Parcel Delivery">
                <h2>Parcel Delivery</h2>
                <p>Send packages quickly and safely.</p>
                <button onclick="redirectTo('book_delivery.php')">Book Delivery</button>
            </div>
        </div>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <button onclick="redirectTo('login.php')">Login</button>
            <button onclick="redirectTo('signup.php')">Signup</button>
        <?php else: ?>
            <button onclick="redirectTo('profile.php')">Profile</button>
            <button onclick="redirectTo('wallet.php')">Wallet</button>
            <button onclick="redirectTo('logout.php')">Logout</button>
        <?php endif; ?>
    </div>
    <footer>&copy; 2025 Careem Clone</footer>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// signup.php - User Signup
session_start();
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['user_id'] = $conn->insert_id;
        echo "<script>redirectTo('profile.php');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #00a859; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
        a { text-decoration: none; color: #00a859; display: block; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Signup</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Signup</button>
        </form>
        <a href="#" onclick="redirectTo('login.php')">Already have an account? Login</a>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// login.php - User Login
session_start();
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            echo "<script>redirectTo('index.php');</script>";
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #00a859; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
        a { text-decoration: none; color: #00a859; display: block; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="#" onclick="redirectTo('signup.php')">Don't have an account? Signup</a>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// profile.php - Profile Management
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id=$user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $sql = "UPDATE users SET username='$username', email='$email' WHERE id=$user_id";
    if ($conn->query($sql) === TRUE) {
        echo "Profile updated.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #00a859; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Profile</h2>
        <form method="POST">
            <input type="text" name="username" value="<?php echo $user['username']; ?>" required>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
            <button type="submit">Update Profile</button>
        </form>
        <button onclick="redirectTo('index.php')">Back to Home</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// book_ride.php - Ride Booking
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $pickup = $_POST['pickup'];
    $dropoff = $_POST['dropoff'];
    $distance = rand(1, 20); // Dummy distance
    $fare = $distance * 10; // Dummy fare
    $sql = "INSERT INTO rides (user_id, pickup, dropoff, fare, status) VALUES ($user_id, '$pickup', '$dropoff', $fare, 'pending')";
    if ($conn->query($sql) === TRUE) {
        $ride_id = $conn->insert_id;
        mail($user['email'], "Ride Booked", "Your ride is booked. ID: $ride_id"); // Dummy email
        echo "<script>redirectTo('track.php?ride_id=$ride_id');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ride</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #00a859; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Book Ride</h2>
        <form method="POST">
            <input type="text" name="pickup" placeholder="Pickup Location" required>
            <input type="text" name="dropoff" placeholder="Drop-off Location" required>
            <button type="submit">Book Ride</button>
        </form>
        <button onclick="redirectTo('index.php')">Back</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// book_delivery.php - Parcel Delivery
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $pickup = $_POST['pickup'];
    $dropoff = $_POST['dropoff'];
    $package = $_POST['package'];
    $distance = rand(1, 20); // Dummy
    $fare = $distance * 5; // Dummy
    $sql = "INSERT INTO deliveries (user_id, pickup, dropoff, package_details, fare, status) VALUES ($user_id, '$pickup', '$dropoff', '$package', $fare, 'pending')";
    if ($conn->query($sql) === TRUE) {
        $delivery_id = $conn->insert_id;
        mail($user['email'], "Delivery Booked", "Your delivery is booked. ID: $delivery_id"); // Dummy
        echo "<script>redirectTo('track.php?delivery_id=$delivery_id');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Delivery</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #00a859; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Book Delivery</h2>
        <form method="POST">
            <input type="text" name="pickup" placeholder="Pickup Location" required>
            <input type="text" name="dropoff" placeholder="Drop-off Location" required>
            <textarea name="package" placeholder="Package Details" required></textarea>
            <button type="submit">Book Delivery</button>
        </form>
        <button onclick="redirectTo('index.php')">Back</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// track.php - Real-time Tracking
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$ride_id = isset($_GET['ride_id']) ? $_GET['ride_id'] : null;
$delivery_id = isset($_GET['delivery_id']) ? $_GET['delivery_id'] : null;

if ($ride_id) {
    $sql = "SELECT * FROM rides WHERE id=$ride_id";
    $result = $conn->query($sql);
    $item = $result->fetch_assoc();
    $type = 'ride';
} elseif ($delivery_id) {
    $sql = "SELECT * FROM deliveries WHERE id=$delivery_id";
    $result = $conn->query($sql);
    $item = $result->fetch_assoc();
    $type = 'delivery';
} else {
    echo "No item to track.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track <?php echo ucfirst($type); ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .map { width: 100%; height: 400px; background-color: #ddd; border-radius: 10px; margin-bottom: 20px; }
        #status { font-size: 18px; text-align: center; }
        button { background-color: #00a859; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; display: block; margin: 0 auto; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
    </style>
</head>
<body>
    <h2>Tracking <?php echo ucfirst($type); ?> ID: <?php echo $ride_id ? $ride_id : $delivery_id; ?></h2>
    <div class="map" id="map">Map Placeholder (Use Google Maps API in production)</div>
    <p id="status">Status: <?php echo $item['status']; ?></p>
    <button onclick="redirectTo('index.php')">Back to Home</button>
    <script>
        function updateStatus() {
            // Dummy polling for status update
            fetch('get_status.php?type=<?php echo $type; ?>&id=<?php echo $ride_id ? $ride_id : $delivery_id; ?>')
                .then(response => response.text())
                .then(status => {
                    document.getElementById('status').innerText = 'Status: ' + status;
                });
        }
        setInterval(updateStatus, 5000); // Poll every 5 seconds
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// get_status.php - For polling status (called by JS)
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$type = $_GET['type'];
$id = $_GET['id'];

if ($type == 'ride') {
    $sql = "SELECT status FROM rides WHERE id=$id";
} else {
    $sql = "SELECT status FROM deliveries WHERE id=$id";
}
$result = $conn->query($sql);
$item = $result->fetch_assoc();
echo $item['status'];
$conn->close();
?>
php<?php
// driver_signup.php - Driver Registration
session_start();
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $vehicle = $_POST['vehicle'];
    $sql = "INSERT INTO drivers (name, email, password, vehicle) VALUES ('$name', '$email', '$password', '$vehicle')";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['driver_id'] = $conn->insert_id;
        echo "<script>redirectTo('driver_dashboard.php');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Signup</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #00a859; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Driver Signup</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="vehicle" placeholder="Vehicle Type" required>
            <button type="submit">Signup as Driver</button>
        </form>
        <button onclick="redirectTo('index.php')">Back</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// driver_dashboard.php - Driver Management
session_start();
if (!isset($_SESSION['driver_id'])) {
    echo "<script>redirectTo('driver_signup.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$driver_id = $_SESSION['driver_id'];

// Fetch pending rides/deliveries
$rides_sql = "SELECT * FROM rides WHERE status='pending'";
$rides_result = $conn->query($rides_sql);

$deliveries_sql = "SELECT * FROM deliveries WHERE status='pending'";
$deliveries_result = $conn->query($deliveries_sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $id = $_POST['id'];
    if ($type == 'ride') {
        $sql = "UPDATE rides SET driver_id=$driver_id, status='accepted' WHERE id=$id";
    } else {
        $sql = "UPDATE deliveries SET driver_id=$driver_id, status='accepted' WHERE id=$id";
    }
    $conn->query($sql);
    // Notify user (dummy)
    echo "Accepted.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .requests { margin-bottom: 20px; }
        .request { background-color: white; padding: 10px; margin: 10px 0; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        button { background-color: #00a859; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
    </style>
</head>
<body>
    <h2>Driver Dashboard</h2>
    <div class="requests">
        <h3>Pending Rides</h3>
        <?php while($ride = $rides_result->fetch_assoc()): ?>
            <div class="request">
                <p>Pickup: <?php echo $ride['pickup']; ?> - Dropoff: <?php echo $ride['dropoff']; ?></p>
                <form method="POST">
                    <input type="hidden" name="type" value="ride">
                    <input type="hidden" name="id" value="<?php echo $ride['id']; ?>">
                    <button type="submit">Accept</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
    <div class="requests">
        <h3>Pending Deliveries</h3>
        <?php while($delivery = $deliveries_result->fetch_assoc()): ?>
            <div class="request">
                <p>Pickup: <?php echo $delivery['pickup']; ?> - Dropoff: <?php echo $delivery['dropoff']; ?></p>
                <form method="POST">
                    <input type="hidden" name="type" value="delivery">
                    <input type="hidden" name="id" value="<?php echo $delivery['id']; ?>">
                    <button type="submit">Accept</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
    <button onclick="redirectTo('logout.php')">Logout</button>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// wallet.php - Wallet and Payment
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db5fziwjnqf98c');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$user_id = $_SESSION['user_id'];
$sql = "SELECT balance FROM wallets WHERE user_id=$user_id";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    $sql = "INSERT INTO wallets (user_id, balance) VALUES ($user_id, 0)";
    $conn->query($sql);
    $balance = 0;
} else {
    $wallet = $result->fetch_assoc();
    $balance = $wallet['balance'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'];
    $sql = "UPDATE wallets SET balance = balance + $amount WHERE user_id=$user_id";
    $conn->query($sql);
    // Dummy payment gateway
    echo "Wallet recharged.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .wallet-container { background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #00a859; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #008c4a; }
    </style>
</head>
<body>
    <div class="wallet-container">
        <h2>Wallet Balance: $<?php echo $balance; ?></h2>
        <form method="POST">
            <input type="number" name="amount" placeholder="Recharge Amount" required>
            <button type="submit">Recharge (Dummy)</button>
        </form>
        <p>Use wallet for payments in rides/deliveries.</p>
        <button onclick="redirectTo('index.php')">Back</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// logout.php - Logout
session_start();
session_destroy();
?>
<script>
    window.location.href = 'index.php';
</script>
