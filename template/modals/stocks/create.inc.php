<div class="modal fade" id="createBatch" tabindex="-1" role="dialog" aria-labelledby="createBatchModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title text-dark mt-3"><i class="ti-plus"></i> Add New Medicine Batch</h3>
                        <button id="cancelButton" class="btn p-0" data-dismiss-modal="createBatch"><i
                                class="ti-close"></i></button>
                    </div>
                    <hr>
                    <form action="../actions/batchAction.php" method="POST">
                        <input type="hidden" name="_METHOD" value="CREATE">
                        <div class="row">
                            <div class="form-group col-12">
                                <label>Select Medicine</label>
                                <select name="medicineId" class="form-control" style="height: 45px;">
                                    <option selected disabled>Select a Medicine</option>
                                    <?php
                                    $medicines = $medicineObj->fetchMedicines();
                                    foreach($medicines as $medicine):
                                    ?>
                                    <option value="<?= $medicine["medicine_id"]; ?>"><?= $medicine["medicine_name"]; ?></option>
                                    <?php
                                    endforeach;
                                    ?>
                                </select>
                            </div>
                            <div class="form-group col-7">
                                <label>Expiry Date</label>
                                <input type="date" class="form-control" name="expiryDate" placeholder="Expiry Date"
                                    required>
                            </div>
                            <div class="form-group col-5">
                                <label>Quantity</label>
                                <input type="number" class="form-control" name="quantity" placeholder="Quantity" required>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>