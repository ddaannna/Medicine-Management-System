<?php
namespace App\Models;

use App\Database\CustomerRepository;


class Customer extends CustomerRepository
{

    public function fetchCustomers()
    {
        return $this->getCustomers();
    }

    public function addCustomer($customerName, $birthdate, $gender, $contact_number)
    {
        return $this->createCustomer($customerName, $birthdate, $gender, $contact_number);
    }

    public function editCustomer($customerId, $customerName, $birthdate, $gender, $contact_number)
    {
        return $this->updateCustomer($customerId, $customerName, $birthdate, $gender, $contact_number);
    }

    public function removeCustomer($customerId)
    {
        return $this->deleteCustomer($customerId);
    }

    public function fetchCustomerInfo($customerId)
    {
        return $this->getCustomerInfo($customerId);
    }
}