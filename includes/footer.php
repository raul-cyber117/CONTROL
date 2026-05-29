        </main>
    </div>
</div>

<!-- JS libs -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- DataTables core + Bootstrap 5 -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.2/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.2/js/responsive.bootstrap5.min.js"></script>

<!-- DataTables Buttons + deps (export PDF/Excel) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.10/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.10/vfs_fonts.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.0/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.0/js/buttons.print.min.js"></script>

<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.0/chart.min.js"></script>

<!-- QR libs -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<!-- App JS -->
<?php $__appJsV = @filemtime(__DIR__ . '/../assets/js/app.js') ?: 0; ?>
<script src="<?= BASE_URL ?>assets/js/app.js?v=<?= $__appJsV ?>"></script>
<script src="<?= BASE_URL ?>assets/js/datatable-init.js"></script>
<script src="<?= BASE_URL ?>assets/js/charts.js"></script>
<script src="<?= BASE_URL ?>assets/js/qr-scan.js"></script>
<script src="<?= BASE_URL ?>assets/js/qr-generate.js"></script>

<?php if (isset($flashSwal) && is_array($flashSwal)): ?>
<script>
  (() => {
    const payload = <?= json_encode($flashSwal, JSON_UNESCAPED_UNICODE) ?>;
    if (!payload) return;
    Swal.fire({
      icon: payload.icon || "info",
      title: payload.title || "",
      text: payload.text || "",
      timer: payload.timer || undefined,
      showConfirmButton: payload.showConfirmButton !== false,
    });
  })();
</script>
<?php endif; ?>
</body>
</html>
