<?php
/**
 * Before/After Cases Management Page
 * Dr. Amrani Samir - Dental Clinic CMS
 */

require_once 'includes/auth_check.php';
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../includes/functions.php';

// Get services for dropdown
$services = getRows($pdo, "SELECT id, service_name FROM services ORDER BY service_name");

$pageTitle = 'Before & After Cases';
include 'includes/header.php';
?>

<div class="page-header">
    <div class="header-title">
        <h1><i class="fas fa-images"></i> Before & After Cases</h1>
        <p>Showcase patient transformations</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="openCaseModal()">
            <i class="fas fa-plus"></i> Add New Case
        </button>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th width="50">Order</th>
                    <th width="100">Before</th>
                    <th width="100">After</th>
                    <th>Title</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody id="casesTableBody">
                <!-- Loaded via JS -->
            </tbody>
        </table>
    </div>
</div>

<!-- Case Modal -->
<div id="caseModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Add New Case</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="caseForm">
                <input type="hidden" id="caseId" name="id">
                
                <div class="form-group">
                    <label>Case Title *</label>
                    <input type="text" name="case_title" id="caseTitle" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="caseDescription" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Related Service</label>
                    <select name="service_id" id="caseService" class="form-control">
                        <option value="">-- Select Service --</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?php echo $service['id']; ?>"><?php echo htmlspecialchars($service['service_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Before Image ID</label>
                            <div class="input-group">
                                <input type="number" name="before_image_id" id="caseBeforeId" class="form-control" placeholder="Media ID">
                                <button type="button" class="btn btn-secondary" onclick="alert('Media selector coming soon')">Select</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>After Image ID</label>
                            <div class="input-group">
                                <input type="number" name="after_image_id" id="caseAfterId" class="form-control" placeholder="Media ID">
                                <button type="button" class="btn btn-secondary" onclick="alert('Media selector coming soon')">Select</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Display Order</label>
                            <input type="number" name="display_order" id="caseOrder" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Status</label>
                            <div class="toggle-switch">
                                <label class="switch">
                                    <input type="checkbox" name="is_visible" id="caseVisible" value="1" checked>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Case</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadCases);

async function loadCases() {
    const tbody = document.getElementById('casesTableBody');
    tbody.innerHTML = '<tr><td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    
    try {
        const result = await apiRequest('../api/cases/list.php?admin=1');
        
        if (result.success) {
            renderCases(result.cases);
        } else {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">${result.message}</td></tr>`;
        }
    } catch (error) {
        console.error(error);
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Failed to load cases</td></tr>';
    }
}

function renderCases(cases) {
    const tbody = document.getElementById('casesTableBody');
    tbody.innerHTML = '';
    
    if (cases.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No cases found</td></tr>';
        return;
    }
    
    cases.forEach(item => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${item.display_order}</td>
            <td>
                ${item.before_image_url ? `<img src="${item.before_image_url}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">` : '<span class="text-muted">No Img</span>'}
            </td>
            <td>
                ${item.after_image_url ? `<img src="${item.after_image_url}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">` : '<span class="text-muted">No Img</span>'}
            </td>
            <td>
                <strong>${item.case_title}</strong>
            </td>
            <td>${item.service_name || '-'}</td>
            <td>
                <span class="badge ${item.is_visible == 1 ? 'badge-success' : 'badge-danger'}">
                    ${item.is_visible == 1 ? 'Visible' : 'Hidden'}
                </span>
            </td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick='editCase(${JSON.stringify(item)})'>
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteCase(${item.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function openCaseModal() {
    document.getElementById('caseForm').reset();
    document.getElementById('caseId').value = '';
    document.getElementById('modalTitle').innerText = 'Add New Case';
    document.getElementById('caseVisible').checked = true;
    document.getElementById('caseModal').style.display = 'block';
}

function editCase(item) {
    document.getElementById('caseId').value = item.id;
    document.getElementById('caseTitle').value = item.case_title;
    document.getElementById('caseDescription').value = item.description;
    document.getElementById('caseService').value = item.service_id;
    document.getElementById('caseBeforeId').value = item.before_image_id;
    document.getElementById('caseAfterId').value = item.after_image_id;
    document.getElementById('caseOrder').value = item.display_order;
    document.getElementById('caseVisible').checked = item.is_visible == 1;
    
    document.getElementById('modalTitle').innerText = 'Edit Case';
    document.getElementById('caseModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('caseModal').style.display = 'none';
}

document.getElementById('caseForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData.entries());
    data.is_visible = document.getElementById('caseVisible').checked ? 1 : 0;
    
    const id = document.getElementById('caseId').value;
    const url = id ? '../api/cases/update.php' : '../api/cases/create.php';
    
    try {
        const result = await apiRequest(url, 'POST', data);
        
        if (result.success) {
            showNotification(result.message, 'success');
            closeModal();
            loadCases();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error(error);
        showNotification('An error occurred', 'error');
    }
});

async function deleteCase(id) {
    if (!confirm('Are you sure you want to delete this case?')) return;
    
    try {
        const result = await apiRequest('../api/cases/delete.php', 'POST', { id: id });
        
        if (result.success) {
            showNotification(result.message, 'success');
            loadCases();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error(error);
        showNotification('An error occurred', 'error');
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('caseModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

<style>
.row {
    display: flex;
    gap: 1rem;
}
.col-6 {
    flex: 1;
}
.input-group {
    display: flex;
}
.input-group input {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}
.input-group button {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}
</style>

<?php include 'includes/footer.php'; ?>
