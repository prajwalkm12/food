<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Default radius in kilometers for collaboration search
$radius = 1;

// Get user's latitude and longitude from GET parameters (sent via JS)
$user_lat = isset($_GET['lat']) ? floatval($_GET['lat']) : null;
$user_lng = isset($_GET['lng']) ? floatval($_GET['lng']) : null;

if ($user_lat !== null && $user_lng !== null) {
    // Fetch donors (users who posted food) within radius using Haversine formula
    $stmt = $pdo->prepare("
        SELECT u.id, u.username, fp.latitude, fp.longitude,
        (6371 * acos(
            cos(radians(:user_lat)) * cos(radians(fp.latitude)) *
            cos(radians(fp.longitude) - radians(:user_lng)) +
            sin(radians(:user_lat)) * sin(radians(fp.latitude))
        )) AS distance
        FROM users u
        JOIN food_posts fp ON u.id = fp.user_id
        WHERE fp.claimed_by IS NULL
        GROUP BY u.id
        HAVING distance <= :radius
        ORDER BY distance ASC, u.username ASC
    ");
    $stmt->execute(['user_lat' => $user_lat, 'user_lng' => $user_lng, 'radius' => $radius]);
    $donors = $stmt->fetchAll();
} else {
    // If no location, fetch all donors with unclaimed food posts
    $stmt = $pdo->prepare("
        SELECT u.id, u.username, fp.latitude, fp.longitude
        FROM users u
        JOIN food_posts fp ON u.id = fp.user_id
        WHERE fp.claimed_by IS NULL
        GROUP BY u.id
        ORDER BY u.username ASC
    ");
    $stmt->execute();
    $donors = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Collab Category - Food Sharing Platform</title>
    <style>
        #map {
            height: 400px;
            width: 100%;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<h2>Collab Category - Donors Within 1 km Radius</h2>
<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
<?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>

<div id="map"></div>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Donor Username</th>
        <th>Distance (km)</th>
        <th>Action</th>
    </tr>
    <?php foreach ($donors as $donor): ?>
    <tr>
        <td><?php echo htmlspecialchars($donor['username']); ?></td>
        <td><?php echo isset($donor['distance']) ? round($donor['distance'], 2) : 'N/A'; ?></td>
        <td>
            <a href="nearby_food.php?lat=<?php echo $donor['latitude']; ?>&lng=<?php echo $donor['longitude']; ?>">View Food Posts</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<p><a href="index.php">Back to Home</a></p>

<script>
function initMap() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser');
        return;
    }

    navigator.geolocation.getCurrentPosition(function(position) {
        const userLatLng = { lat: position.coords.latitude, lng: position.coords.longitude };

        // Reload page with lat and lng as GET parameters
        const url = new URL(window.location.href);
        url.searchParams.set('lat', userLatLng.lat);
        url.searchParams.set('lng', userLatLng.lng);
        if (!url.searchParams.has('lat') || !url.searchParams.has('lng')) {
            window.location.href = url.toString();
            return;
        }

        // Initialize map
        const map = new google.maps.Map(document.getElementById('map'), {
            center: userLatLng,
            zoom: 14
        });

        // User marker
        new google.maps.Marker({
            position: userLatLng,
            map: map,
            title: 'Your Location',
            icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png'
        });

        // Donor markers
        <?php foreach ($donors as $donor): ?>
        new google.maps.Marker({
            position: { lat: <?php echo $donor['latitude']; ?>, lng: <?php echo $donor['longitude']; ?> },
            map: map,
            title: "<?php echo htmlspecialchars($donor['username'], ENT_QUOTES); ?>"
        });
        <?php endforeach; ?>
    }, function() {
        alert('Unable to retrieve your location');
    });
}
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap"></script>
</body>
</html>
