    <footer class="main-footer">
        <strong>Copyright &copy; <?= date('Y') ?> <a href="#"><?= e(setting('site_name')) ?></a>.</strong>
        <?= e(setting('site_tagline')) ?>
        <div class="float-right d-none d-sm-inline-block">
            <b>AdminLTE</b> 3.2
        </div>
    </footer>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?= ADMINLTE_URL ?>/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?= ADMINLTE_URL ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables & Plugins -->
<script src="<?= ADMINLTE_URL ?>/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= ADMINLTE_URL ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= ADMINLTE_URL ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= ADMINLTE_URL ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<!-- ChartJS -->
<script src="<?= ADMINLTE_URL ?>/plugins/chart.js/Chart.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= ADMINLTE_URL ?>/dist/js/adminlte.min.js"></script>
<script>
$(function () {
    if ($('.datatable').length) {
        $('.datatable').DataTable({
            responsive: true,
            autoWidth: false,
            order: [[0, 'desc']]
        });
    }
});
</script>
</body>
</html>
