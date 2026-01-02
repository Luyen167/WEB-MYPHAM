<?php
// Test file to check if chat system is working
session_start();

echo "<h1>Chat System Test</h1>";

// Test 1: Check if extended_functions.php is loaded
echo "<h2>Test 1: Check Functions</h2>";
include_once __DIR__ . "/../../models/function.php";

if (function_exists('get_or_create_conversation')) {
    echo "✅ Function get_or_create_conversation exists<br>";
} else {
    echo "❌ Function get_or_create_conversation NOT found<br>";
}

if (function_exists('send_chat_message')) {
    echo "✅ Function send_chat_message exists<br>";
} else {
    echo "❌ Function send_chat_message NOT found<br>";
}

// Test 2: Check database connection
echo "<h2>Test 2: Database Connection</h2>";
if (isset($post)) {
    echo "✅ Database connection exists<br>";
    
    // Test 3: Check if tables exist
    echo "<h2>Test 3: Check Tables</h2>";
    
    $tables = ['chat_conversations', 'chat_messages', 'customer_feedback', 'pages_content'];
    
    foreach ($tables as $table) {
        $sql = "SHOW TABLES LIKE '$table'";
        $result = $post->select($sql);
        
        if (!empty($result)) {
            echo "✅ Table '$table' exists<br>";
        } else {
            echo "❌ Table '$table' NOT found - <strong>Please import migration_chat_support.sql</strong><br>";
        }
    }
} else {
    echo "❌ Database connection NOT found<br>";
}

// Test 4: Test creating a conversation
echo "<h2>Test 4: Test Create Conversation</h2>";
try {
    $test_conv = get_or_create_conversation(null, session_id(), 'Test User', 'test@example.com');
    if ($test_conv) {
        echo "✅ Successfully created test conversation<br>";
        echo "Conversation ID: " . $test_conv['id_conversation'] . "<br>";
    } else {
        echo "❌ Failed to create conversation<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<p><strong>If all tests pass (✅), chat should work!</strong></p>";
echo "<p><a href='../user.php'>← Back to website</a></p>";
?>
