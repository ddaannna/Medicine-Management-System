<?php
namespace App\Models;

use App\Database\BatchRepository;

class Batch extends BatchRepository
{

    public function fetchBatches()
    {
        return $this->getBatches();
    }

    public function addBatch($medicineId, $expiryDate, $quantity) {
        return $this->createBatch($medicineId, $expiryDate, $quantity);
    }

    public function removeBatch($batchId) {
        return $this->deleteBatch($batchId);
    }

}