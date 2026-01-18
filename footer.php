    </main>
    
    <!-- Developer Signature -->
    <div class="dev-signature">
        <span>Developed by: Rodel Vincent B. Gamboa 6DWEB</span>
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>MyBank Philippines</h3>
                <p>123 Bank Street, Makati City</p>
                <p>Phone: (02) 8888-9999</p>
                <p>Email: info@mybank.ph</p>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="bank.php">Account Summary</a></li>
                    <li><a href="#">Online Banking</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Banking Hours</h3>
                <p>Monday-Friday: 9:00 AM - 5:00 PM</p>
                <p>Saturday: 9:00 AM - 1:00 PM</p>
                <p>24/7 Online Banking</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> MyBank Philippines. All Rights Reserved.</p>
            <p class="dev-credit">System Developed by: <strong>Rodel Vincent B. Gamboa 6DWEB</strong></p>
        </div>
    </footer>
    
    <!-- Simple JavaScript for better UX -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effect to table rows
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = 'rgba(255, 255, 255, 0.05)';
                });
                row.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = '';
                });
            });
            
            // Update timestamp every minute
            function updateTime() {
                const now = new Date();
                const timeElements = document.querySelectorAll('.timestamp');
                if (timeElements.length > 0) {
                    timeElements.forEach(el => {
                        el.textContent = now.toLocaleString('en-PH');
                    });
                }
            }
            
            // Update every minute
            setInterval(updateTime, 60000);
        });
    </script>
</body>
</html>