<?php
$user_role = $this->session->userdata('role');
if (!in_array($user_role, ['super_admin', 'hr_admin'])) {
    redirect('admin/dashboard');
}

if (!$staff) {
    redirect('staff');
}
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Upload Resume for <?php echo $staff->first_name . ' ' . $staff->last_name; ?></h1>
        <a href="<?php echo base_url('resume/index/' . $staff->id); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Resumes
        </a>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Upload Resume</h6>
                </div>
                <div class="card-body">
                    <?php echo form_open_multipart('resume/upload/' . $staff->id); ?>
                    
                    <div class="form-group">
                        <label for="resume_file">Select Resume File *</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="resume_file" name="resume_file" required accept=".pdf,.doc,.docx">
                            <label class="custom-file-label" for="resume_file">Choose file (PDF, DOC, DOCX)</label>
                        </div>
                        <small class="form-text text-muted">
                            Maximum file size: 2MB. Allowed types: PDF, DOC, DOCX
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description (Optional)</label>
                        <textarea class="form-control" id="description" name="description" rows="3" 
                                  placeholder="E.g., Updated resume with new experience, Cover letter, etc."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Upload Guidelines:</h6>
                        <ul class="mb-0">
                            <li>File must not exceed 2MB in size</li>
                            <li>Only PDF, DOC, and DOCX files are allowed</li>
                            <li>Make sure the file is not password protected</li>
                            <li>Recommended: Name the file as "FirstName_LastName_Resume.pdf"</li>
                        </ul>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload Resume
                        </button>
                        <a href="<?php echo base_url('resume/index/' . $staff->id); ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                    
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Staff Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Staff Information</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-user fa-2x text-white"></i>
                        </div>
                        <h5><?php echo $staff->first_name . ' ' . $staff->last_name; ?></h5>
                        <p class="text-muted mb-1"><?php echo $staff->position ?: 'Position not set'; ?></p>
                        <p class="text-muted"><?php echo $staff->department ?: 'Department not set'; ?></p>
                    </div>
                    
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th>Employee ID:</th>
                            <td><?php echo $staff->employee_id ?: 'Not assigned'; ?></td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td><?php echo $staff->email; ?></td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td><?php echo $staff->phone ?: 'Not provided'; ?></td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge badge-<?php 
                                    echo ($staff->status == 'active') ? 'success' : 
                                         (($staff->status == 'inactive') ? 'warning' : 'danger'); 
                                ?>">
                                    <?php echo ucfirst($staff->status); ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <!-- File Preview -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">File Preview</h6>
                </div>
                <div class="card-body text-center">
                    <div id="filePreview">
                        <i class="fas fa-file-upload fa-4x text-muted mb-3"></i>
                        <p class="text-muted">No file selected</p>
                        <p class="small">Select a file to see preview here</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // File input label update
    $('.custom-file-input').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
        
        // Show file preview
        var file = this.files[0];
        if (file) {
            var fileSize = (file.size / 1024).toFixed(2);
            var fileType = file.type;
            var fileIcon = getFileIcon(fileType);
            
            $('#filePreview').html(
                '<div class="alert alert-info">' +
                '<i class="' + fileIcon + ' fa-3x mb-2"></i><br>' +
                '<strong>' + fileName + '</strong><br>' +
                '<small>Size: ' + fileSize + ' KB</small><br>' +
                '<small>Type: ' + fileType + '</small>' +
                '</div>'
            );
        }
    });
    
    function getFileIcon(fileType) {
        if (fileType === 'application/pdf') {
            return 'fas fa-file-pdf text-danger';
        } else if (fileType === 'application/msword' || 
                   fileType === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
            return 'fas fa-file-word text-primary';
        } else {
            return 'fas fa-file text-secondary';
        }
    }
    
    // Form validation
    $('form').on('submit', function() {
        var fileInput = $('#resume_file')[0];
        if (fileInput.files.length === 0) {
            alert('Please select a file to upload.');
            return false;
        }
        
        var file = fileInput.files[0];
        var maxSize = 2 * 1024 * 1024; // 2MB in bytes
        
        if (file.size > maxSize) {
            alert('File size exceeds 2MB limit. Please choose a smaller file.');
            return false;
        }
        
        // Check file type
        var allowedTypes = ['application/pdf', 'application/msword', 
                           'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if (!allowedTypes.includes(file.type)) {
            alert('Only PDF, DOC, and DOCX files are allowed.');
            return false;
        }
        
        return true;
    });
});
</script>