<?php
include "includes/header.inc.php";
include "includes/navbar.inc.php";
include "includes/sidebar.inc.php";

//Instantiating Object
use App\Models\Medicine;

$medicineObj = new Medicine();

//Modals
include "modals/medicine/create.inc.php";
include "modals/medicine/delete.inc.php";
include "modals/medicine/update.inc.php";
?>
<div class="container-fluid p-4">
    <div>
        <div class="col-md-12 grid-margin">
            <div class="col">
                <h2>Medicine</h2>
                <hr>
            </div>
        </div>
    </div>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Medicine Table</h4>
                <button class="createMedicine btn btn-inverse-warning fw-bold text-dark btn-icon-text">
                    <i class="ti-plus btn-icon-prepend"></i>Add New Medicine</button>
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
                                    Medicine
                                </th>
                                <th style="max-width: 50px;">
                                    Manufacturer
                                </th>
                                <th>
                                    Category
                                </th>
                                <th>
                                    Stocks
                                </th>
                                <th style="max-width: 40px;">
                                    Unit Price
                                </th>
                                <th>
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $medicines = $medicineObj->fetchMedicines();
                            foreach ($medicines as $medicine):
                                ?>
                                <tr>
                                    <td hidden>
                                        <?= $medicine['medicine_id']; ?>
                                    </td>
                                    <td>
                                        <?= $medicine['medicine_name']; ?>
                                    </td>
                                    <td>
                                        <?= $medicine['manufacturer']; ?>
                                    </td>
                                    <td>
                                        <?= $medicine['category_name']; ?>
                                    </td>
                                    <td>
                                        <?= $medicine['stock_quantity']; ?>
                                    </td>
                                    <td>
                                        <?= $medicine['unit_price']; ?>
                                    </td>
                                    <td style="max-width: 100px;">
                                        <button type="button" data-med-id="<?= $medicine['medicine_id']; ?>"
                                            class="deleteMedicine btn btn-social-icon border-3 icon-bold btn-outline-danger"><i
                                                class="ti-trash"></i></button>
                                        <button type="button" data-med-id="<?= $medicine['medicine_id']; ?>"
                                            data-med-name="<?= $medicine['category_name']; ?>"
                                            data-med-manu="<?= $medicine['manufacturer']; ?>"
                                            data-med-price="<?= $medicine['unit_price']; ?>"
                                            class="updateMedicine btn btn-social-icon border-3 icon-bold btn-outline-info"><i
                                                class="ti-pencil-alt"></i></button>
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
        $("#createMedicine").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".createMedicine", function () {
            $("#createMedicine").modal("toggle");
        });
        
        $("#updateMedicine").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".updateMedicine", function () {
            var medicineId = $(this).data('med-id');
            var medicineName = $(this).data('med-name');
            var medicineManu = $(this).data('med-manu');
            var medicinePrice = $(this).data('med-price');
            $("#updateMedicine").modal("toggle");
            $("#toUpdateMedicineId").val(medicineId);
            $("#toUpdateMedicineName").val(medicineName);
            $("#toUpdateManufacturer").val(medicineManu);
            $("#toUpdateUnitPrice").val(medicinePrice);
        });
        
        $("#deleteMedicine").modal({
            show: false,
            backdrop: "static",
            keyboard: false,
        });

        $(document).on("click", ".deleteMedicine", function () {
            var medicineId = $(this).data('med-id');
            $("#deleteMedicine").modal("toggle");
            $("#toDeleteMedicineId").val(medicineId);
        });
    });
</script>
<?php
include "includes/footer.inc.php";
?>