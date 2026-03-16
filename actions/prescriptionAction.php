<?php
use App\Controllers\PrescriptionController;
use App\Models\Prescription;

session_start();
require_once '../vendor/autoload.php';

$prescriptionObj = new PrescriptionController();
$pres = new Prescription();

$method = isset($_POST['_METHOD']) ? strtoupper($_POST['_METHOD']) : '';

switch ($method) {
    case 'CREATE':
        $customerId = $_POST['customerId'];
        $prescriptionObj->createPrescription($customerId);
        break;
    case 'ADD';
        $prescriptionId = $_POST['prescriptionId'];
        $batchId = $_POST['batchId'];
        $quantity = $_POST['quantity'];
        $customerId = $_POST['customerId'];
        $subtotal = $pres->fetchUnitPrice($batchId) * $quantity;
        $prescriptionObj->createPrescribeMed($prescriptionId, $batchId, $quantity, $subtotal, $customerId);
        break;
    case 'DELETE':
        $customerId = $_POST['toDeleteCustomerID'];
        $prescribedMedId = $_POST['toDeletePrescibedMed'];
        $prescriptionObj->deleteMed($prescribedMedId, $customerId);
        break;

    default:
        header("Location: 404.php");
        exit;
}
