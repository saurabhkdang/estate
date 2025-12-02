<?php
/**
 * Debug Profile Issues
 * This will show you exactly what's wrong
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "<h2>Profile Debug Information</h2><hr>";

// Step 1: Check if session works
session_start();
echo "<h3>1. Session Check</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Session data: <pre>" . print_r($_SESSION, true) . "</pre><hr>";

// Step 2: Check config
echo "<h3>2. Config Check</h3>";
require_once __DIR__ . '/config/config.php';
echo "UPLOAD_PATH: " . UPLOAD_PATH . "<br>";
echo "MAX_FILE_SIZE: " . MAX_FILE_SIZE . "<br><hr>";

// Step 3: Check database
echo "<h3>3. Database Check</h3>";
try {
    $conn = getDBConnection();
    echo "✓ Database connected<br>";
    
    // Check if profile fields exist
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_picture'");
    if ($result && $result->num_rows > 0) {
        echo "✓ Profile fields exist<br>";
    } else {
        echo "✗ Profile fields DO NOT exist - Run database migration!<br>";
        echo "<strong>Run: database/install_agent_profile.php</strong><br>";
    }
    
    // Check if you have a user
    if (isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        
        if ($user) {
            echo "✓ User found: " . $user['name'] . " (" . $user['email'] . ")<br>";
            echo "User data: <pre>" . print_r($user, true) . "</pre>";
        } else {
            echo "✗ User not found in database<br>";
        }
        $stmt->close();
    } else {
        echo "✗ Not logged in - Please login first<br>";
    }
    
    $conn->close();
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Step 4: Check directories
echo "<h3>4. Directory Check</h3>";
$profilesDir = UPLOAD_PATH . 'profiles/';
echo "Profiles directory: " . $profilesDir . "<br>";
echo "Exists: " . (is_dir($profilesDir) ? '✓ Yes' : '✗ No') . "<br>";
echo "Writable: " . (is_writable($profilesDir) ? '✓ Yes' : '✗ No') . "<br>";

if (!is_dir($profilesDir)) {
    echo "<br><strong>Creating directory...</strong><br>";
    if (mkdir($profilesDir, 0755, true)) {
        echo "✓ Directory created successfully<br>";
    } else {
        echo "✗ Failed to create directory<br>";
    }
}

echo "<hr>";
echo "<h3>5. PHP Settings</h3>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_execution_time: " . ini_get('max_execution_time') . "<br>";

echo "<hr>";
echo "<p><strong>If everything shows ✓, try the profile page again.</strong></p>";
echo "<p><a href='agent/profile.php'>Go to Profile Page</a></p>";
?>
