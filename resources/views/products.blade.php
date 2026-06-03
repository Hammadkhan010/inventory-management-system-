@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam text-primary me-2"></i> Inventory Products</h5>
        
        <div class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Search product or SKU..." onkeyup="filterTable()">
            </div>
            <button class="btn btn-primary d-flex align-items-center shadow-sm" onclick="showForm()">
                <i class="bi bi-plus-lg me-2"></i> Add Product
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th width="100">SKU</th>
                    <th>Product Details</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Unit Price</th>
                    <th>Stock Qty</th>
                    <th width="120" class="text-end">Actions</th>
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
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <form id="dataForm">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold" id="modalTitle">Add New Product</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body pt-4">
            <input type="hidden" id="editId">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" id="name" class="form-control" placeholder="Product Name" required>
                        <label>Product Name</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" id="sku" class="form-control text-uppercase" placeholder="SKU" required>
                        <label>SKU (Barcode)</label>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-floating">
                        <select id="category_id" class="form-select" required></select>
                        <label>Category Classification</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <select id="supplier_id" class="form-select"></select>
                        <label>Supplier / Brand</label>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="number" step="0.01" id="price" class="form-control" placeholder="0.00" required>
                        <label>Unit Price ($)</label>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="number" id="quantity" class="form-control" placeholder="0" required>
                        <label>Opening Quantity</label>
                    </div>
                </div>
            </div>
          </div>
          <div class="modal-footer border-top-0 border-light pt-0 mt-3">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="bi bi-save me-1"></i> Save Product</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Products Database';
    const formModal = new bootstrap.Modal(document.getElementById('formModal'));
    let tableData = [];
    
    async function loadDropdowns() {
        const cats = await apiCall('/categories');
        const sups = await apiCall('/suppliers');
        
        let catHtml = '<option value="">-- Select Category --</option>';
        cats.forEach(c => catHtml += `<option value="${c.id}">${c.name}</option>`);
        document.getElementById('category_id').innerHTML = catHtml;

        let supHtml = '<option value="">-- Select Supplier --</option>';
        sups.forEach(s => supHtml += `<option value="${s.id}">${s.name}</option>`);
        document.getElementById('supplier_id').innerHTML = supHtml;
    }

    async function loadData() {
        tableData = await apiCall('/products');
        renderTable(tableData);
    }

    function renderTable(data) {
        const tbody = document.getElementById('table-body');
        tbody.innerHTML = '';
        if(data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-inbox fs-1 d-block mb-3"></i>No products found in DB.</td></tr>';
            return;
        }
        data.forEach(item => {
            const stockBadge = item.quantity < 10 
                                ? `<span class="badge bg-danger rounded-pill px-3"><i class="bi bi-exclamation-triangle-fill me-1"></i> ${item.quantity} Low</span>`
                                : `<span class="badge bg-success rounded-pill px-3">${item.quantity} In Stock</span>`;

            tbody.innerHTML += `
                <tr>
                    <td><span class="badge bg-light text-dark border font-monospace shadow-sm">${item.sku}</span></td>
                    <td>
                        <div class="fw-bold text-dark">${item.name}</div>
                    </td>
                    <td><div class="text-secondary"><i class="bi bi-tag opacity-50 me-1"></i>${item.category ? item.category.name : '-'}</div></td>
                    <td><div class="text-secondary"><i class="bi bi-truck opacity-50 me-1"></i>${item.supplier ? item.supplier.name : '-'}</div></td>
                    <td class="fw-bold">$${parseFloat(item.price).toFixed(2)}</td>
                    <td>${stockBadge}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-light text-primary shadow-sm me-1" onclick="editData(${item.id})" title="Edit">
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
            item.sku.toLowerCase().includes(query)
        );
        renderTable(filtered);
    }

    function showForm() {
        document.getElementById('dataForm').reset();
        document.getElementById('editId').value = '';
        document.getElementById('modalTitle').innerText = 'Add New Product';
        formModal.show();
    }

    async function editData(id) {
        const item = tableData.find(c => c.id === id);
        if(!item) return;
        
        document.getElementById('editId').value = item.id;
        document.getElementById('name').value = item.name;
        document.getElementById('sku').value = item.sku;
        document.getElementById('category_id').value = item.category_id;
        document.getElementById('supplier_id').value = item.supplier_id || '';
        document.getElementById('price').value = item.price;
        document.getElementById('quantity').value = item.quantity;
        document.getElementById('modalTitle').innerText = 'Update Product Details';
        formModal.show();
    }

    function deleteData(id) {
        confirmDelete(async () => {
            await apiCall('/products/' + id, 'DELETE');
            showAlert('Product deleted');
            loadData();
        });
    }

    document.getElementById('dataForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('editId').value;
        const payload = {
            name: document.getElementById('name').value,
            sku: document.getElementById('sku').value,
            category_id: document.getElementById('category_id').value,
            supplier_id: document.getElementById('supplier_id').value || null,
            price: document.getElementById('price').value,
            quantity: document.getElementById('quantity').value,
        };
        
        try {
            if(id) {
                await apiCall('/products/' + id, 'PUT', payload);
                showAlert('Product successfully updated');
            } else {
                await apiCall('/products', 'POST', payload);
                showAlert('Product added to inventory');
            }
            formModal.hide();
            loadData();
        } catch(err) {}
    });

    loadDropdowns();
    loadData();
</script>
@endsection
