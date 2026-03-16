<?php
namespace App\Controllers;

use App\Models\Customer;
use App\Session\Session;

class CustomerController
{
    private $customer;
    private $url = "../template/_customer.php";

    public function __construct()
    {
        $this->customer = new Customer();
    }

    public function createCustomer($customerName, $birthdate, $gender, $contact_number)
    {
        $result = $this->customer->addCustomer($customerName, $birthdate, $gender, $contact_number);
        // Use the message directly from the result array
        Session::setMessage($result['message']);
        Session::redirect($this->url);
    }

    public function deleteCustomer($customerId)
    {
        $result = $this->customer->removeCustomer($customerId);
        // Use the message directly from the result array
        Session::setMessage($result['message']);
        Session::redirect($this->url);
    }

    public function updateCustomer($customerId, $customerName, $birthdate, $gender, $contact_number)
    {
        $result = $this->customer->editCustomer($customerId, $customerName, $birthdate, $gender, $contact_number);
        // Use the message directly from the result array
        Session::setMessage($result['message']);
        Session::redirect($this->url);
    }
}