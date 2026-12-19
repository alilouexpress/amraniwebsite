<?php
/**
 * Services Management Page
 * Dr. Amrani Samir - Dental Clinic CMS
 */

require_once 'includes/auth_check.php';
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../includes/functions.php';

$pageTitle = 'Services Management';
include 'includes/header.php';
?>

<div class="page-header">
    <div class="header-title">
        <h1><i class="fas fa-tooth"></i> Services</h1>
        <p>Manage dental services and treatments</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="openServiceModal()">
            <i class="fas fa-plus"></i> Add New Service
        </button>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th width="50">Order</th>
                    <th width="60">Icon</th>
                    <th>Service Name</th>
                    <th>Price Range</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody id="servicesTableBody">
                <!-- Loaded via JS -->
            </tbody>
        </table>
    </div>
</div>

<!-- Service Modal -->
<div id="serviceModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Add New Service</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="serviceForm">
                <input type="hidden" id="serviceId" name="id">
                
                <div class="form-group">
                    <label>Service Name *</label>
                    <input type="text" name="service_name" id="serviceName" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="serviceDescription" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Icon Class (FontAwesome)</label>
                            <input type="text" name="icon" id="serviceIcon" class="form-control" placeholder="fas fa-tooth">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Display Order</label>
                            <input type="number" name="display_order" id="serviceOrder" class="form-control" value="0">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Price Range</label>
                            <input type="text" name="price_range" id="servicePrice" class="form-control" placeholder="e.g. 5000 - 10000 DA">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Duration</label>
                            <input type="text" name="duration" id="serviceDuration" class="form-control" placeholder="e.g. 30 mins">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <div class="toggle-switch">
                        <label class="switch">
                            <input type="checkbox" name="is_active" id="serviceActive" value="1" checked>
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadServices);

async function loadServices() {
    const tbody = document.getElementById('servicesTableBody');
    tbody.innerHTML = '<tr><td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    
    try {
        // We need an admin list API that shows all services (active and inactive)
        // For now, let's assume api/services/list.php can handle a 'all' parameter or we create a new one.
        // I'll check if api/services/list.php exists and what it does.
        const result = await apiRequest('../api/services/list.php?admin=1');
        
        if (result.success) {
            renderServices(result.services);
        } else {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">${result.message}</td></tr>`;
        }
    } catch (error) {
        console.error(error);
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Failed to load services</td></tr>';
    }
}

function renderServices(services) {
    const tbody = document.getElementById('servicesTableBody');
    tbody.innerHTML = '';
    
    if (services.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No services found</td></tr>';
        return;
    }
    
    services.forEach(service => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${service.display_order}</td>
            <td><i class="${service.icon} fa-lg text-primary"></i></td>
            <td>
                <strong>${service.service_name}</strong>
                <div class="small text-muted">${truncate(service.description, 50)}</div>
            </td>
            <td>${service.price_range || '-'}</td>
            <td>${service.duration || '-'}</td>
            <td>
                <span class="badge ${service.is_active == 1 ? 'badge-success' : 'badge-danger'}">
                    ${service.is_active == 1 ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick='editService(${JSON.stringify(service)})'>
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteService(${service.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function truncate(str, n) {
    if (!str) return '';
    return (str.length > n) ? str.substr(0, n-1) + '&hellip;' : str;
}

function openServiceModal() {
    document.getElementById('serviceForm').reset();
    document.getElementById('serviceId').value = '';
    document.getElementById('modalTitle').innerText = 'Add New Service';
    document.getElementById('serviceActive').checked = true;
    document.getElementById('serviceModal').style.display = 'block';
}

function editService(service) {
    document.getElementById('serviceId').value = service.id;
    document.getElementById('serviceName').value = service.service_name;
    document.getElementById('serviceDescription').value = service.description;
    document.getElementById('serviceIcon').value = service.icon;
    document.getElementById('serviceOrder').value = service.display_order;
    document.getElementById('servicePrice').value = service.price_range;
    document.getElementById('serviceDuration').value = service.duration;
    document.getElementById('serviceActive').checked = service.is_active == 1;
    
    document.getElementById('modalTitle').innerText = 'Edit Service';
    document.getElementById('serviceModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('serviceModal').style.display = 'none';
}

document.getElementById('serviceForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData.entries());
    data.is_active = document.getElementById('serviceActive').checked ? 1 : 0;
    
    const id = document.getElementById('serviceId').value;
    const url = id ? '../api/services/update.php' : '../api/services/create.php';
    
    try {
        const result = await apiRequest(url, 'POST', data);
        
        if (result.success) {
            showNotification(result.message, 'success');
            closeModal();
            loadServices();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error(error);
        showNotification('An error occurred', 'error');
    }
});

async function deleteService(id) {
    if (!confirm('Are you sure you want to delete this service?')) return;
    
    try {
        const result = await apiRequest('../api/services/delete.php', 'POST', { id: id });
        
        if (result.success) {
            showNotification(result.message, 'success');
            loadServices();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error(error);
        showNotification('An error occurred', 'error');
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('serviceModal');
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
.badge-success { background-color: var(--success-color); color: white; }
.badge-danger { background-color: var(--danger-color); color: white; }
</style>

<?php include 'includes/footer.php'; ?>
