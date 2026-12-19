<?php
/**
 * Create Appointment API
 * Handles new appointment bookings from public website
 */

require_once '../../config/database.php';
require_once '../../config/config.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate required fields
$required = ['patient_name', 'patient_email', 'patient_phone', 'preferred_date', 'preferred_time'];
foreach ($required as $field) {
    if (!isset($input[$field]) || empty($input[$field])) {
        jsonResponse(['success' => false, 'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required'], 400);
    }
}

// Validate email
if (!isValidEmail($input['patient_email'])) {
    jsonResponse(['success' => false, 'message' => 'Invalid email address'], 400);
}

// Validate phone
if (!isValidPhone($input['patient_phone'])) {
    jsonResponse(['success' => false, 'message' => 'Invalid phone number'], 400);
}

try {
    // Sanitize inputs
    $patientName = sanitize($input['patient_name']);
    $patientEmail = sanitize($input['patient_email']);
    $patientPhone = sanitize($input['patient_phone']);
    $preferredDate = sanitize($input['preferred_date']);
    $preferredTime = sanitize($input['preferred_time']);
    $serviceId = isset($input['service_id']) ? (int)$input['service_id'] : null;
    $message = isset($input['message']) ? sanitize($input['message']) : '';
    
    // Validate date is in the future
    $appointmentDateTime = strtotime($preferredDate . ' ' . $preferredTime);
    if ($appointmentDateTime < time()) {
        jsonResponse(['success' => false, 'message' => 'Appointment date must be in the future'], 400);
    }
    
    // Check if slot is available
    $dayOfWeek = date('w', strtotime($preferredDate));
    $availability = getRow($pdo, "
        SELECT * FROM availability 
        WHERE day_of_week = ? AND is_active = 1 
        AND ? BETWEEN start_time AND end_time
    ", [$dayOfWeek, $preferredTime]);
    
    if (!$availability) {
        jsonResponse(['success' => false, 'message' => 'Selected time slot is not available'], 400);
    }
    
    // Check for existing appointments at the same time
    $existing = getRow($pdo, "
        SELECT COUNT(*) as count FROM appointments 
        WHERE preferred_date = ? AND preferred_time = ? 
        AND status IN ('pending', 'confirmed')
    ", [$preferredDate, $preferredTime]);
    
    if ($existing['count'] >= $availability['max_appointments']) {
        jsonResponse(['success' => false, 'message' => 'This time slot is fully booked'], 400);
    }
    
    // Insert appointment
    $sql = "INSERT INTO appointments 
            (patient_name, patient_email, patient_phone, preferred_date, preferred_time, service_id, message, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $appointmentId = insertAndGetId($pdo, $sql, [
        $patientName,
        $patientEmail,
        $patientPhone,
        $preferredDate,
        $preferredTime,
        $serviceId,
        $message
    ]);
    
    // TODO: Send confirmation email
    
    jsonResponse([
        'success' => true,
        'message' => 'Appointment booked successfully! We will contact you soon to confirm.',
        'appointment_id' => $appointmentId
    ]);
    
} catch (Exception $e) {
    error_log("Create appointment error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to book appointment. Please try again.'], 500);
}
?>
