<?php
use App\Controllers\MedicineController;

session_start();
require_once '../vendor/autoload.php';

$medicineObj = new MedicineController;
$method = isset($_POST['_METHOD']) ? strtoupper($_POST['_METHOD']) : '';

switch ($method) {
    case 'CREATE':
        $medicineName = $_POST['medicineName'];
        $manufacturer = $_POST['manufacturer'];
        $categoryId = $_POST['categoryId'];
        $unitPrice = $_POST['unitPrice'];
        $medicineObj->createMedicine($medicineName, $manufacturer, $categoryId, $unitPrice);
        break;
    case 'UPDATE':
        $medicineId = $_POST['toUpdateMedicineId'];
        $medicineName = $_POST['toUpdateMedicineName'];
        $manufacturer = $_POST['toUpdateManufacturer'];
        $unitPrice = $_POST['toUpdateUnitPrice'];
        $medicineObj->updateMedicine($medicineId, $medicineName, $manufacturer, $unitPrice);
        break;
    case 'DELETE':
        $medicineId = $_POST['toDeleteMedicineId'];
        $medicineObj->deleteMedicine($medicineId);
        break;
    default:
        header("Location: 404.php");
        exit;
}
