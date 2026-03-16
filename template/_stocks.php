<?php
use App\Models\Batch;
use App\Models\Medicine;

include "includes/header.inc.php";
include "includes/navbar.inc.php";
include "includes/sidebar.inc.php";
// Instantiate Object
$medicineObj = new Medicine();
$batchObj = new Batch();
// Modals
include "modals/stocks/create.inc.php";
include "modals/stocks/delete.inc.php";
?>

<div class="container-fluid p-4">
    <div>
        <div class="col-md-12 grid-margin">
            <div class="col">
                <h2>Medicine Stocks</h2>
                <hr>
            </div>
        </div>
    </div>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Medicine Batch Table</h4>
                <button class="createBatch btn btn-inverse-warning fw-bold text-dark btn-icon-text">
                    <i class="ti-plus btn-icon-prepend"></i>Add New Medicine Batch</button>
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
                                    Medicine Name
                                </th>
                                <th>
                                    Batch Date
                                </th>
                                <th>
                                    Exprity Date
                                </th>
                                <th>
                                    Quantity Recieved
                                </th>
                                <th>
                                    Quantity Remaining
                                </th>
                                <th>
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $batches = $batchObj->fetchBatches();
                            foreach ($batches as $batch):
                                ?>
                                <tr>
                                    <td hidden>
                                        <?= $batch["batch_id"]; ?>
                                    </td>
                                    <td>
                                        <?= $batch["medicine_name"]; ?>
                                    </td>
                                    <td>
                                        <?= $batch["batch_date"]; ?>
                                    </td>
                                    <td>
                                        <?= $batch["expiry_date"]; ?>
                                    </td>
                                    <td>
                                        <?= $batch["quantity_recieved"]; ?>
                                    </td>
                                    <td>
                                        <?= $batch["quantity_remaining"]; ?>
                                    </td>
                                    <td>
                                        <button type="button" data-bat-id="<?= $batch["batch_id"]; ?>"
                                        data-qty-rec="<?= $batch["quantity_recieved"]; ?>"
                                        data-qty-rem="<?= $batch["quantity_remaining"]; ?>"
                                            class="deleteBatch btn btn-social-icon border-3 icon-bold btn-outline-danger"><i
                                                class="ti-trash"></i></button>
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
        $("#createBatch").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".createBatch", function () {
            $("#createBatch").modal("toggle");
        });

        $(".deleteBatch").on("click", function () {
            var quantityReceived = parseInt($(this).data('qty-rec'));
            var quantityRemaining = parseInt($(this).data('qty-rem'));

            if (quantityReceived != quantityRemaining) {
                alert("Deletion is not allowed.");
            } else {
                // Continue with the deletion logic here
                var batchId = $(this).data('bat-id');
                $("#deleteBatch").modal("toggle");
                $("#toDeleteBatchId").val(batchId);
            }
        });
    });
</script>
<?php
include "includes/footer.inc.php";
?>