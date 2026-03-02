<?php
/**
 * Stage Management System - Database Setup
 * Executes stage_db.sql to initialize the database
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$password = "";
$database = "stage_db";

// Connect to MySQL without selecting database
$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die("<h2>❌ Connection Failed</h2><p>Error: " . $conn->connect_error . "</p>");
}

echo "<h2>🎭 Stage Management System - Database Setup</h2>";

// Create database
$createDbSql = "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($createDbSql) === TRUE) {
    echo "✅ Database '$database' created/exists<br>";
} else {
    die("❌ Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($database);

// Read and execute the SQL file
$sqlFile = __DIR__ . '/stage_db.sql';

if (!file_exists($sqlFile)) {
    die("❌ Error: stage_db.sql file not found at " . $sqlFile);
}

echo "📂 Found SQL file: stage_db.sql<br>";

// Read the SQL file
$sqlContent = file_get_contents($sqlFile);

if ($sqlContent === false) {
    die("❌ Error reading stage_db.sql file");
}

// Split SQL statements (remove comments and split by ;)
$sqlStatements = [];
$lines = explode("\n", $sqlContent);
$currentStatement = '';

foreach ($lines as $line) {
    // Remove comments
    $line = preg_replace('/--.*$/', '', $line);
    $line = trim($line);
    
    if (empty($line)) {
        continue;
    }
    
    $currentStatement .= ' ' . $line;
    
    // If line ends with semicolon, execute the statement
    if (substr($line, -1) === ';') {
        $sqlStatements[] = trim($currentStatement);
        $currentStatement = '';
    }
}

// Execute each SQL statement
echo "<hr>";
echo "<h3>Executing SQL statements...</h3>";

$tablesCreated = 0;
$errors = [];

foreach ($sqlStatements as $statement) {
    $statement = trim($statement);
    
    if (empty($statement)) {
        continue;
    }
    
    // Extract table name if CREATE TABLE statement
    if (stripos($statement, 'CREATE TABLE') !== false) {
        preg_match('/CREATE TABLE[S]?\s+(?:IF NOT EXISTS\s+)?`?(\w+)`?/i', $statement, $matches);
        $tableName = isset($matches[1]) ? $matches[1] : 'unknown';
        
        if ($conn->query($statement) === TRUE) {
            echo "✅ Table '$tableName' created<br>";
            $tablesCreated++;
        } else {
            $errors[] = "Table '$tableName': " . $conn->error;
            echo "⚠️ Table '$tableName': " . $conn->error . "<br>";
        }
    } elseif (stripos($statement, 'ALTER TABLE') !== false) {
        if ($conn->query($statement) === TRUE) {
            echo "✅ Alter table executed<br>";
        } else {
            // Don't show error for ALTER if it's about primary key (it might already exist)
            echo "⚠️ Alt alter: " . $conn->error . "<br>";
        }
    } elseif (stripos($statement, 'INSERT') !== false || stripos($statement, 'SET') !== false) {
        if ($conn->query($statement) === TRUE) {
            echo "✅ Data inserted/settings applied<br>";
        }
    }
}

echo "<hr>";

// Insert default admin and user if not exists
echo "<h3>Adding sample accounts...</h3>";

$adminCheck = $conn->query("SELECT * FROM users WHERE email='admin@stageops.local' LIMIT 1");
if ($adminCheck->num_rows == 0) {
    $adminPassword = password_hash("admin123", PASSWORD_DEFAULT);
    $adminSql = "INSERT INTO users (name, email, password, role, is_accepted) 
                 VALUES ('Admin', 'admin@stageops.local', '$adminPassword', 'admin', 1)";
    if ($conn->query($adminSql) === TRUE) {
        echo "✅ Admin user created<br>";
    }
}

$userCheck = $conn->query("SELECT * FROM users WHERE email='user@stageops.local' LIMIT 1");
if ($userCheck->num_rows == 0) {
    $userPassword = password_hash("user123", PASSWORD_DEFAULT);
    $userSql = "INSERT INTO users (name, email, password, role, is_accepted) 
                VALUES ('User', 'user@stageops.local', '$userPassword', 'user', 1)";
    if ($conn->query($userSql) === TRUE) {
        echo "✅ User sample created<br>";
    }
}

echo "<hr>";
echo "<h2>✅ Setup Complete!</h2>";

// Display table count
$result = $conn->query("SELECT COUNT(*) as table_count FROM information_schema.tables WHERE table_schema='$database'");
$row = $result->fetch_assoc();
$tableCount = $row['table_count'];

echo "<p><strong>Database Status:</strong></p>";
echo "<ul>";
echo "<li>📊 Database: <strong>$database</strong></li>";
echo "<li>📋 Tables created: <strong>$tableCount</strong></li>";
echo "</ul>";

echo "<p><strong>Sample Accounts:</strong></p>";
echo "<ul>";
echo "<li>👤 Admin: <strong>admin@stageops.local</strong> / <strong>admin123</strong></li>";
echo "<li>👤 User: <strong>user@stageops.local</strong> / <strong>user123</strong></li>";
echo "</ul>";

echo "<hr>";
echo "<h3>🚀 Next Steps:</h3>";
echo "<ul>";
echo "<li><a href='../stage-management-system/login.php' target='_blank'>Go to Login</a></li>";
echo "<li><a href='../stage-management-system/register.php' target='_blank'>Register New Account</a></li>";
echo "<li><a href='../stage-management-system/' target='_blank'>Access Dashboard</a></li>";
echo "</ul>";

echo "<hr>";
echo "<p style='color: #999; font-size: 11px;'>Setup file executed at: " . date('Y-m-d H:i:s') . "</p>";

$conn->close();
?>
