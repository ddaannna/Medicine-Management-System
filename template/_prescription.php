<?php
use App\Models\Batch;
use App\Models\Customer;
use App\Models\Prescription;

$customerId = $_GET['customerId'];

include "includes/header.inc.php";
include "includes/navbar.inc.php";
include "includes/sidebar.inc.php";

// Instantiating Object
$prescriptionObj = new Prescription();
$customerObj = new Customer();
$batchObj = new Batch();

$customerInfo = $customerObj->fetchCustomerInfo($customerId);
$presciptionInfo = $prescriptionObj->fetchPrescription($customerId);
// Modals
include "modals/prescription/createPresc.inc.php";
include "modals/prescription/deleteMeds.inc.php";
include "modals/prescription/createMeds.inc.php";
?>

<div class="container-fluid p-4">
    <div>
        <div class="col-md-12 grid-margin">
            <div class="col">
                <h2>
                    <?php echo $customerInfo['customer_name'] . "'s Med"; ?>
                </h2>
                <hr>
            </div>
        </div>
    </div>
    <?php if ($prescriptionObj->checkIfHasPrescription($customerId)): ?>
        <div class="row align-items-start">
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="text-secondary">PRESCRIPTION INFORMATION</h4>
                        <hr>
                        <h4 class="card-title">Name:
                            <?= $customerInfo["customer_name"]; ?>
                        </h4>
                        <h4 class="card-title">Birthdate:
                            <?= $customerInfo["birthdate"]; ?>
                        </h4>
                        <h4 class="card-title">Gender:
                            <?= $customerInfo["gender"]; ?>
                        </h4>
                        <h4 class="card-title">Contact Number:
                            <?= $customerInfo["contact_number"]; ?>
                        </h4>
                        <h4 class="card-title">Prescribed Date:
                            <?= $presciptionInfo["prescription_date"]; ?>
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-8 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Prescribed Medicines</h4>
                        <button class="addMeds btn btn-inverse-warning fw-bold text-dark btn-icon-text">
                            <i class="ti-plus btn-icon-prepend"></i>Prescribe New Medicine</button>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Medicine</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $prescribedMeds = $prescriptionObj->fetchPrescribedMeds($presciptionInfo['prescription_id']);
                                    foreach ($prescribedMeds as $meds):
                                        ?>
                                        <tr class="deletePrescribedMed" data-med-id="<?= $meds['prescribe_med_id']; ?>">
                                            <td>
                                                <?= $meds['medicine_name']; ?>
                                            </td>
                                            <td>
                                                <?= $meds['quantity']; ?>
                                            </td>
                                            <td>
                                                <?= $meds['unit_price']; ?>
                                            </td>
                                            <td>
                                                <?= $meds['sub_total']; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <div class="col-12 mt-4 text-end">
                                <h6>Total: <strong>P
                                        <?php $total = $prescriptionObj->fetchTotal($presciptionInfo['prescription_id']);
                                        echo $total; ?>
                                    </strong></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="d-flex mt-4">
            <button type="button" class="createPrescription btn btn-social-icon-text btn-youtube btn-lg fw-bold"><i
                    class="ti-archive"></i>CREATE PRESCRIPTION</button>
        </div>
    <?php endif; ?>
</div>
<script>
    $(document).ready(function () {
        //Script for addModal
        $("#createPrescription").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".createPrescription", function () {
            $("#createPrescription").modal("toggle");
        });

        $("#addMeds").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".addMeds", function () {
            $("#addMeds").modal("toggle");
        });


        $("#deletePrescribedMed").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".deletePrescribedMed", function () {
            var prescibedMed = $(this).data('med-id');
            $("#deletePrescribedMed").modal("toggle");
            $("#toDeletePrescibedMed").val(prescibedMed);
        });
    });
</script>
<?php
include "includes/footer.inc.php";
?>