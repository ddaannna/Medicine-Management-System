<?php
namespace App\Database;

use PDOException;
use PDO;

class PrescriptionRepository extends Connection
{
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }
    protected function ifHasPrescription($customerId)
    {
        $sql = "SELECT COUNT(*) AS prescription_count
                FROM prescription
                WHERE customer_id = ?";

        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$customerId]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if prescription_count is greater than 0
        return $result['prescription_count'];
    }

    protected function createPrescription($customerId)
    {
        try {
            $sql = "INSERT INTO prescription(customer_id) VALUES(?);";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$customerId]);
            // Return a success indicator or additional data if needed
            return ['success' => true, 'message' => 'Prescription created successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error creating Prescription: ' . $e->getMessage()];
        }
    }


    protected function getPrescription($customerId)
    {
        $sql = "SELECT * FROM prescription WHERE customer_id = ?;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$customerId]);
        //Don't need param since we use PDO::FETCH_ASSOC in the connection file
        $result = $stmt->fetch();
        return $result;
    }

    protected function getPrescribedMeds($prescriptionId)
    {
        $sql = "SELECT pm.*, medicine_name, unit_price 
                FROM prescribe_medicine pm 
                INNER JOIN batch b ON pm.batch_id = b.batch_id 
                INNER JOIN medicine m ON b.medicine_id = m.medicine_id 
                WHERE prescription_id = ?;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$prescriptionId]);
        //Don't need param since we use PDO::FETCH_ASSOC in the connection file
        $result = $stmt->fetchAll();
        return $result;
    }

    protected function getUnitPrice($batchId)
    {
        $sql = "SELECT unit_price FROM medicine m INNER JOIN batch b ON m.medicine_id = b.medicine_id WHERE batch_id = ?;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$batchId]);

        // Use fetchColumn to retrieve only the unit_price value
        $result = $stmt->fetchColumn();

        return $result;
    }


    protected function createPrescribeMed($prescriptionId, $batchId, $quantity, $subtotal)
    {
        try {
            $sql = "INSERT INTO prescribe_medicine(prescription_id, batch_id, quantity, sub_total) VALUES(?, ?, ?, ?)";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$prescriptionId, $batchId, $quantity, $subtotal]);
            // Return a success indicator or additional data if needed
            return ['success' => true, 'message' => 'Medicine added successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error adding Medicine: ' . $e->getMessage()];
        }
    }

    protected function getTotal($prescriptionId)
    {
        $sql = "SELECT SUM(sub_total) FROM `prescribe_medicine` WHERE prescription_id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$prescriptionId]);

        // Use fetchColumn to retrieve only the unit_price value
        $result = $stmt->fetchColumn();

        return $result;
    }

    protected function deleteMed($prescriptMedId)
    {
        try {
            $sql = "DELETE FROM prescribe_medicine WHERE prescribe_med_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$prescriptMedId]);
            // Return a success indicator or additional data if needed
            return ['success' => true, 'message' => 'Medicine remove successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error removing Medicine: ' . $e->getMessage()];
        }
    }

}