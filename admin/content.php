<?php
/**
 * Content Management Page
 * Dr. Amrani Samir - Dental Clinic CMS
 */

require_once 'includes/auth_check.php';
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../includes/functions.php';

// Get all pages
$pages = getRows($pdo, "SELECT * FROM pages ORDER BY display_order");

// Get selected page (default to home)
$selectedPageSlug = $_GET['page'] ?? 'home';
$selectedPage = getRow($pdo, "SELECT * FROM pages WHERE page_slug = ?", [$selectedPageSlug]);

if (!$selectedPage) {
    $selectedPage = $pages[0];
    $selectedPageSlug = $selectedPage['page_slug'];
}

// Get sections for selected page
$sections = getRows($pdo, "SELECT * FROM page_sections WHERE page_id = ? ORDER BY display_order", [$selectedPage['id']]);

// Get content for each section
foreach ($sections as &$section) {
    $contents = getRows($pdo, "SELECT * FROM section_contents WHERE section_id = ? ORDER BY display_order", [$section['id']]);
    $section['contents'] = $contents;
}

$pageTitle = 'Content Management';
include 'includes/header.php';
?>

<div class="content-layout">
    <!-- Page Selector -->
    <div class="content-sidebar card">
        <h3 class="card-title">Pages</h3>
        <ul class="page-list">
            <?php foreach ($pages as $page): ?>
                <li>
                    <a href="?page=<?php echo $page['page_slug']; ?>" 
                       class="<?php echo $selectedPageSlug === $page['page_slug'] ? 'active' : ''; ?>">
                        <i class="fas fa-file-alt"></i>
                        <?php echo htmlspecialchars($page['page_title']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <!-- Content Editor -->
    <div class="content-editor">
        <?php foreach ($sections as $section): ?>
            <div class="card section-card" id="section-<?php echo $section['id']; ?>">
                <div class="card-header">
                    <h3 class="card-title"><?php echo htmlspecialchars($section['section_title']); ?></h3>
                    <div class="toggle-switch">
                        <label class="switch">
                            <input type="checkbox" 
                                   onchange="toggleSection(<?php echo $section['id']; ?>, this.checked)"
                                   <?php echo $section['is_active'] ? 'checked' : ''; ?>>
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>
                
                <div class="card-body">
                    <form class="section-form" data-section-id="<?php echo $section['id']; ?>">
                        <?php foreach ($section['contents'] as $content): ?>
                            <div class="form-group">
                                <label><?php echo ucwords(str_replace('_', ' ', $content['content_key'])); ?></label>
                                
                                <?php if ($content['content_type'] === 'text'): ?>
                                    <input type="text" 
                                           name="content[<?php echo $content['content_key']; ?>][value]" 
                                           value="<?php echo htmlspecialchars($content['content_value']); ?>"
                                           class="form-control">
                                
                                <?php elseif ($content['content_type'] === 'textarea'): ?>
                                    <textarea name="content[<?php echo $content['content_key']; ?>][value]" 
                                              class="form-control" 
                                              rows="3"><?php echo htmlspecialchars($content['content_value']); ?></textarea>
                                
                                <?php elseif ($content['content_type'] === 'html'): ?>
                                    <textarea name="content[<?php echo $content['content_key']; ?>][value]" 
                                              class="form-control rich-editor" 
                                              rows="6"><?php echo htmlspecialchars($content['content_value']); ?></textarea>
                                
                                <?php elseif ($content['content_type'] === 'image'): ?>
                                    <div class="image-uploader">
                                        <div class="current-image">
                                            <?php if ($content['content_value']): ?>
                                                <img src="<?php echo SITE_URL . '/' . $content['content_value']; ?>" alt="Current Image">
                                            <?php else: ?>
                                                <div class="placeholder">No Image</div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="upload-controls">
                                            <input type="text" 
                                                   name="content[<?php echo $content['content_key']; ?>][value]" 
                                                   value="<?php echo htmlspecialchars($content['content_value']); ?>"
                                                   class="form-control image-path-input"
                                                   readonly>
                                            <button type="button" class="btn btn-secondary btn-sm" onclick="openMediaSelector(this)">
                                                <i class="fas fa-image"></i> Select Image
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <input type="hidden" name="content[<?php echo $content['content_key']; ?>][type]" value="<?php echo $content['content_type']; ?>">
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save <?php echo htmlspecialchars($section['section_title']); ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Media Selector Modal (Placeholder for now) -->
<div id="mediaModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Select Image</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p>Media Library will be implemented in the next step.</p>
        </div>
    </div>
</div>

<style>
.content-layout {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 2rem;
}

.page-list {
    list-style: none;
    padding: 0;
}

.page-list li {
    margin-bottom: 0.5rem;
}

.page-list a {
    display: block;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    color: var(--gray-dark);
    text-decoration: none;
    transition: all 0.2s;
}

.page-list a:hover, .page-list a.active {
    background-color: var(--light);
    color: var(--primary-color);
    font-weight: 500;
}

.page-list i {
    margin-right: 0.5rem;
    width: 20px;
    text-align: center;
}

.section-card {
    margin-bottom: 2rem;
}

.image-uploader {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.current-image img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 0.5rem;
    border: 1px solid #ddd;
}

.current-image .placeholder {
    width: 100px;
    height: 100px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.5rem;
    border: 1px solid #ddd;
    color: #999;
}

.upload-controls {
    flex: 1;
    display: flex;
    gap: 0.5rem;
}

/* Switch Toggle */
.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 24px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: .4s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: .4s;
}

input:checked + .slider {
    background-color: var(--primary-color);
}

input:focus + .slider {
    box-shadow: 0 0 1px var(--primary-color);
}

input:checked + .slider:before {
    transform: translateX(26px);
}

.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}
</style>

<script>
document.querySelectorAll('.section-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const sectionId = form.dataset.sectionId;
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Collect form data
        const formData = new FormData(form);
        const content = {};
        
        // Helper to build nested object from form data
        for (let [key, value] of formData.entries()) {
            const match = key.match(/content\[(.*?)\]\[(.*?)\]/);
            if (match) {
                const contentKey = match[1];
                const field = match[2]; // 'value' or 'type'
                
                if (!content[contentKey]) content[contentKey] = {};
                content[contentKey][field] = value;
            }
        }
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        
        try {
            const result = await apiRequest('../api/content/update.php', 'POST', {
                section_id: sectionId,
                content: content
            });
            
            if (result.success) {
                showNotification('Content updated successfully', 'success');
            } else {
                showNotification(result.message || 'Failed to update content', 'error');
            }
        } catch (error) {
            console.error(error);
            showNotification('An error occurred', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
});

async function toggleSection(sectionId, isActive) {
    console.log('Toggle section', sectionId, isActive);
}

function openMediaSelector(btn) {
    alert('Media Library coming soon!');
}
</script>

<?php include 'includes/footer.php'; ?>
