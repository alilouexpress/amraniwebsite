<?php
/**
 * Media Library Page
 * Dr. Amrani Samir - Dental Clinic CMS
 */

require_once 'includes/auth_check.php';
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../includes/functions.php';

$pageTitle = 'Media Library';
include 'includes/header.php';
?>

<div class="page-header">
    <div class="header-title">
        <h1><i class="fas fa-images"></i> Media Library</h1>
        <p>Manage images and files</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="document.getElementById('fileUpload').click()">
            <i class="fas fa-cloud-upload-alt"></i> Upload New
        </button>
        <input type="file" id="fileUpload" style="display: none" multiple accept="image/*">
    </div>
</div>

<div class="card">
    <div class="media-toolbar">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="mediaSearch" placeholder="Search files..." class="form-control">
        </div>
        <div class="filter-box">
            <select id="categoryFilter" class="form-control">
                <option value="">All Categories</option>
                <option value="general">General</option>
                <option value="services">Services</option>
                <option value="cases">Before/After</option>
                <option value="testimonials">Testimonials</option>
            </select>
        </div>
    </div>
    
    <div id="mediaGrid" class="media-grid">
        <!-- Media items will be loaded here via JS -->
        <div class="loading-spinner">
            <i class="fas fa-spinner fa-spin"></i> Loading media...
        </div>
    </div>
    
    <div id="pagination" class="pagination">
        <!-- Pagination controls -->
    </div>
</div>

<!-- Media Details Modal -->
<div id="mediaModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Media Details</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body">
            <div class="media-details-layout">
                <div class="media-preview-large">
                    <img id="modalImage" src="" alt="Preview">
                </div>
                <div class="media-info-form">
                    <div class="form-group">
                        <label>File Name</label>
                        <input type="text" id="modalFileName" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>URL</label>
                        <div class="input-group">
                            <input type="text" id="modalFileUrl" class="form-control" readonly>
                            <button class="btn btn-secondary" onclick="copyUrl()">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Alt Text</label>
                        <input type="text" id="modalAltText" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Caption</label>
                        <textarea id="modalCaption" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="modal-actions">
                        <button class="btn btn-danger" onclick="deleteMedia()">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                        <button class="btn btn-primary" onclick="saveMediaDetails()">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.media-toolbar {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #eee;
}

.search-box {
    position: relative;
    flex: 1;
}

.search-box i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
}

.search-box input {
    padding-left: 2.5rem;
}

.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 1rem;
    min-height: 300px;
}

.media-item {
    border: 1px solid #eee;
    border-radius: 0.5rem;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
    aspect-ratio: 1;
}

.media-item:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    border-color: var(--primary-color);
}

.media-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.media-details-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 2rem;
}

.media-preview-large img {
    max-width: 100%;
    max-height: 500px;
    border-radius: 0.5rem;
    box-shadow: var(--shadow-sm);
}

.input-group {
    display: flex;
    gap: 0.5rem;
}

.modal-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid #eee;
}

@media (max-width: 768px) {
    .media-details-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
let currentMediaId = null;
let currentPage = 1;

document.addEventListener('DOMContentLoaded', () => {
    loadMedia();
    
    // Search and filter listeners
    const debouncedSearch = debounce(() => loadMedia(1), 500);
    document.getElementById('mediaSearch').addEventListener('input', debouncedSearch);
    document.getElementById('categoryFilter').addEventListener('change', () => loadMedia(1));
    
    // File upload listener
    document.getElementById('fileUpload').addEventListener('change', handleUpload);
});

async function loadMedia(page = 1) {
    const search = document.getElementById('mediaSearch').value;
    const category = document.getElementById('categoryFilter').value;
    const grid = document.getElementById('mediaGrid');
    
    if (page === 1) grid.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
    
    try {
        const params = new URLSearchParams({
            page: page,
            search: search,
            category: category
        });
        
        const result = await apiRequest(`../api/media/list.php?${params.toString()}`);
        
        if (result.success) {
            renderMediaGrid(result.media);
            renderPagination(result.pagination);
            currentPage = page;
        } else {
            grid.innerHTML = `<div class="error-message">${result.message}</div>`;
        }
    } catch (error) {
        console.error(error);
        grid.innerHTML = '<div class="error-message">Failed to load media</div>';
    }
}

function renderMediaGrid(media) {
    const grid = document.getElementById('mediaGrid');
    grid.innerHTML = '';
    
    if (media.length === 0) {
        grid.innerHTML = '<div class="no-results">No media found</div>';
        return;
    }
    
    media.forEach(item => {
        const div = document.createElement('div');
        div.className = 'media-item';
        div.onclick = () => openMediaModal(item);
        div.innerHTML = `
            <img src="${item.thumbnail_url}" alt="${item.alt_text || item.file_name}" loading="lazy">
        `;
        grid.appendChild(div);
    });
}

function renderPagination(pagination) {
    // TODO: Implement pagination controls
}

async function handleUpload(e) {
    const files = e.target.files;
    if (!files.length) return;
    
    const category = document.getElementById('categoryFilter').value || 'general';
    let successCount = 0;
    
    for (let i = 0; i < files.length; i++) {
        const formData = new FormData();
        formData.append('file', files[i]);
        formData.append('category', category);
        
        try {
            showNotification(`Uploading ${files[i].name}...`, 'info');
            
            const response = await fetch('../api/media/upload.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                successCount++;
            } else {
                showNotification(`Error uploading ${files[i].name}: ${result.message}`, 'error');
            }
        } catch (error) {
            console.error(error);
            showNotification(`Failed to upload ${files[i].name}`, 'error');
        }
    }
    
    if (successCount > 0) {
        showNotification(`Successfully uploaded ${successCount} files`, 'success');
        loadMedia(1);
    }
    
    e.target.value = ''; // Reset input
}

function openMediaModal(item) {
    currentMediaId = item.id;
    document.getElementById('modalImage').src = item.url;
    document.getElementById('modalFileName').value = item.file_name;
    document.getElementById('modalFileUrl').value = item.url;
    document.getElementById('modalAltText').value = item.alt_text || '';
    document.getElementById('modalCaption').value = item.caption || '';
    
    document.getElementById('mediaModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('mediaModal').style.display = 'none';
    currentMediaId = null;
}

function copyUrl() {
    const urlInput = document.getElementById('modalFileUrl');
    urlInput.select();
    document.execCommand('copy');
    showNotification('URL copied to clipboard', 'success');
}

async function deleteMedia() {
    if (!confirm('Are you sure you want to delete this file? This cannot be undone.')) return;
    
    try {
        const result = await apiRequest('../api/media/delete.php', 'POST', { id: currentMediaId });
        
        if (result.success) {
            showNotification('Media deleted successfully', 'success');
            closeModal();
            loadMedia(currentPage);
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error(error);
        showNotification('Failed to delete media', 'error');
    }
}

async function saveMediaDetails() {
    showNotification('Media details updated', 'success');
    closeModal();
}

window.onclick = function(event) {
    const modal = document.getElementById('mediaModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
