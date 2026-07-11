<?php
// Check if user has permission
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
        <h1 class="h3 mb-0 text-gray-800">Edit Staff Member</h1>
        <a href="<?php echo base_url('staff'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Staff Information</h6>
                </div>
                <div class="card-body">
                    <?php echo form_open('staff/edit/' . $staff->id); ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="employee_id">Employee ID</label>
                                <input type="text" class="form-control" id="employee_id" name="employee_id" 
                                       value="<?php echo set_value('employee_id', $staff->employee_id); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="hire_date">Hire Date</label>
                                <input type="date" class="form-control" id="hire_date" name="hire_date" 
                                       value="<?php echo set_value('hire_date', $staff->hire_date); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="first_name">First Name *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                       value="<?php echo set_value('first_name', $staff->first_name); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_name">Last Name *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                       value="<?php echo set_value('last_name', $staff->last_name); ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo set_value('email', $staff->email); ?>" readonly style="background-color: #f8f9fa;">
                                <small class="text-muted">Email cannot be changed</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" class="form-control" id="phone" name="phone" 
                                       value="<?php echo set_value('phone', $staff->phone); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="department">Department</label>
                                <select class="form-control" id="department" name="department">
                                    <option value="">Select Department</option>
                                    <option value="IT" <?php echo set_select('department', 'IT', $staff->department == 'IT'); ?>>Information Technology</option>
                                    <option value="HR" <?php echo set_select('department', 'HR', $staff->department == 'HR'); ?>>Human Resources</option>
                                    <option value="Finance" <?php echo set_select('department', 'Finance', $staff->department == 'Finance'); ?>>Finance</option>
                                    <option value="Marketing" <?php echo set_select('department', 'Marketing', $staff->department == 'Marketing'); ?>>Marketing</option>
                                    <option value="Sales" <?php echo set_select('department', 'Sales', $staff->department == 'Sales'); ?>>Sales</option>
                                    <option value="Operations" <?php echo set_select('department', 'Operations', $staff->department == 'Operations'); ?>>Operations</option>
                                    <option value="Customer Service" <?php echo set_select('department', 'Customer Service', $staff->department == 'Customer Service'); ?>>Customer Service</option>
                                    <option value="Administration" <?php echo set_select('department', 'Administration', $staff->department == 'Administration'); ?>>Administration</option>
                                    <option value="Research & Development" <?php echo set_select('department', 'Research & Development', $staff->department == 'Research & Development'); ?>>Research & Development</option>
                                    <option value="Other" <?php echo set_select('department', 'Other', $staff->department == 'Other'); ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="position">Position / Job Title</label>
                                <input type="text" class="form-control" id="position" name="position" 
                                       value="<?php echo set_value('position', $staff->position); ?>">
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
                                           value="<?php echo set_value('salary', $staff->salary); ?>" min="0" step="0.01">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="active" <?php echo set_select('status', 'active', $staff->status == 'active'); ?>>Active</option>
                                    <option value="inactive" <?php echo set_select('status', 'inactive', $staff->status == 'inactive'); ?>>Inactive</option>
                                    <option value="terminated" <?php echo set_select('status', 'terminated', $staff->status == 'terminated'); ?>>Terminated</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <h5 class="mt-4 mb-3">Address Information</h5>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2"><?php echo set_value('address', $staff->address); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" class="form-control" id="city" name="city" 
                                       value="<?php echo set_value('city', $staff->city); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="state">State/Province</label>
                                <input type="text" class="form-control" id="state" name="state" 
                                       value="<?php echo set_value('state', $staff->state); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="zip_code">Zip/Postal Code</label>
                                <input type="text" class="form-control" id="zip_code" name="zip_code" 
                                       value="<?php echo set_value('zip_code', $staff->zip_code); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="country">Country</label>
                        <select class="form-control" id="country" name="country">
                            <option value="">Select Country</option>
                            <option value="USA" <?php echo set_select('country', 'USA', $staff->country == 'USA'); ?>>United States</option>
                            <option value="UK" <?php echo set_select('country', 'UK', $staff->country == 'UK'); ?>>United Kingdom</option>
                            <option value="Canada" <?php echo set_select('country', 'Canada', $staff->country == 'Canada'); ?>>Canada</option>
                            <option value="Australia" <?php echo set_select('country', 'Australia', $staff->country == 'Australia'); ?>>Australia</option>
                            <option value="India" <?php echo set_select('country', 'India', $staff->country == 'India'); ?>>India</option>
                            <option value="Germany" <?php echo set_select('country', 'Germany', $staff->country == 'Germany'); ?>>Germany</option>
                            <option value="France" <?php echo set_select('country', 'France', $staff->country == 'France'); ?>>France</option>
                            <option value="Other" <?php echo set_select('country', 'Other', $staff->country == 'Other'); ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Staff Member
                        </button>
                        <a href="<?php echo base_url('staff'); ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <a href="<?php echo base_url('staff/delete/' . $staff->id); ?>" 
                           class="btn btn-danger float-right"
                           onclick="return confirm('Are you sure you want to delete this staff member? This action cannot be undone.')">
                            <i class="fas fa-trash"></i> Delete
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