<?php
namespace App\Models;

use App\Database\PrescriptionRepository;

class Prescription extends PrescriptionRepository
{

    public function checkIfHasPrescription($customerId)
    {
        return $this->ifHasPrescription($customerId);
    }

    public function addPprescription($customerId)
    {
        return $this->createPrescription($customerId);
    }

    public function fetchPrescription($customerId)
    {
        return $this->getPrescription($customerId);
    }

    public function fetchPrescribedMeds($prescriptionId)
    {
        return $this->getPrescribedMeds($prescriptionId);
    }

    public function addPrescribeMed($prescriptionId, $batchId, $quantity, $subtotal)
    {
        return $this->createPrescribeMed($prescriptionId, $batchId, $quantity, $subtotal);
    }

    public function fetchUnitPrice($batchId) {
        return $this->getUnitPrice($batchId);
    }

    public function fetchTotal($prescriptionId) {
        return $this->getTotal($prescriptionId);
    }

    public function removeMed($prescriptId) {
        return $this->deleteMed($prescriptId);
    }
}