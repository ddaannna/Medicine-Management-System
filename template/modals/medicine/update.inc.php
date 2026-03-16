<div class="modal fade" id="updateMedicine" tabindex="-1" role="dialog" aria-labelledby="updateMedicineModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title text-dark mt-3"><i class="ti-pencil-alt"></i> Update Medicine</h3>
                        <button id="cancelButton" class="btn p-0" data-dismiss-modal="updateMedicine"><i class="ti-close"></i></button>
                    </div>
                    <hr>
                    <form action="../actions/medicineAction.php" method="POST">
                        <input type="hidden" name="_METHOD" value="UPDATE">
                        <input type="hidden" name="toUpdateMedicineId" id="toUpdateMedicineId">
                        <div class="row">
                            <div class="form-group col-7">
                                <label>Medicine Name</label>
                                <input type="text" class="form-control" name="toUpdateMedicineName"
                                    id="toUpdateMedicineName" placeholder="Medicine Name">
                            </div>
                            <div class="form-group col-5">
                                <label>Manufacturer</label>
                                <input type="text" class="form-control" name="toUpdateManufacturer"
                                    id="toUpdateManufacturer" placeholder="Manufacturer">
                            </div>
                            <div class="form-group col-5">
                                <label>Unit Price</label>
                                <input type="number" class="form-control" name="toUpdateUnitPrice"
                                    id="toUpdateUnitPrice" placeholder="Price">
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