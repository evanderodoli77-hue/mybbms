window.BBMS = window.BBMS || {};

// Open the modal for editing an existing request
BBMS.openEdit = function(table, id) {
  fetch(`/public/api/${table}.php?action=list`)
    .then(r => r.json())
    .then(data => {
      const row = data.rows.find(r => r.id == id);
      if (row) {
        const form = document.getElementById('editForm');
        for (const key in row) {
          if (form.elements[key]) {
            form.elements[key].value = row[key];
          }
        }
        document.getElementById('modalTitle').textContent = 'Edit';
        new bootstrap.Modal(document.getElementById('editModal')).show();
      }
    });
};

// Open the modal for creating a new request
BBMS.openCreate = function(table) {
  const form = document.getElementById('editForm');
  form.reset();
  form.elements['id'].value = '';
  document.getElementById('modalTitle').textContent = 'Create';
  new bootstrap.Modal(document.getElementById('editModal')).show();
};

// Submit the form for create or update
BBMS.submitForm = function(event, table) {
  event.preventDefault();
  const form = event.target;
  const formData = new FormData(form);
  const id = formData.get('id');
  const action = id ? 'update' : 'create';
  fetch(`/public/api/${table}.php?action=${action}`, {
    method: 'POST',
    body: formData
  })
  .then(r => r.json())
  .then(data => {
    if (data.ok) {
      location.reload();
    } else {
      alert(data.error || 'Error saving');
    }
  });
  return false;
};

// Delete a request
BBMS.deleteRow = function(table, id) {
  if (!confirm('Delete this request?')) return;
  const formData = new FormData();
  formData.append('id', id);
  fetch(`/public/api/${table}.php?action=delete`, {
    method: 'POST',
    body: formData
  })
  .then(r => r.json())
  .then(data => {
    if (data.ok) {
      location.reload();
    } else {
      alert(data.error || 'Error deleting');
    }
  });
};