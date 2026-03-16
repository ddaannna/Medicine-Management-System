<?php
include "includes/header.inc.php";
include "includes/navbar.inc.php";
include "includes/sidebar.inc.php";

//Instantiating Object
use App\Models\Customer;

$customerObj = new Customer();

// Mmodals
include "modals/customer/create.inc.php";
include "modals/customer/update.inc.php";
include "modals/customer/delete.inc.php";
?>

<div class="container-fluid p-4">
    <div>
        <div class="col-md-12 grid-margin">
            <div class="col">
                <h2>Customers</h2>
                <hr>
            </div>
        </div>
    </div>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Customer Table</h4>
                <button class="createCustomer btn btn-inverse-warning fw-bold text-dark btn-icon-text">
                    <i class="ti-plus btn-icon-prepend"></i>Add New Customer</button>
                <br>
                <br>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="myTable">
                        <thead>
                            <tr>
                                <th hidden>
                                    ID
                                </th>
                                <th>
                                    Customer
                                </th>
                                <th>
                                    Birthdate
                                </th>
                                <th>
                                    Gender
                                </th>
                                <th>
                                    Contact
                                </th>
                                <th>
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $customers = $customerObj->fetchCustomers();
                            foreach ($customers as $customer):
                                ?>
                                <tr>
                                    <td hidden>
                                        <?= $customer['customer_id']; ?>
                                    </td>
                                    <td>
                                        <?= $customer['customer_name']; ?>
                                    </td>
                                    <td>
                                        <?= $customer['birthdate']; ?>
                                    </td>
                                    <td>
                                        <?= $customer['gender']; ?>
                                    <td>
                                        <?= $customer['contact_number']; ?>
                                    </td>
                                    <td style="max-width: 100px;">
                                        <button type="button" data-cus-id="<?= $customer['customer_id']; ?>"
                                            class="deleteCustomer btn btn-social-icon border-3 icon-bold btn-outline-danger"><i
                                                class="ti-trash"></i></button>
                                        <button type="button" data-cus-id="<?= $customer['customer_id']; ?>"
                                            data-cus-name="<?= $customer['customer_name']; ?>"
                                            data-cus-date="<?= $customer['birthdate']; ?>"
                                            data-cus-gen="<?= $customer['gender']; ?>"
                                            data-cus-num="<?= $customer['contact_number']; ?>"
                                            class="updateCustomer btn btn-social-icon border-3 icon-bold btn-outline-info"><i
                                                class="ti-pencil-alt"></i></button>
                                        <a href="_prescription.php?customerId=<?= $customer['customer_id']; ?>&customerName=<?= $customer['customer_name']; ?>"
                                            type="button" class="btn border-3 icon-bold btn-outline-success px-3">
                                            <i class="ti-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        //Script for addModal
        $("#createCustomer").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".createCustomer", function () {
            $("#createCustomer").modal("toggle");
        });

        $("#updateCustomer").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".updateCustomer", function () {
            var customerId = $(this).data('cus-id');
            var customerName = $(this).data('cus-name');
            var customerBirth = $(this).data('cus-date');
            var customerGender = $(this).data('cus-gen');
            var customerContact = $(this).data('cus-num');
            $("#updateCustomer").modal("toggle");
            $("#toUpdateCustomerId").val(customerId);
            $("#toUpdateCustomerName").val(customerName);
            $("#toUpdateBirthdate").val(customerBirth);
            $("#toUpdateGender").val(customerGender);
            $("#toUpdateContactNumber").val(customerContact);
        });

        $("#deleteCustomer").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".deleteCustomer", function () {
            var customerId = $(this).data('cus-id');
            $("#deleteCustomer").modal("toggle");
            $("#toDeleteCustomerId").val(customerId);
        });
    });
</script>
<?php
include "includes/footer.inc.php";
?>