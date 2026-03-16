<?php
namespace App\Database;
use PDOException;

class CustomerRepository extends Connection {
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }

    protected function getCustomers()
    {
        $sql = "SELECT * FROM customer";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        //Don't need param since we use PDO::FETCH_ASSOC in the connection file
        $result = $stmt->fetchAll();
        return $result;
    }

    protected function createCustomer($customerName, $birthdate, $gender, $contactNumber)
    {
        try {
            $sql = "INSERT INTO customer(customer_name, birthdate, gender, contact_number) VALUES (?, ?, ?, ?)";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$customerName, $birthdate, $gender, $contactNumber]);
            // Return a success indicator or additional data if needed
            return ['success' => true, 'message' => 'Customer created successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error creating Customer: ' . $e->getMessage()];
        }
    }

    protected function updateCustomer($customerId, $customerName, $birthdate, $gender, $contactNumber)
    {
        try {
            $sql = "UPDATE customer SET customer_name = ?, birthdate = ?, gender = ?, contact_number = ? WHERE customer_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$customerName, $birthdate, $gender, $contactNumber, $customerId]);
            return ['success' => true, 'message' => 'Customer update successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error updating Customer: ' . $e->getMessage()];
        }
    }

    protected function deleteCustomer($customerId)
    {
        try {
            $sql = "DELETE FROM customer WHERE customer_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$customerId]);
            // Return a success indicator or additional data if needed
            return ['success' => true, 'message' => 'Customer deleted successfully'];
        } catch (PDOException $e) {
            // Return an error indicator or additional error information if needed
            return ['success' => false, 'message' => 'Error deleting Customer: ' . $e->getMessage()];
        }
    }

    protected function getCustomerInfo($customerId)
    {
        $sql = "SELECT * FROM customer WHERE customer_id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$customerId]);
        //Don't need param since we use PDO::FETCH_ASSOC in the connection file
        $result = $stmt->fetch();
        return $result;
    }
}