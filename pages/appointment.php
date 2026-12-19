<?php
/**
 * Appointment Booking Page Template
 */

// Get services for dropdown
$services = getRows($pdo, "SELECT id, service_name FROM services WHERE is_active = 1 ORDER BY service_name");

// Pre-select service if provided in URL
$selectedService = isset($_GET['service']) ? (int)$_GET['service'] : null;
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h1 class="section-title"><?php echo __('book_appointment', $lang); ?></h1>
            <p class="section-subtitle"><?php echo __('booking_desc', $lang); ?></p>
        </div>
        
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="card">
                <form id="appointmentForm">
                    <div class="form-group">
                        <label for="patient_name"><?php echo __('full_name', $lang); ?> *</label>
                        <input type="text" id="patient_name" name="patient_name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="patient_email"><?php echo __('email_address', $lang); ?> *</label>
                        <input type="email" id="patient_email" name="patient_email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="patient_phone"><?php echo __('phone_number', $lang); ?> *</label>
                        <input type="tel" id="patient_phone" name="patient_phone" class="form-control" required 
                               placeholder="+213 XXX XXX XXX">
                        <small style="color: var(--gray);"><?php echo __('phone_format_hint', $lang); ?></small>
                    </div>
                    
                    <div class="form-group">
                        <label for="service_id"><?php echo __('services', $lang); ?></label>
                        <select id="service_id" name="service_id" class="form-control">
                            <option value=""><?php echo __('select_service', $lang); ?> (<?php echo __('optional', $lang); ?>)</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?php echo $service['id']; ?>" 
                                        <?php echo $selectedService === $service['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($service['service_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="preferred_date"><?php echo __('preferred_date', $lang); ?> *</label>
                        <input type="date" id="preferred_date" name="preferred_date" class="form-control" required 
                               min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="preferred_time"><?php echo __('preferred_time', $lang); ?> *</label>
                        <select id="preferred_time" name="preferred_time" class="form-control" required>
                            <option value=""><?php echo __('select_time', $lang); ?></option>
                            <option value="09:00:00">9:00 AM</option>
                            <option value="09:30:00">9:30 AM</option>
                            <option value="10:00:00">10:00 AM</option>
                            <option value="10:30:00">10:30 AM</option>
                            <option value="11:00:00">11:00 AM</option>
                            <option value="11:30:00">11:30 AM</option>
                            <option value="12:00:00">12:00 PM</option>
                            <option value="14:00:00">2:00 PM</option>
                            <option value="14:30:00">2:30 PM</option>
                            <option value="15:00:00">3:00 PM</option>
                            <option value="15:30:00">3:30 PM</option>
                            <option value="16:00:00">4:00 PM</option>
                            <option value="16:30:00">4:30 PM</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message"><?php echo __('additional_notes', $lang); ?></label>
                        <textarea id="message" name="message" class="form-control" rows="4" 
                                  placeholder="<?php echo __('placeholder_notes', $lang); ?>"></textarea>
                    </div>
                    
                    <div id="formMessage" style="display: none; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;"></div>
                    
                    <button type="submit" class="btn btn-primary btn-block" style="width: 100%;">
                        <i class="fas fa-calendar-check"></i> <?php echo __('book_appointment', $lang); ?>
                    </button>
                </form>
            </div>
            
            <!-- Contact Info -->
            <div style="margin-top: 2rem; text-align: center; padding: 1.5rem; background: var(--light-gray); border-radius: 0.5rem;">
                <h3 style="margin-bottom: 1rem;"><?php echo __('or_contact_directly', $lang); ?></h3>
                <div style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap;">
                    <div>
                        <i class="fas fa-phone" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                        <p style="margin-top: 0.5rem;">
                            <a href="tel:<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>">
                                <?php echo htmlspecialchars($settings['phone'] ?? ''); ?>
                            </a>
                        </p>
                    </div>
                    <div>
                        <i class="fas fa-envelope" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                        <p style="margin-top: 0.5rem;">
                            <a href="mailto:<?php echo htmlspecialchars($settings['email'] ?? ''); ?>">
                                <?php echo htmlspecialchars($settings['email'] ?? ''); ?>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('appointmentForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value;
    });
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const formMessage = document.getElementById('formMessage');
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <?php echo __('booking_loading', $lang); ?>';
    
    try {
        const response = await fetch('api/appointments/create.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            formMessage.style.display = 'block';
            formMessage.style.backgroundColor = '#d4edda';
            formMessage.style.color = '#155724';
            formMessage.style.border = '1px solid #c3e6cb';
            formMessage.innerHTML = '<i class="fas fa-check-circle"></i> ' + result.message;
            
            // Reset form
            e.target.reset();
        } else {
            formMessage.style.display = 'block';
            formMessage.style.backgroundColor = '#f8d7da';
            formMessage.style.color = '#721c24';
            formMessage.style.border = '1px solid #f5c6cb';
            formMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + result.message;
        }
    } catch (error) {
        console.error('Booking error:', error);
        formMessage.style.display = 'block';
        formMessage.style.backgroundColor = '#f8d7da';
        formMessage.style.color = '#721c24';
        formMessage.style.border = '1px solid #f5c6cb';
        formMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> An error occurred. Please try again.';
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-calendar-check"></i> <?php echo __('book_appointment', $lang); ?>';
    }
});
</script>
