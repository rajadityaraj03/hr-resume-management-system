<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$user_role = $this->session->userdata('role');
if (!in_array($user_role, ['super_admin', 'hr_admin'])) {
    redirect('admin/dashboard');
}

?>
<style>
.btn-danger {
    color: #fff;
    background-color: red;
    border-color: red;
    position: relative;
    top: 25px;
}
.select2-container--default .select2-selection--single  {
    line-height: 28px;
    padding: 2px 10px;
    margin: 0;
    height: 42px !important;
    border: 1.8px solid #3F51B5!important;
    border-radius: 5px;
}
.select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: #000000b8 !important;
    font-size: 15px;
}

    body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #ffffff;
}

/* Wrapper */
.resume-wrapper {
    width: 95%;
    max-width: 1300px;
    margin: 20px auto 40px;
}

/* Title */
.page-title {
    font-size: 26px;
    font-weight: 500;
    margin-bottom: 30px;
    position: relative;
}

.page-title::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -10px;
    width: 100%;
    height: 3px;
    background: linear-gradient(
        to right,
        #7cb342,
        #ffa726,
        #ef5350,
        #ab47bc,
        #42a5f5
    );
}

/* Form */
.resume-form {
    margin-top: 30px;
}

/* Rows */
.form-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-bottom: 22px;
}

/* Group */
.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 6px;
    color: #000;
}

/* Inputs */
.form-group input,
.form-group select {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    font-size: 14px;
    border-radius: 6px;
    border: 1.8px solid #3F51B5;
    outline: none;
    background: #fff;
}

/* Focus */
.form-group input:focus,
.form-group select:focus {
    /*border-color: #0f8c8c;*/
}

/* File input */
input[type="file"] {
    padding: 6px;
}

/* Button */
.btn-register {
    width: 100%;
    background: #009e9e;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    border: none;
    padding: 14px;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 25px;
}

.btn-register:hover {
    background: #007f7f;
}

