<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle claim food post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim_food_id'])) {
    $food_id = intval($_POST['claim_food_id']);

    // Check if food is already claimed
    $stmt = $pdo->prepare('SELECT claimed_by FROM food_posts WHERE id = ?');
    $stmt->execute([$food_id]);
    $food = $stmt->fetch();

    if ($food && $food['claimed_by'] === null) {
        $stmt = $pdo->prepare('UPDATE food_posts SET claimed_by = ? WHERE id = ?');
        if ($stmt->execute([$user_id, $food_id])) {
            $success = "Food claimed successfully.";
        } else {
            $error = "Failed to claim food.";
        }
    } else {
        $error = "Food already claimed or not found.";
    }
}

// Default radius in kilometers for nearby search
$radius = 10;

// Get user's latitude and longitude from GET parameters (sent via JS)
$user_lat = isset($_GET['lat']) ? floatval($_GET['lat']) : null;
$user_lng = isset($_GET['lng']) ? floatval($_GET['lng']) : null;

if ($user_lat !== null && $user_lng !== null) {
    // Fetch food posts within radius using Haversine formula
    $stmt = $pdo->prepare("
        SELECT fp.*, u.username,
        (6371 * acos(
            cos(radians(:user_lat1)) * cos(radians(fp.latitude)) *
            cos(radians(fp.longitude) - radians(:user_lng1)) +
            sin(radians(:user_lat2)) * sin(radians(fp.latitude))
        )) AS distance
        FROM food_posts fp
        JOIN users u ON fp.user_id = u.id
        WHERE fp.claimed_by IS NULL
        HAVING distance <= :radius
        ORDER BY distance ASC, fp.created_at DESC
    ");
    $stmt->execute([
        'user_lat1' => $user_lat,
        'user_lng1' => $user_lng,
        'user_lat2' => $user_lat,
        'radius' => $radius
    ]);
    $food_posts = $stmt->fetchAll();
} else {
    // If no location, fetch all unclaimed food posts
    $stmt = $pdo->prepare('SELECT fp.*, u.username FROM food_posts fp JOIN users u ON fp.user_id = u.id WHERE fp.claimed_by IS NULL ORDER BY fp.created_at DESC');
    $stmt->execute();
    $food_posts = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nearby Food - Food Sharing Platform</title>
    <style>
        #map {
            height: 400px;
            width: 100%;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<h2>Nearby Food</h2>
<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
<?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>

<div id="map"></div>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Quantity</th>
        <th>Distance (km)</th>
        <th>Posted By</th>
        <th>Action</th>
    </tr>
    <?php foreach ($food_posts as $post): ?>
    <tr>
        <td><?php echo htmlspecialchars($post['title']); ?></td>
        <td><?php echo htmlspecialchars($post['description']); ?></td>
        <td><?php echo $post['quantity']; ?></td>
        <td><?php echo isset($post['distance']) ? round($post['distance'], 2) : 'N/A'; ?></td>
        <td><?php echo htmlspecialchars($post['username']); ?></td>
        <td>
            <form method="post" action="nearby_food.php" style="margin:0;">
                <input type="hidden" name="claim_food_id" value="<?php echo $post['id']; ?>">
                <button type="submit">Claim</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<p><a href="index.php">Back to Home</a></p>

<script>
function initMap() {
    console.log('initMap called');
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser');
        console.error('Geolocation not supported');
        return;
    }

    navigator.geolocation.getCurrentPosition(function(position) {
        console.log('Geolocation success:', position);
        const userLatLng = { lat: position.coords.latitude, lng: position.coords.longitude };

        // Reload page with lat and lng as GET parameters only if not already present
        const url = new URL(window.location.href);
        if (!url.searchParams.has('lat') || !url.searchParams.has('lng')) {
            url.searchParams.set('lat', userLatLng.lat);
            url.searchParams.set('lng', userLatLng.lng);
            window.location.href = url.toString();
            return;
        }

        // Initialize map
        const map = new google.maps.Map(document.getElementById('map'), {
            center: userLatLng,
            zoom: 13
        });

        // Draw radius circle
        const radiusCircle = new google.maps.Circle({
            strokeColor: '#1E90FF',
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: '#1E90FF',
            fillOpacity: 0.2,
            map: map,
            center: userLatLng,
            radius: <?php echo $radius * 1000; ?> // radius in meters
        });

        // User marker
        new google.maps.Marker({
            position: userLatLng,
            map: map,
            title: 'Your Location',
            icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png'
        });

        // Food post markers
        <?php foreach ($food_posts as $post): ?>
        new google.maps.Marker({
            position: { lat: <?php echo $post['latitude']; ?>, lng: <?php echo $post['longitude']; ?> },
            map: map,
            title: "<?php echo htmlspecialchars($post['title'], ENT_QUOTES); ?>"
        });
        <?php endforeach; ?>
    }, function(error) {
        console.error('Geolocation error:', error);
        switch(error.code) {
            case error.PERMISSION_DENIED:
                alert("User denied the request for Geolocation.");
                break;
            case error.POSITION_UNAVAILABLE:
                alert("Location information is unavailable.");
                break;
            case error.TIMEOUT:
                alert("The request to get user location timed out.");
                break;
            case error.UNKNOWN_ERROR:
            default:
                alert("An unknown error occurred while retrieving location.");
                break;
        }
        // Prevent infinite reload by checking a flag in sessionStorage
        if (!sessionStorage.getItem('geoErrorShown')) {
            sessionStorage.setItem('geoErrorShown', 'true');
            // Reload page without lat/lng parameters to show all food posts
            const url = new URL(window.location.href);
            url.searchParams.delete('lat');
            url.searchParams.delete('lng');
            window.location.href = url.toString();
        }
    });
}
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>&callback=initMap"></script>
</body>
</html>
