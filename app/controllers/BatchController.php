<?php
namespace App\Controllers;
use App\Models\Batch;
use App\Session\Session;

class BatchController
{
    private $batch;
    private $url = "../template/_stocks.php";

    public function __construct()
    {
        $this->batch = new Batch();
    }

    public function createBatch($medicineId, $expiryDate, $quantity)
    {
        $result = $this->batch->addBatch($medicineId, $expiryDate, $quantity);
        // Use the message directly from the result array
        Session::setMessage($result['message']);
        Session::redirect($this->url);
    }
    
    public function deleteBatch($batchId)
    {
        $result = $this->batch->removeBatch($batchId);
    
        Session::setMessage($result['message']);
        Session::redirect($this->url);
    }
    

}