<?php
if (!$staff) {
    redirect('staff');
}

$user_role = $this->session->userdata('role');
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Staff Details</h1>
        <div>
            <a href="<?php echo base_url('staff'); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <?php if (in_array($user_role, ['super_admin', 'hr_admin'])): ?>
            <a href="<?php echo base_url('staff/edit/' . $staff->id); ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="<?php echo base_url('resume/upload/' . $staff->id); ?>" class="btn btn-info">
                <i class="fas fa-file-upload"></i> Upload Resume
            </a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="row">
        <!-- Staff Information -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Personal Information</h6>
                    <span class="badge badge-<?php 
                        echo ($staff->status == 'active') ? 'success' : 
                             (($staff->status == 'inactive') ? 'warning' : 'danger'); 
                    ?> text-capitalize">
                        <?php echo $staff->status; ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Employee ID:</th>
                                    <td><?php echo $staff->employee_id ?: 'Not assigned'; ?></td>
                                </tr>
                                <tr>
                                    <th>Full Name:</th>
                                    <td><strong><?php echo $staff->first_name . ' ' . $staff->last_name; ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td><?php echo $staff->email; ?></td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td><?php echo $staff->phone ?: 'Not provided'; ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Department:</th>
                                    <td><?php echo $staff->department ?: 'Not assigned'; ?></td>
                                </tr>
                                <tr>
                                    <th>Position:</th>
                                    <td><?php echo $staff->position ?: 'Not specified'; ?></td>
                                </tr>
                                <tr>
                                    <th>Hire Date:</th>
                                    <td><?php echo $staff->hire_date ? date('M d, Y', strtotime($staff->hire_date)) : 'Not set'; ?></td>
                                </tr>
                                <tr>
                                    <th>Salary:</th>
                                    <td><?php echo $staff->salary ? '$' . number_format($staff->salary, 2) : 'Not disclosed'; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Address Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Address Information</h6>
                </div>
                <div class="card-body">
                    <?php if($staff->address || $staff->city || $staff->state || $staff->country): ?>
                    <address>
                        <?php if($staff->address): ?>
                        <?php echo $staff->address; ?><br>
                        <?php endif; ?>
                        
                        <?php if($staff->city): ?>
                        <?php echo $staff->city; ?>,
                        <?php endif; ?>
                        
                        <?php if($staff->state): ?>
                        <?php echo $staff->state; ?><br>
                        <?php endif; ?>
                        
                        <?php if($staff->zip_code): ?>
                        <?php echo $staff->zip_code; ?><br>
                        <?php endif; ?>
                        
                        <?php if($staff->country): ?>
                        <?php echo $staff->country; ?>
                        <?php endif; ?>
                    </address>
                    <?php else: ?>
                    <p class="text-muted">No address information provided.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Sidebar - Additional Info -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if (in_array($user_role, ['super_admin', 'hr_admin'])): ?>
                        <a href="<?php echo base_url('staff/edit/' . $staff->id); ?>" class="btn btn-warning btn-block">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                        <a href="<?php echo base_url('resume/upload/' . $staff->id); ?>" class="btn btn-info btn-block">
                            <i class="fas fa-file-upload"></i> Upload Resume
                        </a>
                        <a href="<?php echo base_url('resume/index/' . $staff->id); ?>" class="btn btn-secondary btn-block">
                            <i class="fas fa-file-pdf"></i> View Resumes
                        </a>
                        <?php endif; ?>
                        <button class="btn btn-success btn-block" onclick="window.print()">
                            <i class="fas fa-print"></i> Print Profile
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- System Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">System Information</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th>Created:</th>
                            <td><?php echo date('M d, Y', strtotime($staff->created_at)); ?></td>
                        </tr>
                        <tr>
                            <th>Last Updated:</th>
                            <td><?php echo date('M d, Y', strtotime($staff->updated_at)); ?></td>
                        </tr>
                        <tr>
                            <th>Record ID:</th>
                            <td><code><?php echo $staff->id; ?></code></td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <!-- Status Update -->
            <?php if (in_array($user_role, ['super_admin', 'hr_admin'])): ?>
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Update Status</h6>
                </div>
                <div class="card-body">
                    <form action="<?php echo base_url('staff/update_status/' . $staff->id); ?>" method="post" class="status-form">
                        <div class="form-group">
                            <select class="form-control" name="status">
                                <option value="active" <?php echo $staff->status == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $staff->status == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                <option value="terminated" <?php echo $staff->status == 'terminated' ? 'selected' : ''; ?>>Terminated</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-sync"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.address-container {
    line-height: 1.8;
}
.table-borderless th {
    font-weight: 600;
    color: #6c757d;
}
.table-borderless td {
    color: #333;
}
</style>

<script>
$(document).ready(function() {
    // Status update form submission
    $('.status-form').on('submit', function(e) {
        e.preventDefault();
        if (confirm('Are you sure you want to update the status?')) {
            this.submit();
        }
    });
});
</script>