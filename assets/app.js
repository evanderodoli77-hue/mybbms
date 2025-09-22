// assets/app.js - generic frontend handler
const BBMS = (() => {
  const api = (endpoint, action='list', data=null) => {
    let url = `api/${endpoint}.php?action=${action}`;
    if (data) {
      const form = new FormData();
      Object.entries(data).forEach(([k,v]) => form.append(k, v ?? ''));
      return fetch(url, { method:'POST', body: form }).then(r => r.json());
    }
    return fetch(url).then(r => r.json());
  };

  const el = (tag, attrs={}, ...children) => {
    const e = document.createElement(tag);
    Object.entries(attrs).forEach(([k,v]) => {
      if (k === 'class') e.className = v; else if (k === 'html') e.innerHTML = v; else e.setAttribute(k,v);
    });
    children.forEach(c => e.appendChild(typeof c === 'string' ? document.createTextNode(c) : c));
    return e;
  };

  const makeRow = (endpoint, cols, row) => {
    const tr = el('tr');
    cols.forEach(k => tr.appendChild(el('td', {}, String(row[k] ?? ''))));
    const actions = el('td');
    const btnEdit = el('button', {class:'btn btn-sm btn-outline-primary me-2'} , 'Edit');
    const btnDel = el('button', {class:'btn btn-sm btn-outline-danger'}, 'Delete');
    btnEdit.onclick = () => openEdit(endpoint, row);
    btnDel.onclick = async () => {
      if (confirm('Delete this record?')) {
        const res = await api(endpoint, 'delete', {id: row.id});
        if (res.ok) loadTable(endpoint, cols);
        else alert(res.error || 'Failed');
      }
    };
    actions.appendChild(btnEdit); actions.appendChild(btnDel);
    tr.appendChild(actions);
    return tr;
  };

  const loadTable = async (endpoint, cols) => {
    const res = await api(endpoint, 'list');
    const tbody = document.querySelector(`#table-${endpoint} tbody`);
    tbody.innerHTML = '';
    (res.rows || []).forEach(r => tbody.appendChild(makeRow(endpoint, cols, r)));
  };

  const openCreate = (endpoint) => {
    const form = document.querySelector('#editForm');
    form.reset();
    form.endpoint = endpoint;
    form.querySelector('[name=id]').value = '';
    document.getElementById('modalTitle').textContent = 'Create';
  };

  const openEdit = (endpoint, row) => {
    const form = document.querySelector('#editForm');
    form.reset();
    form.endpoint = endpoint;
    for (const [k,v] of Object.entries(row)) {
      const input = form.querySelector(`[name="${k}"]`);
      if (input) input.value = v ?? '';
    }
    document.getElementById('modalTitle').textContent = 'Edit';
    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
  };

  const submitForm = async (e, endpoint) => {
    e.preventDefault();
    const form = e.target;
    const data = Object.fromEntries(new FormData(form).entries());
    const action = data.id ? 'update' : 'create';
    const res = await api(endpoint, action, data);
    if (res.ok) {
      const modalEl = document.getElementById('editModal');
      bootstrap.Modal.getInstance(modalEl).hide();
      loadTable(endpoint, Array.from(document.querySelectorAll(`#table-${endpoint} thead th`)).slice(0,-1).map(th=>th.textContent.toLowerCase()));
      form.reset();
    } else {
      alert(res.error || 'Failed to save');
    }
    return false;
  };

  return { loadTable, openCreate, submitForm };
})();
