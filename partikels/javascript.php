<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-primary" href="<?= $base_url ?>auth/logout.php">Logout</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap core JavaScript-->
<script src="<?= $base_url ?>assets/vendors/jquery/jquery.min.js"></script>
<script src="<?= $base_url ?>assets/vendors/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="<?= $base_url ?>assets/vendors/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="<?= $base_url ?>assets/js/sb-admin-2.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script>
    $(document).ready(function() {
        $('#example').DataTable({
            responsive: true,

        });
        $('#examples').DataTable({
            responsive: true,
        });
        $('#adminnilai').DataTable({
            dom: 'Bfrtip',
            responsive: true,

            buttons: [{
                extend: 'print',
                text: '<i class="fa fa-print"></i> Print',
                className: 'btn btn-primary',
                exportOptions: {
                    title: '',
                    columns: ':not(:last-child)'
                },
                customize: function(win) {
                    // Add custom heading
                    $(win.document.body).prepend('<div class="h1 mb-4 text-gray-800 text-center">Laporan Nilai Siswa</div>');

                    // Customize the container
                    $(win.document.body).find('table')
                        .addClass('table table-bordered')
                        .css('font-size', '12px');

                    // Apply additional styles or modifications if needed
                }
            }]
        });
        $('#adminnilaiquiz').DataTable({
            dom: 'Bfrtip',
            responsive: true,

            buttons: [{
                extend: 'print',
                text: '<i class="fa fa-print"></i> Print',
                className: 'btn btn-primary',
                exportOptions: {
                    title: '',
                    columns: ':not(:last-child)'
                },
                customize: function(win) {
                    // Add custom heading
                    $(win.document.body).prepend('<div class="h1 mb-4 text-gray-800 text-center">Laporan Nilai Siswa</div>');

                    // Customize the container
                    $(win.document.body).find('table')
                        .addClass('table table-bordered')
                        .css('font-size', '12px');

                    // Apply additional styles or modifications if needed
                }
            }]
        });
    });
</script>

<!-- Froala Editor -->
<script type="text/javascript" src="<?= $base_url ?>assets/vendors/froala_editor/js/froala_editor.pkgd.min.js"></script>
<script>
    var editor = new FroalaEditor('#froala');
</script>