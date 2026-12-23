  </main>
  <footer class="site-footer">© <?= date('Y') ?> School Management System</footer>
</div>

<?php if (!empty($hasDelete)): ?>
<div class="modal fade" id="confirmDelete" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="delete-id">
      <div class="modal-body text-center p-4">
        <div class="modal-icon"><?= icon('trash', 26) ?></div>
        <h5>Delete this record?</h5>
        <p class="muted mb-0"><strong id="delete-name"></strong> will be removed permanently. This cannot be undone.</p>
      </div>
      <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, delete</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<script src="<?= url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= url('assets/js/app.js') ?>"></script>
</body>
</html>
