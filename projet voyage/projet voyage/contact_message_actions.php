<?php
session_start();
require_once 'db_config.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['email'])) {
    echo json_encode(['success' => false, 'message' => 'Non connectÃ©']);
    exit;
}

$action = $_POST['action'] ?? '';
$email = $_SESSION['email'];

switch ($action) {
    case 'delete_message':
        $message_id = intval($_POST['message_id'] ?? 0);
        
        // VÃ©rifier que le message appartient bien Ã  l'utilisateur
        $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ? AND email = ?");
        $stmt->bind_param("is", $message_id, $email);
        
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Message supprimÃ© avec succÃ¨s']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
        }
        $stmt->close();
        break;
        
    case 'update_message':
        $message_id = intval($_POST['message_id'] ?? 0);
        $new_message = trim($_POST['new_message'] ?? '');
        
        if (empty($new_message)) {
            echo json_encode(['success' => false, 'message' => 'Le message ne peut pas Ãªtre vide']);
            exit;
        }
        
        // VÃ©rifier que le message appartient bien Ã  l'utilisateur
        $stmt = $conn->prepare("UPDATE contact_messages SET message = ? WHERE id = ? AND email = ?");
        $stmt->bind_param("sis", $new_message, $message_id, $email);
        
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Message modifiÃ© avec succÃ¨s']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la modification ou aucun changement']);
        }
        $stmt->close();
        break;
        
    case 'get_message':
        $message_id = intval($_POST['message_id'] ?? 0);
        
        // RÃ©cupÃ©rer le message
        $stmt = $conn->prepare("SELECT id, message FROM contact_messages WHERE id = ? AND email = ?");
        $stmt->bind_param("is", $message_id, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            echo json_encode(['success' => true, 'message' => $row['message']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Message introuvable']);
        }
        $stmt->close();
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action inconnue']);
        break;
}

$conn->close();
?>
