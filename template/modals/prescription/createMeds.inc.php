<div class="modal fade" id="addMeds" tabindex="-1" role="dialog" aria-labelledby="addMedsModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title text-dark mt-3"><i class="ti-plus"></i> Add New Medicine</h3>
                        <button id="cancelButton" class="btn p-0" data-dismiss-modal="addMeds"><i
                                class="ti-close"></i></button>
                    </div>
                    <hr>
                    <form action="../actions/prescriptionAction.php" method="POST">
                        <input type="hidden" name="_METHOD" value="ADD">
                        <div class="row">
                            <input type="hidden" name="prescriptionId"
                                value="<?= $presciptionInfo['prescription_id']; ?>">
                            <input type="hidden" name="customerId" value="<?php echo $customerId; ?>">
                            <div class="form-group col-8">
                                <label>Select Medicine</label>
                                <select name="batchId" class="form-control" style="height: 45px;">
                                    <option selected disabled>Select Category</option>
                                    <?php
                                    $batches = $batchObj->fetchBatches();
                                    foreach ($batches as $batch): ?>
                                        <option value="<?= $batch["batch_id"]; ?>" class="form-control">
                                            <?= $batch["medicine_name"]; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-4">
                                <label>Quantity</label>
                                <input type="number" class="form-control" name="quantity" placeholder="Quantity"
                                    required>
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