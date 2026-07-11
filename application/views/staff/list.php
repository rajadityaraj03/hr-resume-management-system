<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <?php if(has_permission('hr_admin')): ?>
        <a href="<?php echo base_url('staff/create'); ?>" class="btn btn-primary btn-icon-split">
            <span class="icon text-white-50">
                <i class="fas fa-plus"></i>
            </span>
            <span class="text">Add New Staff</span>
        </a>
        <?php endif; ?>
    </div>
    
    <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    <?php endif; ?>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Staff List</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($staff as $s): ?>
                        <tr>
                            <td><?php echo $s->id; ?></td>
                            <td><?php echo $s->employee_id; ?></td>
                            <td><?php echo $s->first_name . ' ' . $s->last_name; ?></td>
                            <td><?php echo $s->email; ?></td>
                            <td><?php echo $s->phone; ?></td>
                            <td><?php echo $s->department; ?></td>
                            <td><?php echo $s->position; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $s->status == 'active' ? 'success' : 'danger'; ?>">
                                    <?php echo ucfirst($s->status); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo base_url('staff/view/' . $s->id); ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if(has_permission('hr_admin')): ?>
                                <a href="<?php echo base_url('staff/edit/' . $s->id); ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo base_url('resume/upload/' . $s->id); ?>" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-file-upload"></i>
                                </a>
                                <a href="<?php echo base_url('staff/delete/' . $s->id); ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>