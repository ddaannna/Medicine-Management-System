<?php
use App\Controllers\BatchController;

session_start();
require_once '../vendor/autoload.php';

$batchObj = new BatchController();

$method = isset($_POST['_METHOD']) ? strtoupper($_POST['_METHOD']) : '';

switch ($method) {
    case 'CREATE':
        $medicineId = $_POST['medicineId'];
        $expiryDate = $_POST['expiryDate'];
        $quantity = $_POST['quantity'];
        $batchObj->createBatch($medicineId, $expiryDate, $quantity);
        break;
    case 'DELETE':
        $batchId = $_POST['toDeleteBatchId'];
        $batchObj->deleteBatch($batchId);
        break;
    default:
        header("Location: 404.php");
        exit;
}
