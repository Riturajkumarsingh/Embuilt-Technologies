document.addEventListener('DOMContentLoaded', function() {
    // Desktop dropdown
    const dropdown = document.querySelector('.meesho-dropdown');
    const dropdownToggle = document.querySelector('.meesho-dropdown-toggle');
    const dropdownMenu = document.querySelector('.meesho-dropdown .dropdown-menu');
    
    // Mobile sidebar
    const mobileDropdownOverlay = document.getElementById('mobileDropdownOverlay');
    const mobileDropdownSidebar = document.getElementById('mobileDropdownSidebar');
    const closeMobileDropdown = document.getElementById('closeMobileDropdown');
    
    // Toggle mobile dropdown on click for mobile devices
    dropdownToggle.addEventListener('click', function(e) {
        if (window.innerWidth < 992) {
            e.preventDefault();
            mobileDropdownOverlay.style.display = 'block';
            mobileDropdownSidebar.classList.add('open');
        }
    });
    
    // Handle dropdown positioning on desktop
    if (dropdown && dropdownMenu) {
        dropdown.addEventListener('mouseenter', function() {
            if (window.innerWidth >= 992) {
                // Reset positioning
                dropdownMenu.style.left = '0';
                dropdownMenu.style.right = '0';
                
                // Get viewport dimensions
                const viewportWidth = window.innerWidth;
                const dropdownRect = dropdown.getBoundingClientRect();
                const menuRect = dropdownMenu.getBoundingClientRect();
                
                // Adjust if dropdown goes beyond viewport
                if (menuRect.right > viewportWidth) {
                    const overflow = menuRect.right - viewportWidth;
                    dropdownMenu.style.left = `-${overflow}px`;
                    dropdownMenu.style.right = 'auto';
                }
                
                // Adjust if dropdown goes beyond left edge
                if (menuRect.left < 0) {
                    dropdownMenu.style.left = '0';
                    dropdownMenu.style.right = 'auto';
                }
            }
        });
    }
    
    // Close mobile dropdown
    function closeMobileDropdownFunc() {
        mobileDropdownOverlay.style.display = 'none';
        mobileDropdownSidebar.classList.remove('open');
    }
    
    closeMobileDropdown.addEventListener('click', closeMobileDropdownFunc);
    mobileDropdownOverlay.addEventListener('click', closeMobileDropdownFunc);
});