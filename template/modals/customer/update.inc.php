<div class="modal fade" id="updateCustomer" tabindex="-1" role="dialog" aria-labelledby="updateCustomerModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title text-dark mt-3"><i class="ti-pencil-alt"></i> Update Customer</h3>
                        <button id="cancelButton" class="btn p-0" data-dismiss-modal="updateCustomer"><i
                                class="ti-close"></i></button>
                    </div>
                    <hr>
                    <form action="../actions/customerAction.php" method="POST">
                        <input type="hidden" name="_METHOD" value="UPDATE">
                        <input type="hidden" name="toUpdateCustomerId" id="toUpdateCustomerId">
                        <div class="row">
                            <div class="form-group col-7">
                                <label>Customer Name</label>
                                <input type="text" class="form-control" name="toUpdateCustomerName" id="toUpdateCustomerName" required>
                            </div>
                            <div class="form-group col-5">
                                <label>Birthdate</label>
                                <input type="date" class="form-control" name="toUpdateBirthdate" id="toUpdateBirthdate" required>
                            </div>
                            <div class="form-group col-5">
                                <label>Gender</label>
                                <select name="toUpdateGender" id="toUpdateGender" class="form-control" style="height: 45px;">
                                    <option selected disabled>Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="form-group col-7">
                                <label>Contact Number</label>
                                <input type="text" class="form-control" name="toUpdateContactNumber" id="toUpdateContactNumber" required>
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