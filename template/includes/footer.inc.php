</div>
</div>
<!-- page-body-wrapper ends -->
</div>
<script>
    $(document).ready(function () {
        // Attach a click event handler to buttons with data-dismiss-modal attribute
        $('[data-dismiss-modal]').click(function () {
            // Get the modal ID from the data-dismiss-modal attribute
            var targetModalId = $(this).data('dismiss-modal');
            
            // Dismiss the corresponding modal
            $('#' + targetModalId).modal('hide');
        });
    });
</script>

<!-- container-scroller -->
<!-- plugins:js -->
<script src="vendors/base/vendor.bundle.base.js"></script>
<!-- endinject -->
<!-- Plugin js for this page-->
<script src="vendors/chart.js/Chart.min.js"></script>
<script src="js/jquery.cookie.js" type="text/javascript"></script>
<!-- End plugin js for this page-->
<!-- inject:js -->
<script src="js/off-canvas.js"></script>
<script src="js/hoverable-collapse.js"></script>
<script src="js/template.js"></script>
<script src="js/todolist.js"></script>
<!-- endinject -->
</body>

</html>