<?php
$user_role = $this->session->userdata('role');
if (!in_array($user_role, ['super_admin', 'hr_admin', 'viewer'])) {
    redirect('admin/dashboard');
}
?>

<div class="container-fluid">

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Resume View</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="resumeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>###</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($resume_data)): ?>
                            <tr>
                                <td>Name:</td>
                                <td><?= $resume_data->name ?></td>
                            </tr>
                            <tr>
                                <td>phone:</td>
                                <td><?= $resume_data->phone ?></td>
                            </tr>
                            <tr>
                                <td>email:</td>
                                <td><?= $resume_data->email ?></td>
                            </tr>
                            <tr>
                                <td>address:</td>
                                <td><?= $resume_data->address ?></td>
                            </tr>
                            <tr>
                                <td>skills:</td>
                                <td>
                                    <?php
                                    $skills = json_decode($resume_data->skills, true);
                                    echo implode(', ', $skills);
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>education:</td>
                                <td><?= $resume_data->education ?></td>
                            </tr>
                            <tr>
                                <td>experience:</td>
                                <td><?= $resume_data->experience ?></td>
                            </tr>
                             <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>