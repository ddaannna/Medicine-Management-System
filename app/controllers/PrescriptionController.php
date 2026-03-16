<?php
namespace App\Controllers;
use App\Models\Prescription;
use App\Session\Session;

class PrescriptionController
{
    private $prescription;
    private $url = "../template/_prescription.php";

    public function __construct()
    {
        $this->prescription = new Prescription();
    }

    public function createPrescription($customerId)
    {
        $result = $this->prescription->addPprescription($customerId);
        // Use the message directly from the result array
        Session::setMessage($result['message']);
        Session::redirect($this->url . "?customerId=$customerId");
    }
    
    public function createPrescribeMed($prescriptionId, $batchId, $quantity, $subtotal, $customerId) {
        $result = $this->prescription->addPrescribeMed($prescriptionId, $batchId, $quantity, $subtotal);
        // Use the message directly from the result array
        Session::setMessage($result['message']);
        Session::redirect($this->url . "?customerId=$customerId");
    }

    public function deleteMed($prescribedMedId, $customerId) {
        $result = $this->prescription->removeMed($prescribedMedId);
        Session::setMessage($result['message']);
        Session::redirect($this->url . "?customerId=$customerId");
    }
}