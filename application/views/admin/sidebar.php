<!-- Sidebar -->
<nav id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-tachometer-alt me-2"></i>Admin Panel</h3>
    </div>
    
    <div class="user-info">
        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
             style="width: 80px; height: 80px;">
            <i class="fas fa-user fa-3x text-white"></i>
        </div>
        <h6 class="mb-1"><?php echo $this->session->userdata('first_name') . ' ' . $this->session->userdata('last_name'); ?></h6>
        <small class="text-muted"><?php echo ucfirst($this->session->userdata('role')); ?></small>
    </div>
    
    <ul class="list-unstyled components">
        <li class="<?php echo ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'dashboard') ? 'active' : ''; ?>">
            <a href="<?php echo base_url('admin/dashboard'); ?>">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
        </li>
        
        <?php if(has_permission('viewer')): ?>
        
        <li class="<?php echo ($this->uri->segment(1) == 'resume') ? 'active' : ''; ?>">
            <a href="<?php echo base_url('resume'); ?>">
                <i class="fas fa-file-pdf"></i>
                Resume Management
            </a>
        </li>
        <?php endif; ?>
        
        <?php if(has_permission('super_admin')): ?>
        <!--<li class="<?php echo ($this->uri->segment(1) == 'users') ? 'active' : ''; ?>">-->
        <!--    <a href="#usersSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">-->
        <!--        <i class="fas fa-user-shield"></i>-->
        <!--        User Management-->
        <!--    </a>-->
        <!--    <ul class="collapse list-unstyled" id="usersSubmenu">-->
        <!--        <li>-->
        <!--            <a href="#">-->
        <!--                <i class="fas fa-list"></i>-->
        <!--                All Users-->
        <!--            </a>-->
        <!--        </li>-->
        <!--        <li>-->
        <!--            <a href="#">-->
        <!--                <i class="fas fa-plus-circle"></i>-->
        <!--                Add User-->
        <!--            </a>-->
        <!--        </li>-->
        <!--        <li>-->
        <!--            <a href="#">-->
        <!--                <i class="fas fa-key"></i>-->
        <!--                Permissions-->
        <!--            </a>-->
        <!--        </li>-->
        <!--    </ul>-->
        <!--</li>-->

        <li class="<?php echo ($this->uri->segment(1) == 'users') ? 'active' : ''; ?>">
            <a href="#resumeSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-file-pdf"></i>
                Resume Management
            </a>
            <ul class="list-unstyled" id="resumeSubmenu">
                <li>
                    <a href="<?php echo base_url('resume/talent_pool'); ?>">
                        <i class="fas fa-list"></i>
                        All Resumes
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url('resume_parse'); ?>">
                        <i class="fas fa-plus-circle"></i>
                        Upload Resume
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url('manually'); ?>">
                        <i class="fas fa-plus-circle"></i>
                        Add Resume
                    </a>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        <!-- <li class="<?php echo ($this->uri->segment(1) == 'staff') ? 'active' : ''; ?>">
            <a href="#staffSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-users"></i>
                Staff Management
            </a>
            <ul class="collapse list-unstyled <?php echo ($this->uri->segment(1) == 'staff') ? 'show' : ''; ?>" id="staffSubmenu">
                <li>
                    <a href="<?php echo base_url('staff'); ?>">
                        <i class="fas fa-list"></i>
                        All Staff
                    </a>
                </li>
                <?php //if(has_permission('hr_admin')): ?>
                <li>
                    <a href="<?php echo base_url('staff/create'); ?>">
                        <i class="fas fa-plus-circle"></i>
                        Add New Staff
                    </a>
                </li>
                <?php //endif; ?>
            </ul>
        </li> -->
        
    </ul>
    
    <div class="sidebar-footer mt-auto p-3 text-center">
        <small class="text-muted">Version 1.0.0</small>
        <div class="mt-2">
            <a href="<?php echo base_url('auth/logout'); ?>" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>