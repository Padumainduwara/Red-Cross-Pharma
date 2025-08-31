<?php
include_once 'database.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_name = $_POST['patient-name'];
    $patient_age = isset($_POST['patient-age']) ? $_POST['patient-age'] : null;
    $contact_no = $_POST['contact-no'];
    $delivery_option = $_POST['delivery'];
    $message = isset($_POST['message']) ? $_POST['message'] : '';

    // File upload handling
    $target_dir = "uploads/";
    $prescription_file = $target_dir . basename($_FILES["prescription-file"]["name"]);
    $uploadOk = 1;

    // Check if file was uploaded without errors
    if ($_FILES["prescription-file"]["error"] == UPLOAD_ERR_OK) {
        // Attempt to move the uploaded file to its new location
        if (move_uploaded_file($_FILES["prescription-file"]["tmp_name"], $prescription_file)) {
            $stmt = $conn->prepare("INSERT INTO prescriptions (patient_name, patient_age, contact_no, delivery_option, prescription_file, message) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sissss", $patient_name, $patient_age, $contact_no, $delivery_option, $prescription_file, $message);

            if ($stmt->execute()) {
                echo "Prescription submitted successfully.";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    } else {
        echo "Error: " . $_FILES["prescription-file"]["error"];
    }
}

$conn->close();
?>
