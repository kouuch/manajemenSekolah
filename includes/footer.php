            </main>
            <!-- End Main Content -->
        </div>
    </div>
    
    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>
    
    <!-- Main JavaScript -->
    <script src="<?php echo asset('js/app.js'); ?>"></script>
    
    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
    
    <?php if (isset($extraJS)): ?>
        <?php echo $extraJS; ?>
    <?php endif; ?>
    
    <?php 
    // Flash messages
    $successMsg = flash('success');
    $errorMsg = flash('error');
    if ($successMsg || $errorMsg): 
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if ($successMsg): ?>
                showToast('<?php echo e($successMsg); ?>', 'success');
            <?php endif; ?>
            <?php if ($errorMsg): ?>
                showToast('<?php echo e($errorMsg); ?>', 'error');
            <?php endif; ?>
        });
    </script>
    <?php endif; ?>
</body>
</html>
