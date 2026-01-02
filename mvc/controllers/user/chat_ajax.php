<?php
// AJAX handler for live chat
// session_start(); // Already started in database.php

include_once $_SERVER['DOCUMENT_ROOT'] . "/A/btlphp/Thoitrang/mvc/models/function.php";

header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';

// Get user info
$user_id = isset($_COOKIE['id_user']) ? $_COOKIE['id_user'] : null;
$session_id = session_id();

switch ($action) {
    case 'start_conversation':
        $name = isset($_POST['name']) ? $_POST['name'] : 'Khách';
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        
        $conversation = get_or_create_conversation($user_id, $session_id, $name, $email);
        
        echo json_encode([
            'success' => true,
            'conversation_id' => $conversation['id_conversation']
        ]);
        break;
        
    case 'send_message':
        $conversation_id = isset($_POST['conversation_id']) ? intval($_POST['conversation_id']) : 0;
        $message = isset($_POST['message']) ? trim($_POST['message']) : '';
        
        if ($conversation_id && $message) {
            $result = send_chat_message($conversation_id, 'customer', $user_id, $message);
            echo json_encode($result);
        } else {
            echo json_encode(['success' => false, 'message' => 'Thiếu thông tin']);
        }
        break;
        
    case 'get_messages':
        $conversation_id = isset($_GET['conversation_id']) ? intval($_GET['conversation_id']) : 0;
        $last_message_id = isset($_GET['last_message_id']) ? intval($_GET['last_message_id']) : 0;
        
        if ($conversation_id) {
            $messages = get_chat_messages($conversation_id, $last_message_id);
            
            // Mark admin messages as read
            mark_messages_read($conversation_id, 'customer');
            
            echo json_encode([
                'success' => true,
                'messages' => $messages
            ]);
        } else {
            echo json_encode(['success' => false, 'messages' => []]);
        }
        break;
        
    case 'get_unread_count':
        $count = get_unread_count($user_id, $session_id);
        echo json_encode([
            'success' => true,
            'count' => $count
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
