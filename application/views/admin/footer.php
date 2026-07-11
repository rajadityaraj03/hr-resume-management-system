                </div><!-- /.container-fluid -->
            </div><!-- End of Main Content -->
            
            
        </div><!-- End of Content Wrapper -->
    </div><!-- End of Page Wrapper -->
    
    <!-- Footer -->
    <footer class="sticky-footer bg-white">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>Copyright &copy; <?php echo date('Y'); ?> Admin Panel. All rights reserved.</span>
            </div>
        </div>
    </footer>
    
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Bootstrap JS for dropdowns (needed for sidebar) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    
    <!-- DataTables JS -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Custom Admin JS -->
    <script>
        $(document).ready(function() {
            // Initialize DataTables
            $('#dataTable').DataTable({
                "pageLength": 10,
                "ordering": true,
                "responsive": true,
                "language": {
                    "search": "_INPUT_",
                    "searchPlaceholder": "Search..."
                }
            });
            
            // Sidebar toggle functionality
            $('#sidebarToggleTop').on('click', function(e) {
                e.preventDefault();
                $('body').toggleClass('sidebar-toggled');
                $('.sidebar').toggleClass('toggled');
            });
            
            // Toggle sidebar on mobile
            $('[data-toggle="collapse"]').on('click', function() {
                if ($(window).width() <= 768) {
                    $('.sidebar').addClass('toggled');
                }
            });
            
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Confirm before delete
            $('.confirm-delete').on('click', function() {
                return confirm('Are you sure you want to delete this item?');
            });
            
            // Form validation enhancement
            $('form').on('submit', function() {
                $(this).find('button[type="submit"]').prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...'
                );
            });
            
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
        });
        
        // Function to format phone numbers
        function formatPhoneNumber(phone) {
            phone = phone.replace(/[^\d]/g, '');
            if (phone.length == 10) {
                return phone.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
            }
            return phone;
        }
        
        // Function to format date
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('en-US', options);
        }
        
        // File upload preview (for future enhancements)
        function previewFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#filePreview').html(
                        '<div class="alert alert-info">' +
                        'File selected: ' + input.files[0].name + ' (' + 
                        Math.round(input.files[0].size / 1024) + ' KB)' +
                        '</div>'
                    );
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>