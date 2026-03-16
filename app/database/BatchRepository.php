<?php
namespace App\Database;

use PDOException;
use PDO;

class BatchRepository extends Connection
{
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }

    protected function getBatches()
    {
        $sql = "SELECT b.*, medicine_name FROM batch b INNER JOIN medicine m ON b.medicine_id = m.medicine_id";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        //Don't need param since we use PDO::FETCH_ASSOC in the connection file
        $result = $stmt->fetchAll();
        return $result;
    }

    protected function createBatch($medicineId, $expiryDate, $quantity)
    {
        try {
            $sql = "INSERT INTO batch(medicine_id, expiry_date, quantity_recieved, quantity_remaining) VALUES(?, ?, ?, ?);";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$medicineId, $expiryDate, $quantity, $quantity]);
            // Return a success indicator or additional data if needed
            return ['success' => true, 'message' => 'Batch created successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error creating Batch: ' . $e->getMessage()];
        }
    }

    protected function deleteBatch($batchId)
    {
        try {
            $sql = "DELETE FROM batch WHERE batch_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$batchId]);
            // Return a success indicator or additional data if needed
            return ['success' => true, 'message' => 'Batch deleted successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error deleting Batch: ' . $e->getMessage()];
        }
    }

}