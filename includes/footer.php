    <footer class="footer-info">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div>
                    <h3 style="margin-bottom: 1rem; color: #60a5fa;">Hayven Motors</h3>
                    <p style="color: #cbd5e1; font-size: 0.9rem;">Professional Car Selling Management System. Find your dream car or sell your vehicle with ease.</p>
                </div>
                <div>
                    <h4 style="margin-bottom: 1rem; color: #60a5fa;">Quick Links</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem;">
                        <li><a href="<?php echo getBaseUrl(); ?>index.php" style="color: #cbd5e1; text-decoration: none;">Browse Cars</a></li>
                        <li><a href="<?php echo getBaseUrl(); ?>auth/register.php" style="color: #cbd5e1; text-decoration: none;">Register to Sell</a></li>
                        <li><a href="<?php echo getBaseUrl(); ?>auth/login.php" style="color: #cbd5e1; text-decoration: none;">Login</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="margin-bottom: 1rem; color: #60a5fa;">Contact Us</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; color: #cbd5e1;">
                        <li><i class="fas fa-phone" style="width: 20px;"></i> 0720601394 / 0101965519</li>
                        <li><i class="fas fa-envelope" style="width: 20px;"></i> hayvenmotors.co.ke</li>
                        <li><i class="fas fa-map-marker-alt" style="width: 20px;"></i> Westlands, Nairobi</li>
                    </ul>
                </div>
            </div>
            <div style="margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid #334155; text-align: center; color: #94a3b8; font-size: 0.8rem;">
                &copy; <?php echo date('Y'); ?> Hayven Motors. All rights reserved.
            </div>
        </div>
    </footer>
    <script>
        // Smooth hover effects and other JS can go here
    </script>
</body>
</html>
