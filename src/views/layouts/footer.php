<?php
/**
 * Footer Layout - Modern Responsive Footer
 */
?>
    </main>

    <!-- Modern Footer -->
    <footer class="bg-gray-900 text-gray-300 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div>
                    <h3 class="text-white font-bold mb-3">🏥 Hospital MS</h3>
                    <p class="text-sm text-gray-400">Professional hospital management system for modern healthcare facilities.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Products</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white smooth-transition">Patient Management</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Appointments</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Billing System</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Lab Management</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Support</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white smooth-transition">Documentation</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">FAQs</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white smooth-transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Security</a></li>
                        <li><a href="#" class="hover:text-white smooth-transition">Compliance</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-sm text-gray-400">&copy; 2026 Hospital Management System. All rights reserved. | HIPAA Compliant</p>
                <div class="flex gap-4">
                    <a href="#" class="text-gray-400 hover:text-white smooth-transition text-sm">Twitter</a>
                    <a href="#" class="text-gray-400 hover:text-white smooth-transition text-sm">Facebook</a>
                    <a href="#" class="text-gray-400 hover:text-white smooth-transition text-sm">LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <!-- Custom JavaScript -->
    <script src="<?php echo ASSET_URL; ?>js/main.js"></script>
    
    <!-- Mobile Menu & Theme Toggle Script -->
    <script>
        // Mobile Menu Toggle
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        
        if (mobileMenuToggle && mobileMenu) {
            mobileMenuToggle.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Close mobile menu when a link is clicked
        const mobileMenuLinks = document.querySelectorAll('#mobileMenu a');
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // Theme Toggle
        const themeToggle = document.getElementById('themeToggle');
        const htmlElement = document.documentElement;
        
        // Load saved theme preference
        const savedTheme = localStorage.getItem('theme') || 'light';
        if (savedTheme === 'dark') {
            htmlElement.setAttribute('data-theme', 'dark');
            htmlElement.classList.add('dark');
            if (themeToggle) themeToggle.textContent = '☀️';
        }
        
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                const isDark = htmlElement.getAttribute('data-theme') === 'dark';
                const newTheme = isDark ? 'light' : 'dark';
                
                htmlElement.setAttribute('data-theme', newTheme);
                if (newTheme === 'dark') {
                    htmlElement.classList.add('dark');
                    themeToggle.textContent = '☀️';
                } else {
                    htmlElement.classList.remove('dark');
                    themeToggle.textContent = '🌙';
                }
                
                localStorage.setItem('theme', newTheme);
            });
        }
    </script>
</body>
</html>
