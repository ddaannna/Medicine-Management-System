<div class="modal fade" id="deleteMedicine" tabindex="-1" role="dialog" aria-labelledby="deleteMedicineModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title text-dark mt-3"><i class="ti-trash"></i> Delete Medicine</h3>
                        <button id="cancelButton" class="btn p-0" data-dismiss-modal="deleteMedicine"><i
                                class="ti-close"></i></button>
                    </div>
                    <hr>
                    <form action="../actions/medicineAction.php" method="POST">
                        <input type="hidden" name="_METHOD" value="DELETE">
                        <input type="hidden" name="toDeleteMedicineId" id="toDeleteMedicineId">
                        <div class="row">
                            <p>Are you sure you want to <strong>delete</strong> this medicine?</p>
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