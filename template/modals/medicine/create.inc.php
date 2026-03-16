<div class="modal fade" id="createMedicine" tabindex="-1" role="dialog" aria-labelledby="createMedicineModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title text-dark mt-3"><i class="ti-plus"></i> Add New Medicine</h3>
                        <button id="cancelButton" class="btn p-0" data-dismiss-modal="createMedicine"><i
                                class="ti-close"></i></button>
                    </div>
                    <hr>
                    <form action="../actions/medicineAction.php" method="POST">
                        <input type="hidden" name="_METHOD" value="CREATE">
                        <div class="row">
                            <div class="form-group col-7">
                                <label>Medicine Name</label>
                                <input type="text" class="form-control" name="medicineName" placeholder="Medicine Name" required>
                            </div>
                            <div class="form-group col-5">
                                <label>Manufacturer</label>
                                <input type="text" class="form-control" name="manufacturer" placeholder="Manufacturer" required>
                            </div>
                            <div class="form-group col-7">
                                <label>Category</label>
                                <select name="categoryId" class="form-control" style="height: 45px;">
                                    <option selected disabled>Select Category</option>
                                    <?php
                                    $categories = $medicineObj->fecthCategories();
                                    foreach ($categories as $category): ?>
                                        <option value="<?= $category["category_id"]; ?>" class="form-control">
                                            <?= $category["category_name"]; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-5">
                                <label>Unit Price</label>
                                <input type="number" class="form-control" name="unitPrice" placeholder="Price" required>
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