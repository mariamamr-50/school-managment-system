(function () {
  // Mobile sidebar
  var sidebar = document.getElementById('sidebar');
  var toggle = document.getElementById('sidebar-toggle');
  var backdrop = document.getElementById('sidebar-backdrop');
  function setOpen(open) {
    if (!sidebar) return;
    sidebar.classList.toggle('open', open);
    backdrop.classList.toggle('show', open);
  }
  if (toggle) toggle.addEventListener('click', function () { setOpen(!sidebar.classList.contains('open')); });
  if (backdrop) backdrop.addEventListener('click', function () { setOpen(false); });

  // Delete confirmation modal: fill in the record id and name
  var modal = document.getElementById('confirmDelete');
  if (modal) {
    modal.addEventListener('show.bs.modal', function (ev) {
      var b = ev.relatedTarget;
      document.getElementById('delete-id').value = b.getAttribute('data-id');
      document.getElementById('delete-name').textContent = b.getAttribute('data-name');
    });
  }

  // Live table search
  document.querySelectorAll('[data-filter]').forEach(function (input) {
    var table = document.querySelector(input.getAttribute('data-filter'));
    var empty = document.getElementById('empty-state');
    var counter = document.getElementById('row-count');
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase(), shown = 0;
      table.querySelectorAll('tbody tr').forEach(function (tr) {
        var match = tr.textContent.toLowerCase().indexOf(q) !== -1;
        tr.hidden = !match;
        if (match) shown++;
      });
      if (counter) counter.textContent = shown;
      if (empty) { empty.hidden = shown !== 0; }
    });
  });

  // Auto-dismiss success alerts
  setTimeout(function () {
    document.querySelectorAll('.alert-success').forEach(function (a) {
      if (window.bootstrap) bootstrap.Alert.getOrCreateInstance(a).close();
    });
  }, 4000);
})();