/* Responsive */
@media (max-width: 992px) {
    .form-row {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>
<div class="container-fluid">
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="resume-wrapper">
                        <form method="post" action="<?= isset($resume) && $resume ? site_url('resume_parse/update/'.$resume->id) : site_url('resume_parse/save_manual'); ?>">
                    
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Full Name *</label>
                                    <input type="text" name="name" value="<?= $resume->name ?? '' ?>" class="form-control" onkeypress="return onlyAlphabets(event)" required>
                                </div>
                    
                                <div class="form-group">
                                    <label>Mobile No *</label>
                                    <input type="text" name="phone" value="<?= $resume->phone ?? '' ?>" class="form-control" maxlength="10" size="10" onkeypress="return isNumberKey(event,this)" required>
                                </div>
                    
                                <div class="form-group">
                                    <label>WhatsApp No *</label>
                                    <input type="text" name="whatsapp_no" value="<?= $resume->whatsapp_no ?? '' ?>" class="form-control" maxlength="10" size="10" onkeypress="return isNumberKey(event,this)" required>
                                </div>
                            
                                <div class="form-group">
                                    <label>Email Address *</label>
                                    <input type="email" name="email" value="<?= $resume->email ?? '' ?>" class="form-control" required>
                                </div>
                    
                                <div class="form-group">
                                    <label>Address *</label>
                                    <input type="text" name="address" value="<?= $resume->address ?? '' ?>" class="form-control" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Select Communication Skill *</label>
                                    <select name="communication_skill">
                                        <option value="">Select Communication Skill</option>
                                        <option value="Good Communication Skill"
                                            <?= (!empty($resume->communication_skill) && $resume->communication_skill == 'Good Communication Skill') ? 'selected' : '' ?>>
                                            Good Communication Skill
                                        </option>
                                        <option value="Average"
                                            <?= (!empty($resume->communication_skill) && $resume->communication_skill == 'Average') ? 'selected' : '' ?>>
                                            Average
                                        </option>
                                    </select>
                                </div>
                    
                                <div class="form-group">
                                    <label>Select City / Town *</label>
                                    <select name="city" id="city" class="form-control">
                                        <?php if (!empty($resume->city)) : ?>
                                            <option value="<?= $resume->city ?>" selected>
                                                <?= $resume->city ?>
                                            </option>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Select State *</label>
                                    <select name="state" id="state" class="form-control">
                                        <?php if (!empty($resume->state)) : ?>
                                            <option value="<?= $resume->state ?>" selected>
                                                <?= $resume->state ?>
                                            </option>
                                        <?php else: ?>
                                            <option value="">Select State</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            
                                <div class="form-group">
                                    <label>Pincode *</label>
                                    <input type="text" name="pincode" value="<?= $resume->pincode ?? '' ?>" maxlength="6" size="6" onkeypress="return isNumberKey(event,this)">
                                </div>
                                
                                <div class="form-group">
                                    <label>Select Designation *</label>
                                    <select name="current_designation">
                                        <option value="">Select Designation</option>
                                        <?php
                                        $designations = [
                                            'Admin','Teacher','Accountant','Receptionist','IT Department',
                                            'Vice Principal','Driver','Admission Counselor','Day Care Incharge',
                                            'Telesales Executive','Fresher','Growth Manager','Academics Manager',
                                            'OPERATIONS','OTHER','HR Department','Graphics designer',
                                            'Franchise Manager','Sales'
                                        ];
                                        foreach ($designations as $d) :
                                        ?>
                                            <option value="<?= $d ?>"
                                                <?= (!empty($resume->current_designation) && $resume->current_designation == $d) ? 'selected' : '' ?>>
                                                <?= $d ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                    
                                <div class="form-group">
                                    <label>Total Experience (Years) *</label>
                                    <input type="text" name="total_experience" value="<?= $resume->total_experience ?? '' ?>">
                                </div>
                            
                                <div class="form-group">
                                    <label>Select Qualification *</label>
                                    <select name="qualification">
                                    <option value="">Select Qualification</option>
                                    <?php
                                    $quals = ['Graduate','Post Graduate','NTT','ECCED','PRT','TGT','Others'];
                                    foreach ($quals as $q) :
                                    ?>
                                        <option value="<?= $q ?>"
                                            <?= (!empty($resume->qualification) && $resume->qualification == $q) ? 'selected' : '' ?>>
                                            <?= $q ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Current / Last CTC *</label>
                                    <input type="text" name="current_ctc" value="<?= $resume->current_ctc ?? '' ?>">
                                </div>
                            
                                <div class="form-group">
                                    <label>Expected Salary *</label>
                                    <input type="text" name="expected_salary" value="<?= $resume->expected_salary ?? '' ?>">
                                </div>
                    
                                <div class="form-group">
                                    <label>Notice Period *</label>
                                    <input type="text" name="notice_period" value="<?= $resume->notice_period ?? '' ?>">
                                </div>
                    
                                <div class="form-group">
                                    <label>Remarks *</label>
                                    <input type="text" name="remarks" value="<?= $resume->remarks ?? '' ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label>Select Sources</label>
                                    <select name="sources">
                                        <option value="">Select Sources</option>
                                    <?php
                                    $sources = ['Instagram','WorkIndia','Shine','linkedIn','Naukri','Others'];
                                    foreach ($sources as $s) :
                                    ?>
                                        <option value="<?= $s ?>"
                                            <?= (!empty($resume->sources) && $resume->sources == $s) ? 'selected' : '' ?>>
                                            <?= $s ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                </div>
                            
                                <div class="form-group">
                                    <label for="resume_file">Skills *</label>
                                    <div class="custom-file">
                                        <input type="text" name="skills"
                                value="<?= isset($resume->skills) ? implode(',', json_decode($resume->skills,true)) : '' ?>">
                                    </div>
                                </div>
                            </div>    
                                
                            <div class="form-row-tttt">
                                <div class="form-group">
                                <h5 class="section-title">Education</h5>

                                <div id="education-wrapper">
                                
                                <?php foreach ($education as $i => $edu): ?>
                                <div class="row align-items-end edu-row mb-2">
                                    <div class="col-md-4">
                                        <label>Degree</label>
                                    <input type="text" name="education[<?= $i ?>][degree]" value="<?= $edu->degree ?>" class="form-control" placeholder="Degree">
                                    </div>
                                
                                    <div class="col-md-4">
                                        <label>Institution</label>
                                        <input type="text" name="education[<?= $i ?>][institution]" value="<?= $edu->institution ?>" class="form-control" placeholder="University / College">
                                    </div>
                                
                                    <div class="col-md-3">
                                        <label>Year</label>
                                        <input type="text" name="education[<?= $i ?>][year]" value="<?= $edu->year ?>" class="form-control" placeholder="Year">
                                    </div>
                                
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger remove-edu"> X </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                
                                </div>
                                
                                <button type="button" id="add-education" class="btn btn-outline-primary mt-2">
                                + Add Education
                                </button>
                                 </div>
                            </div>
                            
                            <div class="form-row-tttt">
                                <div class="form-group">
                                <h5 class="section-title mt-4">Experience</h5>

                                <div id="experience-wrapper">
                                
                                <?php foreach ($experience as $i => $exp): ?>
                                <div class="row exp-row mb-2">
                                    <div class="col-md-3">
                                        <label>Title</label>
                                        <input type="text" name="experience[<?= $i ?>][title]" value="<?= $exp->title ?>" class="form-control" placeholder="Job Title">
                                    </div>
                                
                                    <div class="col-md-3">
                                        <label>Company</label>
                                        <input type="text" name="experience[<?= $i ?>][company]" value="<?= $exp->company ?>" class="form-control" placeholder="Company">
                                    </div>
                                
                                    <div class="col-md-2">
                                        <label>Period</label>
                                        <input type="text" name="experience[<?= $i ?>][period]" value="<?= $exp->period ?>" class="form-control" placeholder="Period">
                                    </div>
                                
                                    <div class="col-md-3">
                                        <label>Description</label>
                                        <input type="text" name="experience[<?= $i ?>][description]" value="<?= $exp->description ?>" class="form-control" placeholder="Short Description">
                                    </div>
                                
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger remove-exp"> X </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                
                                </div>
                                
                                <button type="button" id="add-experience" class="btn btn-outline-primary mt-2">
                                + Add Experience
                                </button>
                                </div>
                            </div>  
                            
                            <div class="col-md-6 mx-auto text-center pt-4">
                                <button type="submit" class="btn btn-primary"><?= isset($resume) ? 'Update Resume' : 'Save Resume' ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

<script>
$('#city').select2({
    placeholder: "Select City",
    minimumInputLength: 2,
    ajax: {
        url: "<?= base_url('resume_parse/fetch_cities') ?>",
        dataType: "json",
        delay: 250,
        data: params => ({ q: params.term }),
        processResults: data => ({ results: data })
    }
});

// Load state when city selected
$('#city').on('select2:select', function (e) {
    let city = e.params.data.id;

    $.post("<?= base_url('resume_parse/fetch_state_by_city') ?>",
        { city: city },
        function (res) {
            $('#state').html(
                `<option value="${res.state}" selected>${res.state}</option>`
            );
        },
        'json'
    );
});
</script>


<script>
var eduIndex = <?= isset($education) ? count($education) : 0 ?>;
var expIndex = <?= isset($experience) ? count($experience) : 0 ?>;

// ---------- EDUCATION ----------
$('#add-education').on('click', function () {

    $('#education-wrapper').append(`
    <div class="row edu-row mb-2">
        <div class="col-md-4">
            <label>Degree</label>
            <input name="education[${eduIndex}][degree]" class="form-control">
        </div>
        <div class="col-md-4">
            <label>Institution</label>
            <input name="education[${eduIndex}][institution]" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Year</label>    
            <input name="education[${eduIndex}][year]" class="form-control">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-danger remove-row"> X </button>
        </div>
    </div>`);

    eduIndex++;
});

// ---------- EXPERIENCE ----------
$('#add-experience').on('click', function () {

    $('#experience-wrapper').append(`
    <div class="row exp-row mb-2">
        <div class="col-md-3">
            <label>Title</label>
            <input name="experience[${expIndex}][title]" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Company</label>
            <input name="experience[${expIndex}][company]" class="form-control">
        </div>
        <div class="col-md-2">
            <label>Period</label>
            <input name="experience[${expIndex}][period]" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Description</label>
            <input name="experience[${expIndex}][description]" class="form-control">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-danger remove-row"> X </button>
        </div>
    </div>`);

    expIndex++;
});

</script>

<script>
$(document).on('click', '.remove-row', function () {
    $(this).closest('.edu-row, .exp-row').remove();
});
</script>

<script>
      
function onlyAlphabets(evt){var charCode;if(window.event)charCode=window.event.keyCode;else
charCode=evt.which;if(charCode==32)return true;if(charCode>31&&charCode<65)return false;if(charCode>90&&charCode<97)return false;if(charCode>122)return false;return true;}


function isNumberKey(evt,obj){var charCode=(evt.which)?evt.which:event.keyCode
var value=obj.value;var dotcontains=value.indexOf(".")!=-1;if(dotcontains)if(charCode==46)return false;if(charCode==46)return true;if(charCode>31&&(charCode<48||charCode>57))return false;return true;}

  </script>