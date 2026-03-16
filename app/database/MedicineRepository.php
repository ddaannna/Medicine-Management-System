<?php
namespace App\Database;

use PDOException;

class MedicineRepository extends Connection
{
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }

    protected function getMedicines()
    {
        $sql = "SELECT m.*, category_name FROM medicine m INNER JOIN category c ON m.category_id = c.category_id;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        //Don't need param since we use PDO::FETCH_ASSOC in the connection file
        $result = $stmt->fetchAll();
        return $result;
    }

    protected function createMedicine($medicineName, $manufacturer, $categoryId, $unitPrice)
    {
        try {
            $sql = "INSERT INTO medicine(medicine_name, manufacturer, category_id, unit_price) VALUES (?, ?, ?, ?)";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$medicineName, $manufacturer, $categoryId, $unitPrice]);
            // Return a success indicator or additional data if needed
            return ['success' => true, 'message' => 'Medicine created successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error creating Medicine: ' . $e->getMessage()];
        }
    }

    protected function updateMedicine($medicineId, $medicineName, $manufacturer, $unitPrice)
    {
        try {
            $sql = "UPDATE medicine SET medicine_name = ?, manufacturer = ?, unit_price = ? WHERE medicine_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$medicineName, $manufacturer, $unitPrice, $medicineId]);
            return ['success' => true, 'message' => 'Medicine update successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error updating Medicine: ' . $e->getMessage()];
        }
    }

    protected function deleteMedicine($medicineId)
    {
        try {
            $sql = "DELETE FROM medicine WHERE medicine_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$medicineId]);
            // Return a success indicator or additional data if needed
            return ['success' => true, 'message' => 'Medicine deleted successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error deleting Medicine: ' . $e->getMessage()];
        }
    }

    protected function getCategories()
    {
        $sql = "SELECT * FROM category";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        //Don't need param since we use PDO::FETCH_ASSOC in the connection file
        $result = $stmt->fetchAll();
        return $result;
    }
}