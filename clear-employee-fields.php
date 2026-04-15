<?php
/**
 * Clear Employee Fields from Users Table
 * 
 * This script clears employee-related fields from the users table
 * when employee creation fails but user record already has empno set.
 */

// Database configuration - adjust these values
$host = 'localhost';
$dbname = 'pilot';
$username = 'root';
$password = '';

// Get user ID from command line arguments or query parameter
if (php_sapi_name() === 'cli') {
    // Running from command line
    $userId = null;
    
    // Check for id=123 format in arguments
    foreach ($argv as $arg) {
        if (strpos($arg, 'id=') === 0) {
            $userId = (int)substr($arg, 3);
            break;
        }
    }
    
    // Check for direct number argument
    if (!$userId && isset($argv[1]) && is_numeric($argv[1])) {
        $userId = (int)$argv[1];
    }
    
    if (!$userId) {
        die("\nUsage (CLI):\n  php clear-employee-fields.php USER_ID\n  php clear-employee-fields.php id=USER_ID\n\nExample:\n  php clear-employee-fields.php 123\n  php clear-employee-fields.php id=123\n\n");
    }
} else {
    // Running from web browser
    $userId = isset($_GET['id']) ? (int)$_GET['id'] : null;
    
    if (!$userId) {
        die("Usage: clear-employee-fields.php?id=USER_ID<br><br>Example: http://localhost/pilot3/clear-employee-fields.php?id=123");
    }
}

try {
    // Connect to database
    $pdo = new PDO("mysql:host={$host};dbname={$dbname};charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // First, check if user exists
    $checkStmt = $pdo->prepare("SELECT id, name, email, empno FROM users WHERE id = ?");
    $checkStmt->execute([$userId]);
    $user = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        die("Error: User with ID {$userId} not found.\n");
    }
    
    if (php_sapi_name() === 'cli') {
        // CLI output
        echo "\n=== User Found ===\n";
        echo "ID: {$user['id']}\n";
        echo "Name: {$user['name']}\n";
        echo "Email: {$user['email']}\n";
        echo "Empno: {$user['empno']}\n\n";
    } else {
        // Web output
        echo "<h2>User Found</h2>";
        echo "<pre>";
        echo "ID: {$user['id']}\n";
        echo "Name: {$user['name']}\n";
        echo "Email: {$user['email']}\n";
        echo "Empno: {$user['empno']}\n";
        echo "</pre>";
    }
    
    // Clear employee fields
    $sql = "UPDATE users SET 
        empno = NULL,
        first_name = NULL,
        last_name = NULL,
        date_of_birth = NULL,
        place_of_birth = NULL,
        sex = NULL,
        religion = NULL,
        marital_status = NULL,
        nationality = NULL,
        permanent_address = NULL,
        permanent_city = NULL,
        correspondence_address = NULL,
        correspondence_city = NULL,
        ktp = NULL,
        npwp_no = NULL,
        jamsostek_no = NULL,
        telephone_no = NULL,
        mother_name = NULL,
        blood = NULL,
        weight = NULL,
        height = NULL,
        ethnic = NULL,
        passport = NULL,
        tax = NULL,
        bank_name = NULL,
        bank_address = NULL,
        bank_account = NULL,
        account_name = NULL,
        bank_code = NULL,
        employee_form_completed = 0,
        employee_form_completed_at = NULL,
        documents_uploaded = 0,
        uploaded_documents = NULL,
        ready_for_assignment = 0
        WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([$userId]);
    
    if ($result) {
        if (php_sapi_name() === 'cli') {
            // CLI output
            echo "=== SUCCESS ===\n";
            echo "Employee fields have been cleared for user ID: {$userId}\n";
            echo "Rows affected: " . $stmt->rowCount() . "\n";
            echo "The user can now retry the employee form submission.\n\n";
        } else {
            // Web output
            echo "<h2 style='color: green;'>✓ Success!</h2>";
            echo "<p>Employee fields have been cleared for user ID: {$userId}</p>";
            echo "<p>Rows affected: " . $stmt->rowCount() . "</p>";
            echo "<p><strong>The user can now retry the employee form submission.</strong></p>";
        }
    } else {
        if (php_sapi_name() === 'cli') {
            echo "=== FAILED ===\n";
            echo "Could not clear employee fields.\n\n";
        } else {
            echo "<h2 style='color: red;'>✗ Failed</h2>";
            echo "<p>Could not clear employee fields.</p>";
        }
    }
    
} catch (PDOException $e) {
    if (php_sapi_name() === 'cli') {
        echo "\n=== Database Error ===\n";
        echo "Error: " . $e->getMessage() . "\n";
        echo "Note: Please check your database configuration at the top of this file.\n\n";
    } else {
        echo "<h2 style='color: red;'>Database Error</h2>";
        echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p><strong>Note:</strong> Please check your database configuration at the top of this file.</p>";
    }
}
?>
