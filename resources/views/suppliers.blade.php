@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-truck text-primary me-2"></i> Supplier Contacts</h5>
        
        <div class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Search suppliers..." onkeyup="filterTable()">
            </div>
            <button class="btn btn-primary d-flex align-items-center" onclick="showForm()">
                <i class="bi bi-plus-lg me-2"></i> New
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th width="80">ID</th>
                    <th>Supplier Name</th>
                    <th>Contact Information</th>
                    <th>Address Details</th>
                    <th width="150" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Data via JS -->
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="formModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <form id="dataForm">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold" id="modalTitle">Supplier Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body pt-4">
            <input type="hidden" id="editId">
            <div class="form-floating mb-3">
                <input type="text" id="name" class="form-control" placeholder="Name" required>
                <label>Company/Supplier Name</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" id="contact_info" class="form-control" placeholder="Contact">
                <label>Email or Phone</label>
            </div>
            <div class="form-floating mb-3">
                <textarea id="address" class="form-control" placeholder="Address" style="height: 100px"></textarea>
                <label>Billing/Shipping Address</label>
            </div>
          </div>
          <div class="modal-footer border-top-0 border-light pt-0">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Save changes</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Supplier Management';
    const formModal = new bootstrap.Modal(document.getElementById('formModal'));
    let tableData = [];
    
    async function loadData() {
        tableData = await apiCall('/suppliers');
        renderTable(tableData);
    }

    function renderTable(data) {
        const tbody = document.getElementById('table-body');
        tbody.innerHTML = '';
        if(data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No suppliers found.</td></tr>';
            return;
        }
        data.forEach(item => {
            tbody.innerHTML += `
                <tr>
                    <td class="text-muted fw-bold">#${item.id}</td>
                    <td class="fw-bold text-dark">
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-2 text-primary" style="width:35px;height:35px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-building"></i>
                            </div>
                            ${item.name}
                        </div>
                    </td>
                    <td>
                        ${item.contact_info ? `<span class="badge bg-light text-dark shadow-sm border"><i class="bi bi-envelope me-1"></i> ${item.contact_info}</span>` : '-'}
                    </td>
                    <td class="text-muted" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${item.address || ''}">
                        ${item.address || '-'}
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-light text-primary shadow-sm me-2" onclick="editData(${item.id})" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-light text-danger shadow-sm" onclick="deleteData(${item.id})" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
    }

    function filterTable() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const filtered = tableData.filter(item => 
            item.name.toLowerCase().includes(query) || 
            (item.contact_info && item.contact_info.toLowerCase().includes(query))
        );
        renderTable(filtered);
    }

    function showForm() {
        document.getElementById('dataForm').reset();
        document.getElementById('editId').value = '';
        document.getElementById('modalTitle').innerText = 'Register Supplier';
        formModal.show();
    }

    async function editData(id) {
        const item = tableData.find(c => c.id === id);
        if(!item) return;
        document.getElementById('editId').value = item.id;
        document.getElementById('name').value = item.name;
        document.getElementById('contact_info').value = item.contact_info || '';
        document.getElementById('address').value = item.address || '';
        document.getElementById('modalTitle').innerText = 'Update Supplier';
        formModal.show();
    }

    function deleteData(id) {
        confirmDelete(async () => {
            await apiCall('/suppliers/' + id, 'DELETE');
            showAlert('Supplier removed successfully');
            loadData();
        });
    }

    document.getElementById('dataForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('editId').value;
        const payload = {
            name: document.getElementById('name').value,
            contact_info: document.getElementById('contact_info').value,
            address: document.getElementById('address').value
        };
        
        try {
            if(id) {
                await apiCall('/suppliers/' + id, 'PUT', payload);
                showAlert('Supplier info updated');
            } else {
                await apiCall('/suppliers', 'POST', payload);
                showAlert('Supplier added successfully');
            }
            formModal.hide();
            loadData();
        } catch(err) {}
    });

    loadData();
</script>
@endsection
