<!-- Footer -->
<footer class="bg-dark text-light py-5 mt-5 border-top border-secondary">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center">
                    <img src="<?= BASE_URL ?>assets/images/logo.png" alt="Admiraty Hotel" class="site-logo-footer me-2">
                    Admiraty Hotel
                </h5>
                <p class="text-muted">Experience luxury and comfort at its finest. Your dream vacation awaits.</p>
                <div class="social-links">
                    <a href="#" class="text-muted me-3 hover-gold"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-muted me-3 hover-gold"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-muted me-3 hover-gold"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-muted hover-gold"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            
            <div class="col-md-2 mb-4">
                <h5 class="fw-bold mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= BASE_URL ?>" class="text-muted text-decoration-none hover-gold">Home</a></li>
                    <li><a href="<?= BASE_URL ?>#rooms" class="text-muted text-decoration-none hover-gold">Rooms</a></li>
                    <li><a href="<?= BASE_URL ?>#services" class="text-muted text-decoration-none hover-gold">Services</a></li>
                    <li><a href="<?= BASE_URL ?>#contact" class="text-muted text-decoration-none hover-gold">Contact</a></li>
                </ul>
            </div>
            
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-3">Contact Info</h5>
                <p class="text-muted">
                    <i class="fas fa-map-marker-alt text-gold"></i> 123 Luxury Lane, Paradise City<br>
                    <i class="fas fa-phone text-gold"></i> +1 (555) 123-4567<br>
                    <i class="fas fa-envelope text-gold"></i> info@admiraty.com
                </p>
            </div>
            
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-3">Newsletter</h5>
                <form id="newsletterForm">
                    <div class="input-group mb-2">
                        <input type="email" class="form-control bg-secondary border-0 text-light" placeholder="Your email" required>
                        <button class="btn btn-gold text-dark fw-bold" type="submit">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
                <p class="text-muted small">Subscribe to our newsletter for exclusive offers.</p>
            </div>
        </div>
        
        <hr class="border-secondary">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="text-muted mb-0">&copy; 2024 Admiraty Hotel. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="#" class="text-muted text-decoration-none me-3">Privacy Policy</a>
                <a href="#" class="text-muted text-decoration-none">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios@1.6.0/dist/axios.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/main.js"></script>

<!-- Message notification popup -->
<div id="messageToastContainer" style="position:fixed;top:20px;right:20px;z-index:9999;"></div>
<script>
(function() {
    let lastUnreadCount = 0;
    const baseUrl = '<?= BASE_URL ?>';
    
    async function checkMessages() {
        try {
            const response = await axios.get(baseUrl + 'api/check_messages.php', {cache: false});
            if (response.data.status === 'ok') {
                const currentCount = response.data.unread;
                
                // Show notification if unread count increased
                if (currentCount > lastUnreadCount && lastUnreadCount !== 0) {
                    showMessageNotification(response.data.role, currentCount);
                }
                
                lastUnreadCount = currentCount;
            }
        } catch (error) {
            // Silently ignore errors
        }
    }
    
    function showMessageNotification(role, count) {
        const link = role === 'admin' ? 'admin/messages.php' : 'user/messages.php';
        const toastHtml = `
            <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-primary text-white">
                    <i class="fas fa-envelope me-2"></i>
                    <strong class="me-auto">New Message</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    <i class="fas fa-headset me-2"></i>You have <strong>${count}</strong> unread message(s).
                    <a href="${baseUrl}${link}" class="btn btn-sm btn-primary ms-3">View</a>
                </div>
            </div>
        `;
        
        const container = document.getElementById('messageToastContainer');
        const div = document.createElement('div');
        div.innerHTML = toastHtml;
        container.appendChild(div.firstElementChild);
        
        const toast = new bootstrap.Toast(div.firstElementChild);
        toast.show();
        
        // Remove after shown
        setTimeout(() => div.firstElementChild.remove(), 6000);
    }
    
    // Start polling every 8 seconds if user is logged in
    <?php if (is_logged_in() || is_admin()): ?>
    setInterval(checkMessages, 8000);
    // Initial check
    checkMessages();
    <?php endif; ?>
})();
</script>

</body>
</html>
