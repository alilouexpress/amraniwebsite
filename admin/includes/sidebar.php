<aside class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-tooth" style="font-size: 2rem; color: var(--primary-color);"></i>
        <h2>Dr. Amrani Samir</h2>
        <p>Dental Clinic CMS</p>
    </div>
    
    <ul class="sidebar-menu">
        <li class="menu-item">
            <a href="index.php" class="menu-link" data-page="dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="theme.php" class="menu-link" data-page="theme">
                <i class="fas fa-palette"></i>
                <span>Theme Customization</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="content.php" class="menu-link" data-page="content">
                <i class="fas fa-edit"></i>
                <span>Content Management</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="media.php" class="menu-link" data-page="media">
                <i class="fas fa-images"></i>
                <span>Media Library</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="services.php" class="menu-link" data-page="services">
                <i class="fas fa-tooth"></i>
                <span>Services</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="cases.php" class="menu-link" data-page="cases">
                <i class="fas fa-images"></i>
                <span>Before/After Cases</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="appointments.php" class="menu-link" data-page="appointments">
                <i class="fas fa-calendar-alt"></i>
                <span>Appointments</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="availability.php" class="menu-link" data-page="availability">
                <i class="fas fa-clock"></i>
                <span>Availability</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="users.php" class="menu-link" data-page="users">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
        </li>
    </ul>
</aside>

<script>
// Highlight active menu item
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop().replace('.php', '') || 'index';
    const menuLinks = document.querySelectorAll('.menu-link');
    
    menuLinks.forEach(link => {
        const page = link.getAttribute('data-page');
        if (page === currentPage || (currentPage === 'index' && page === 'dashboard')) {
            link.classList.add('active');
        }
    });
});
</script>
