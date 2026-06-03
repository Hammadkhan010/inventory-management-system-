@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-tags text-primary me-2"></i> Category Directory</h5>
        
        <div class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Search categories..." onkeyup="filterTable()">
            </div>
            <button class="btn btn-primary d-flex align-items-center" onclick="showForm()">
                <i class="bi bi-plus-lg me-2"></i> New
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover align-middle" id="dataTable">
            <thead class="bg-light">
                <tr>
                    <th width="80">ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th width="150" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Data loaded via Ajax -->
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
            <h5 class="modal-title fw-bold" id="modalTitle">Add Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body pt-4">
            <input type="hidden" id="editId">
            <div class="form-floating mb-3">
                <input type="text" id="name" class="form-control" placeholder="Name" required>
                <label>Category Name</label>
            </div>
            <div class="form-floating mb-3">
                <textarea id="description" class="form-control" placeholder="Description" style="height: 100px"></textarea>
                <label>Description</label>
            </div>
          </div>
          <div class="modal-footer border-top-0 border-light pt-0">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Save Category</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Categories Management';
    const formModal = new bootstrap.Modal(document.getElementById('formModal'));
    let categoriesData = [];
    
    async function loadData() {
        categoriesData = await apiCall('/categories');
        renderTable(categoriesData);
    }

    function renderTable(data) {
        const tbody = document.getElementById('table-body');
        tbody.innerHTML = '';
        if(data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">No categories found.</td></tr>';
            return;
        }
        data.forEach(item => {
            tbody.innerHTML += `
                <tr>
                    <td class="text-muted fw-bold">#${item.id}</td>
                    <td class="fw-bold">${item.name}</td>
                    <td class="text-muted">${item.description || '<span class="fst-italic opacity-50">No description</span>'}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-light text-primary me-2 shadow-sm" onclick="editData(${item.id})" title="Edit">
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
        const filtered = categoriesData.filter(item => 
            item.name.toLowerCase().includes(query) || 
            (item.description && item.description.toLowerCase().includes(query))
        );
        renderTable(filtered);
    }

    function showForm() {
        document.getElementById('dataForm').reset();
        document.getElementById('editId').value = '';
        document.getElementById('modalTitle').innerText = 'Create New Category';
        formModal.show();
    }

    async function editData(id) {
        const item = categoriesData.find(c => c.id === id);
        if(!item) return;
        document.getElementById('editId').value = item.id;
        document.getElementById('name').value = item.name;
        document.getElementById('description').value = item.description || '';
        document.getElementById('modalTitle').innerText = 'Update Category';
        formModal.show();
    }

    function deleteData(id) {
        confirmDelete(async () => {
            await apiCall('/categories/' + id, 'DELETE');
            showAlert('Category deleted successfully');
            loadData();
        });
    }

    document.getElementById('dataForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('editId').value;
        const payload = {
            name: document.getElementById('name').value,
            description: document.getElementById('description').value
        };
        
        try {
            if(id) {
                await apiCall('/categories/' + id, 'PUT', payload);
                showAlert('Category updated successfully');
            } else {
                await apiCall('/categories', 'POST', payload);
                showAlert('Category stored successfully');
            }
            formModal.hide();
            loadData();
        } catch(err) {}
    });

    loadData();
</script>
@endsection
