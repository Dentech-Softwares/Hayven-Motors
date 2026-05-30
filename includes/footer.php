    <footer class="footer-info">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div>
                    <h3 style="margin-bottom: 1rem; color: #fb7185;">Hayven Motors</h3>
                    <p style="color: #cbd5e1; font-size: 0.9rem;">Professional Car Selling Management System. Find your dream car or sell your vehicle with ease.</p>
                </div>
                <div>
                    <h4 style="margin-bottom: 1rem; color: #fb7185;">Quick Links</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem;">
                        <li><a href="<?php echo getBaseUrl(); ?>index.php" style="color: #cbd5e1; text-decoration: none;">Browse Cars</a></li>
                        <li><a href="<?php echo getBaseUrl(); ?>auth/register.php" style="color: #cbd5e1; text-decoration: none;">Register to Sell</a></li>
                        <li><a href="<?php echo getBaseUrl(); ?>auth/login.php" style="color: #cbd5e1; text-decoration: none;">Login</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="margin-bottom: 1rem; color: #fb7185;">Contact Us</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; color: #cbd5e1;">
                        <li><i class="fas fa-phone" style="width: 20px;"></i> 0720601394 / 0101965519</li>
                        <li><i class="fas fa-envelope" style="width: 20px;"></i> hayvenmotors.co.ke</li>
                        <li><i class="fas fa-map-marker-alt" style="width: 20px;"></i> Westlands, Nairobi</li>
                    </ul>
                </div>
            </div>
            <div style="margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid #334155; display: flex; justify-content: space-between; align-items: center; color: #94a3b8; font-size: 0.8rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    &copy; <?php echo date('Y'); ?> Hayven Motors. All rights reserved.
                </div>
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <img src="<?php echo getBaseUrl(); ?>d.png" alt="Dentech" style="width: 25px; height: 25px; border-radius: 50%;">
                    <span class="shimmer-text" style="font-size: 1rem; letter-spacing: 0.5px;">Developed by Dentech Softwares</span>
                </div>
            </div>
        </div>
    </footer>
    <script>
        // Smooth hover effects and other JS can go here
    </script>
</body>
</html>
