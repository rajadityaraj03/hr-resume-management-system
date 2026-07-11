<?php
// Check if user has permission
$user_role = $this->session->userdata('role');
if (!in_array($user_role, ['super_admin', 'hr_admin'])) {
    redirect('admin/dashboard');
}

?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Update Resume</h1>
        <a href="<?php echo base_url('staff'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Resume Information</h6>
                </div>
                <div class="card-body">
                    <?php echo form_open('resume/edit/' . $resume_data->id); ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="employee_id">Employee ID</label>
                                <input type="text" class="form-control" id="employee_id" name="employee_id" 
                                       value="<?php echo set_value('employee_id', $resume_data->employee_id); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="first_name">Employee Name *</label>
                                <input type="text" class="form-control" id="first_name" name="name" 
                                       value="<?php echo set_value('first_name', $resume_data->name); ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="department">Department</label>
                                <select class="form-control" id="department" name="department">
                                    <option value="">Select Department</option>
                                    <option value="IT" <?php echo set_select('department', 'IT', $resume_data->department == 'IT'); ?>>Information Technology</option>
                                    <option value="HR" <?php echo set_select('department', 'HR', $resume_data->department == 'HR'); ?>>Human Resources</option>
                                    <option value="Finance" <?php echo set_select('department', 'Finance', $resume_data->department == 'Finance'); ?>>Finance</option>
                                    <option value="Marketing" <?php echo set_select('department', 'Marketing', $resume_data->department == 'Marketing'); ?>>Marketing</option>
                                    <option value="Sales" <?php echo set_select('department', 'Sales', $resume_data->department == 'Sales'); ?>>Sales</option>
                                    <option value="Operations" <?php echo set_select('department', 'Operations', $resume_data->department == 'Operations'); ?>>Operations</option>
                                    <option value="Customer Service" <?php echo set_select('department', 'Customer Service', $resume_data->department == 'Customer Service'); ?>>Customer Service</option>
                                    <option value="Administration" <?php echo set_select('department', 'Administration', $resume_data->department == 'Administration'); ?>>Administration</option>
                                    <option value="Research & Development" <?php echo set_select('department', 'Research & Development', $resume_data->department == 'Research & Development'); ?>>Research & Development</option>
                                    <option value="Other" <?php echo set_select('department', 'Other', $resume_data->department == 'Other'); ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="position">Position / Job Title</label>
                                <input type="text" class="form-control" id="position" name="position" 
                                       value="<?php echo set_value('position', $resume_data->position); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="salary">Salary</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" class="form-control" id="salary" name="salary" 
                                           value="<?php echo set_value('salary', $resume_data->salary); ?>" min="0" step="0.01">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="active" <?php echo set_select('status', 'active', $resume_data->status == 'active'); ?>>Active</option>
                                    <option value="inactive" <?php echo set_select('status', 'inactive', $resume_data->status == 'inactive'); ?>>Inactive</option>
                                    <option value="terminated" <?php echo set_select('status', 'terminated', $resume_data->status == 'terminated'); ?>>Terminated</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="<?php echo base_url('resume'); ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                    
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Phone number formatting
    $('#phone').on('input', function() {
        var phone = $(this).val().replace(/\D/g, '');
        if (phone.length == 10) {
            phone = phone.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
            $(this).val(phone);
        }
    });
});
</script>