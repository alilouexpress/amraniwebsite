<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';
require_once '../config/config.php';

// Get current settings
try {
    $settings = [];
    $rows = getRows($pdo, "SELECT setting_key, setting_value FROM site_settings WHERE category = 'theme'");
    foreach ($rows as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Exception $e) {
    error_log("Theme page error: " . $e->getMessage());
    $settings = [];
}

$pageTitle = 'Theme Customization';
include 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-palette"></i> Theme Customization
        </h3>
        <div>
            <button onclick="resetTheme()" class="btn btn-secondary btn-sm">
                <i class="fas fa-undo"></i> Reset to Default
            </button>
            <button onclick="saveTheme()" class="btn btn-primary btn-sm">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>
    </div>
    
    <div id="message" style="display: none; padding: 1rem; margin-bottom: 1rem; border-radius: 0.5rem;"></div>
    
    <form id="themeForm">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Color Settings -->
            <div>
                <h4 style="margin-bottom: 1rem;">
                    <i class="fas fa-palette"></i> Color Scheme
                </h4>
                
                <div class="form-group">
                    <label for="primary_color">Primary Color</label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input 
                            type="color" 
                            id="primary_color" 
                            name="primary_color" 
                            value="<?php echo $settings['primary_color'] ?? '#0066cc'; ?>"
                            style="width: 60px; height: 40px; border: none; cursor: pointer;"
                        >
                        <input 
                            type="text" 
                            id="primary_color_text" 
                            value="<?php echo $settings['primary_color'] ?? '#0066cc'; ?>"
                            readonly
                            style="flex: 1;"
                            class="form-control"
                        >
                    </div>
                    <small class="text-muted">Main brand color used for buttons and headers</small>
                </div>
                
                <div class="form-group">
                    <label for="secondary_color">Secondary Color</label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input 
                            type="color" 
                            id="secondary_color" 
                            name="secondary_color" 
                            value="<?php echo $settings['secondary_color'] ?? '#00a8cc'; ?>"
                            style="width: 60px; height: 40px; border: none; cursor: pointer;"
                        >
                        <input 
                            type="text" 
                            id="secondary_color_text" 
                            value="<?php echo $settings['secondary_color'] ?? '#00a8cc'; ?>"
                            readonly
                            style="flex: 1;"
                            class="form-control"
                        >
                    </div>
                    <small class="text-muted">Secondary accent color</small>
                </div>
                
                <div class="form-group">
                    <label for="accent_color">Accent Color</label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input 
                            type="color" 
                            id="accent_color" 
                            name="accent_color" 
                            value="<?php echo $settings['accent_color'] ?? '#ff6b6b'; ?>"
                            style="width: 60px; height: 40px; border: none; cursor: pointer;"
                        >
                        <input 
                            type="text" 
                            id="accent_color_text" 
                            value="<?php echo $settings['accent_color'] ?? '#ff6b6b'; ?>"
                            readonly
                            style="flex: 1;"
                            class="form-control"
                        >
                    </div>
                    <small class="text-muted">Highlight color for CTAs and important elements</small>
                </div>
                
                <div class="form-group">
                    <label for="text_color">Text Color</label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input 
                            type="color" 
                            id="text_color" 
                            name="text_color" 
                            value="<?php echo $settings['text_color'] ?? '#333333'; ?>"
                            style="width: 60px; height: 40px; border: none; cursor: pointer;"
                        >
                        <input 
                            type="text" 
                            id="text_color_text" 
                            value="<?php echo $settings['text_color'] ?? '#333333'; ?>"
                            readonly
                            style="flex: 1;"
                            class="form-control"
                        >
                    </div>
                    <small class="text-muted">Main text color</small>
                </div>
                
                <div class="form-group">
                    <label for="background_color">Background Color</label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input 
                            type="color" 
                            id="background_color" 
                            name="background_color" 
                            value="<?php echo $settings['background_color'] ?? '#ffffff'; ?>"
                            style="width: 60px; height: 40px; border: none; cursor: pointer;"
                        >
                        <input 
                            type="text" 
                            id="background_color_text" 
                            value="<?php echo $settings['background_color'] ?? '#ffffff'; ?>"
                            readonly
                            style="flex: 1;"
                            class="form-control"
                        >
                    </div>
                    <small class="text-muted">Main background color</small>
                </div>
            </div>
            
            <!-- Typography Settings -->
            <div>
                <h4 style="margin-bottom: 1rem;">
                    <i class="fas fa-font"></i> Typography
                </h4>
                
                <div class="form-group">
                    <label for="heading_font">Heading Font</label>
                    <select id="heading_font" name="heading_font" class="form-control">
                        <option value="Poppins" <?php echo ($settings['heading_font'] ?? 'Poppins') === 'Poppins' ? 'selected' : ''; ?>>Poppins</option>
                        <option value="Montserrat" <?php echo ($settings['heading_font'] ?? '') === 'Montserrat' ? 'selected' : ''; ?>>Montserrat</option>
                        <option value="Raleway" <?php echo ($settings['heading_font'] ?? '') === 'Raleway' ? 'selected' : ''; ?>>Raleway</option>
                        <option value="Playfair Display" <?php echo ($settings['heading_font'] ?? '') === 'Playfair Display' ? 'selected' : ''; ?>>Playfair Display</option>
                        <option value="Roboto" <?php echo ($settings['heading_font'] ?? '') === 'Roboto' ? 'selected' : ''; ?>>Roboto</option>
                    </select>
                    <small class="text-muted">Font for headings and titles</small>
                </div>
                
                <div class="form-group">
                    <label for="body_font">Body Font</label>
                    <select id="body_font" name="body_font" class="form-control">
                        <option value="Inter" <?php echo ($settings['body_font'] ?? 'Inter') === 'Inter' ? 'selected' : ''; ?>>Inter</option>
                        <option value="Open Sans" <?php echo ($settings['body_font'] ?? '') === 'Open Sans' ? 'selected' : ''; ?>>Open Sans</option>
                        <option value="Lato" <?php echo ($settings['body_font'] ?? '') === 'Lato' ? 'selected' : ''; ?>>Lato</option>
                        <option value="Roboto" <?php echo ($settings['body_font'] ?? '') === 'Roboto' ? 'selected' : ''; ?>>Roboto</option>
                        <option value="Source Sans Pro" <?php echo ($settings['body_font'] ?? '') === 'Source Sans Pro' ? 'selected' : ''; ?>>Source Sans Pro</option>
                    </select>
                    <small class="text-muted">Font for body text and paragraphs</small>
                </div>
                
                <!-- Preview -->
                <div style="margin-top: 2rem; padding: 1.5rem; background: var(--light); border-radius: 0.5rem;">
                    <h4 style="margin-bottom: 0.5rem;">Preview</h4>
                    <p class="text-muted" style="margin-bottom: 1rem;">See how your theme looks</p>
                    
                    <div id="preview" style="padding: 1.5rem; background: white; border-radius: 0.5rem;">
                        <h1 id="previewHeading" style="margin-bottom: 0.5rem;">Dr. Amrani Samir</h1>
                        <p id="previewBody">Professional dental care with state-of-the-art technology and compassionate service.</p>
                        <button id="previewButton" style="padding: 0.75rem 1.5rem; border: none; border-radius: 0.5rem; cursor: pointer; font-weight: 500;">
                            Book Appointment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Update color text inputs when color pickers change
    const colorInputs = ['primary_color', 'secondary_color', 'accent_color', 'text_color', 'background_color'];
    colorInputs.forEach(id => {
        const colorInput = document.getElementById(id);
        const textInput = document.getElementById(id + '_text');
        
        colorInput.addEventListener('input', (e) => {
            textInput.value = e.target.value;
            updatePreview();
        });
    });
    
    // Update preview when fonts change
    document.getElementById('heading_font').addEventListener('change', updatePreview);
    document.getElementById('body_font').addEventListener('change', updatePreview);
    
    // Update preview function
    function updatePreview() {
        const primaryColor = document.getElementById('primary_color').value;
        const textColor = document.getElementById('text_color').value;
        const backgroundColor = document.getElementById('background_color').value;
        const headingFont = document.getElementById('heading_font').value;
        const bodyFont = document.getElementById('body_font').value;
        
        const preview = document.getElementById('preview');
        const heading = document.getElementById('previewHeading');
        const body = document.getElementById('previewBody');
        const button = document.getElementById('previewButton');
        
        preview.style.backgroundColor = backgroundColor;
        preview.style.color = textColor;
        heading.style.fontFamily = `'${headingFont}', sans-serif`;
        heading.style.color = primaryColor;
        body.style.fontFamily = `'${bodyFont}', sans-serif`;
        button.style.backgroundColor = primaryColor;
        button.style.color = '#ffffff';
        button.style.fontFamily = `'${bodyFont}', sans-serif`;
    }
    
    // Initial preview update
    updatePreview();
    
    // Save theme
    async function saveTheme() {
        const formData = new FormData(document.getElementById('themeForm'));
        const settings = {};
        
        for (let [key, value] of formData.entries()) {
            settings[key] = value;
        }
        
        try {
            const result = await apiRequest('../api/settings/update.php', 'POST', { settings });
            
            if (result.success) {
                showNotification('Theme saved successfully!', 'success');
            } else {
                showNotification(result.message || 'Failed to save theme', 'error');
            }
        } catch (error) {
            console.error('Save error:', error);
            showNotification('An error occurred while saving', 'error');
        }
    }
    
    // Reset theme
    function resetTheme() {
        if (confirm('Are you sure you want to reset to default theme?')) {
            document.getElementById('primary_color').value = '#0066cc';
            document.getElementById('secondary_color').value = '#00a8cc';
            document.getElementById('accent_color').value = '#ff6b6b';
            document.getElementById('text_color').value = '#333333';
            document.getElementById('background_color').value = '#ffffff';
            document.getElementById('heading_font').value = 'Poppins';
            document.getElementById('body_font').value = 'Inter';
            
            // Update text inputs
            colorInputs.forEach(id => {
                document.getElementById(id + '_text').value = document.getElementById(id).value;
            });
            
            updatePreview();
            showNotification('Theme reset to defaults. Click Save to apply.', 'info');
        }
    }
</script>

<style>
    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid var(--gray-lighter);
        border-radius: var(--radius-md);
        font-size: 0.95rem;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
    }
</style>

<?php include 'includes/footer.php'; ?>
