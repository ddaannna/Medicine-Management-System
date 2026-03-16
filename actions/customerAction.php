<?php
use App\Controllers\CustomerController;

session_start();
require_once '../vendor/autoload.php';

$customerObj = new CustomerController();
$method = isset($_POST['_METHOD']) ? strtoupper($_POST['_METHOD']) : '';

switch ($method) {
    case 'CREATE':
        $customerName = $_POST['customerName'];
        $birthdate = $_POST['birthdate'];
        $gender = $_POST['gender'];
        $contactNumber = $_POST['contactNumber'];
        $customerObj->createCustomer($customerName, $birthdate, $gender, $contactNumber);
        break;
    case 'UPDATE':
        $customerId = $_POST['toUpdateCustomerId'];
        $customerName = $_POST['toUpdateCustomerName'];
        $birthdate = $_POST['toUpdateBirthdate'];
        $gender = $_POST['toUpdateGender'];
        $contactNumber = $_POST['toUpdateContactNumber'];
        $customerObj->updateCustomer($customerId, $customerName, $birthdate, $gender, $contactNumber);
        break;
    case 'DELETE':
        $customerId = $_POST['toDeleteCustomerId'];
        $customerObj->deleteCustomer($customerId);
        break;
    default:
        header("Location: 404.php");
        exit;
}
