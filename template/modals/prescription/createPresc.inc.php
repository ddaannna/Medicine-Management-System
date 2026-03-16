<div class="modal fade" id="createPrescription" tabindex="-1" role="dialog" aria-labelledby="createPrescriptionModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title text-dark mt-3"><i class="ti-trash"></i> Create Prescription</h3>
                        <button id="cancelButton" class="btn p-0" data-dismiss-modal="createPrescription"><i
                                class="ti-close"></i></button>
                    </div>
                    <hr>
                    <form action="../actions/prescriptionAction.php" method="POST">
                        <input type="hidden" name="_METHOD" value="CREATE">
                        <input type="hidden" name="customerId" value="<?php echo $customerId; ?>">
                        <div class="row">
                            <p>Do you want to <strong>create</strong> a prescription for this customer?</p>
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