<?php
namespace App\Controllers;

use App\Models\Medicine;
use App\Session\Session;

class MedicineController
{
    private $medicine;
    private $url = "../template/_medicine.php";

    public function __construct()
    {
        $this->medicine = new Medicine();
    }

    public function createMedicine($medicineName, $manufacturer, $categoryId, $unitPrice)
    {
        $result = $this->medicine->addMedicine($medicineName, $manufacturer, $categoryId, $unitPrice);
        // Use the message directly from the result array
        Session::setMessage($result['message']);
        Session::redirect($this->url);
    }

    public function deleteMedicine($medicineId)
    {
        $result = $this->medicine->removeMedicine($medicineId);
        // Use the message directly from the result array
        Session::setMessage($result['message']);
        Session::redirect($this->url);
    }

    public function updateMedicine($medicineId, $medicineName, $manufacturer, $unitPrice)
    {
        $result = $this->medicine->editMedicine($medicineId, $medicineName, $manufacturer, $unitPrice);
        // Use the message directly from the result array
        Session::setMessage($result['message']);
        Session::redirect($this->url);
    }
}