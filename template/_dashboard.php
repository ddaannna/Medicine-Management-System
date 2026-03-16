<?php
use App\Models\Medicine;
include "includes/header.inc.php";
include "includes/navbar.inc.php";
include "includes/sidebar.inc.php";

$medicineObj = new Medicine();

$categories = $medicineObj->fecthCategories();
?>

<div class="container-fluid p-4">
    <div>
        <div class="col-md-12 grid-margin">
            <div class="col">
                <h2>Dashboard</h2>
                <hr>
            </div>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 ">
        <div class="col mb-2 mx-auto">
            <div class="card">
                <div class="card-body">
                    <p class="card-title text-md-center text-xl-left">Sales</p>
                    <div
                        class="d-flex flex-wrap justify-content-between justify-content-md-center justify-content-xl-between align-items-center">
                        <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">34040</h3>
                        <i class="ti-calendar icon-md text-muted mb-0 mb-md-3 mb-xl-0"></i>
                    </div>
                    <p class="mb-0 mt-2 text-danger">0.12% <span class="text-black ms-1"><small>(30
                                days)</small></span></p>
                </div>
            </div>
        </div>
        <div class="col mb-2 mx-auto">
            <div class="card">
                <div class="card-body">
                    <p class="card-title text-md-center text-xl-left">Revenue</p>
                    <div
                        class="d-flex flex-wrap justify-content-between justify-content-md-center justify-content-xl-between align-items-center">
                        <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">47033</h3>
                        <i class="ti-user icon-md text-muted mb-0 mb-md-3 mb-xl-0"></i>
                    </div>
                    <p class="mb-0 mt-2 text-danger">0.47% <span class="text-black ms-1"><small>(30
                                days)</small></span></p>
                </div>
            </div>
        </div>
        <div class="col mb-2 mx-auto">
            <div class="card">
                <div class="card-body">
                    <p class="card-title text-md-center text-xl-left">Medicines</p>
                    <div
                        class="d-flex flex-wrap justify-content-between justify-content-md-center justify-content-xl-between align-items-center">
                        <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">40016</h3>
                        <i class="ti-agenda icon-md text-muted mb-0 mb-md-3 mb-xl-0"></i>
                    </div>
                    <p class="mb-0 mt-2 text-success">64.00%<span class="text-black ms-1"><small>(30
                                days)</small></span></p>
                </div>
            </div>
        </div>
        <div class="col mb-2 mx-auto">
            <div class="card">
                <div class="card-body">
                    <p class="card-title text-md-center text-xl-left">Returns</p>
                    <div
                        class="d-flex flex-wrap justify-content-between justify-content-md-center justify-content-xl-between align-items-center">
                        <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">61344</h3>
                        <i class="ti-layers-alt icon-md text-muted mb-0 mb-md-3 mb-xl-0"></i>
                    </div>
                    <p class="mb-0 mt-2 text-success">23.00%<span class="text-black ms-1"><small>(30
                                days)</small></span></p>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card position-relative">
                <div class="card-body">
                    <p class="card-title">Detailed Reports</p>
                    <div class="row">
                        <div class="col-md-12 col-xl-3 d-flex flex-column justify-content-center">
                            <div class="ml-xl-4">
                                <h1>33500</h1>
                                <h3 class="font-weight-light mb-xl-4">Sales</h3>
                                <p class="text-muted mb-2 mb-xl-0">Lorem, ipsum dolor sit amet consectetur adipisicing
                                    elit. Esse distinctio nisi mollitia pariatur ullam reprehenderit blanditiis,
                                    nesciunt sit inventore excepturi!
                                </p>
                            </div>
                        </div>
                        <div class="col-md-12 col-xl-9 p-4">
                            <div class="row">
                                <div class="col-md-6 mt-3 col-xl-5">
                                    <canvas id="north-america-chart"></canvas>
                                    <div id="north-america-legend"></div>
                                </div>
                                <div class="col-md-6 col-xl-7 mt-2">
                                    <div class="table-responsive mb-3 mb-md-0">
                                        <table class="table table-borderless report-table">
                                            <?php foreach ($categories as $category): ?>
                                            <tr>
                                                <td class="text-muted"><?= $category['category_name']; ?></td>
                                                <td class="w-100 px-0">
                                                    <div class="progress progress-md mx-4">
                                                        <div class="progress-bar bg-primary" role="progressbar"
                                                            style="width: 70%" aria-valuenow="40" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <h5 class="font-weight-bold mb-0">524</h5>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="js/dashboard.js"></script>
<?php
include "includes/footer.inc.php";
?>