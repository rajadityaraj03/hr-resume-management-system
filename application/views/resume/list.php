<?php
$user_role = $this->session->userdata('role');
if (!in_array($user_role, ['super_admin', 'hr_admin', 'viewer'])) {
    redirect('admin/dashboard');
}
?>

<style>
    .sidebar {
        display: none;
    }
    .action_column a{
        margin: 0px 3px;
    }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <!-- <h1 class="h3 mb-0 text-gray-800">
            <?php echo isset($staff) ? 'Resumes for ' . $staff->first_name . ' ' . $staff->last_name : 'Resume Management'; ?>
        </h1> -->
        <?php if (isset($staff) && in_array($user_role, ['super_admin', 'hr_admin'])): ?>
        <a href="<?php echo base_url('resume/upload/' . $staff->id); ?>" class="btn btn-primary">
            <i class="fas fa-upload"></i> Upload New Resume
        </a>
        <?php endif; ?>
    </div>
    
    
    <div class="card shadow mb-4">
        <div class="card-body">
            <?php echo form_open('resume/edit/' . $resume_data->id); ?>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="employee_id">Search by Name/Mobile</label>
                        <input type="text" class="form-control" id="employee_id" name="employee_id" 
                               value="<?php echo set_value('employee_id', $resume_data->employee_id); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="first_name">Select City</label>
                        <select class="form-control" id="City" name="City">
                            <option value="active" <?php echo set_select('status', 'active', $resume_data->status == 'active'); ?>>Active</option>
                            <option value="inactive" <?php echo set_select('status', 'inactive', $resume_data->status == 'inactive'); ?>>Inactive</option>
                            <option value="terminated" <?php echo set_select('status', 'terminated', $resume_data->status == 'terminated'); ?>>Terminated</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="first_name">Select State</label>
                        <select class="form-control" id="City" name="City">
                            <option value="active" <?php echo set_select('status', 'active', $resume_data->status == 'active'); ?>>Active</option>
                            <option value="inactive" <?php echo set_select('status', 'inactive', $resume_data->status == 'inactive'); ?>>Inactive</option>
                            <option value="terminated" <?php echo set_select('status', 'terminated', $resume_data->status == 'terminated'); ?>>Terminated</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="first_name">Select Status</label>
                        <select class="form-control" id="City" name="City">
                            <option value="active" <?php echo set_select('status', 'active', $resume_data->status == 'active'); ?>>Active</option>
                            <option value="inactive" <?php echo set_select('status', 'inactive', $resume_data->status == 'inactive'); ?>>Inactive</option>
                            <option value="terminated" <?php echo set_select('status', 'terminated', $resume_data->status == 'terminated'); ?>>Terminated</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="first_name">Select Position</label>
                        <select class="form-control" id="City" name="City">
                            <option value="active" <?php echo set_select('status', 'active', $resume_data->status == 'active'); ?>>Active</option>
                            <option value="inactive" <?php echo set_select('status', 'inactive', $resume_data->status == 'inactive'); ?>>Inactive</option>
                            <option value="terminated" <?php echo set_select('status', 'terminated', $resume_data->status == 'terminated'); ?>>Terminated</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="first_name">Select Department</label>
                        <select class="form-control" id="City" name="City">
                            <option value="active" <?php echo set_select('status', 'active', $resume_data->status == 'active'); ?>>Active</option>
                            <option value="inactive" <?php echo set_select('status', 'inactive', $resume_data->status == 'inactive'); ?>>Inactive</option>
                            <option value="terminated" <?php echo set_select('status', 'terminated', $resume_data->status == 'terminated'); ?>>Terminated</option>
                        </select>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"> Filter</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
                
                
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Resume List</h6>
        </div>
        <div class="card-body">
            <?php if(empty($resumes)): ?>
            <div class="text-center py-5">
                <i class="fas fa-file-pdf fa-4x text-muted mb-3"></i>
                <h5>No resumes found</h5>
                <p class="text-muted">No resumes have been uploaded yet.</p>
                <?php if (isset($staff) && in_array($user_role, ['super_admin', 'hr_admin'])): ?>
                <a href="<?php echo base_url('resume/upload/' . $staff->id); ?>" class="btn btn-primary mt-2">
                    <i class="fas fa-upload"></i> Upload First Resume
                </a>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="resumeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($resumes as $index => $resume): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo $resume->name; ?></td>
                                <td><?php echo $resume->phone; ?></td>
                                <td><?php echo $resume->email; ?></td>
                                <td><?php echo $resume->address; ?></td>
                                <td><?php echo $resume->position; ?></td>
                                <td><?php echo $resume->department; ?></td>
                                <td><?php echo $resume->status; ?></td>
                                <td><?php echo $resume->created_at; ?></td>
                                <td class="action_column">
                                    <a href="<?php echo base_url('resume/view/' . $resume->id); ?>" title="View">
                                        <i class="fas fa-eye" style="color: green;"></i>
                                    </a>
                                    <a href="<?= base_url('resume_parse/edit/'.$resume->id) ?>" title="Edit">
                                        <i class="fas fa-edit" style="color: blue;"></i>
                                    </a>
                                    <?php if(has_permission('hr_admin')): ?>
                                    <a href="<?php echo base_url('resume/delete/' . $resume->id); ?>" title="Delete" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash" style="color: red;"></i>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#resumeTable').DataTable({
        "pageLength": 10,
        "ordering": true,
        "order": [[0, 'asc']],
        "responsive": true
    });
    
    $('.confirm-delete').on('click', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        if (confirm('Are you sure you want to delete this resume? This action cannot be undone.')) {
            window.location.href = url;
        }
    });
});
</script>