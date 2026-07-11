<link rel="stylesheet" href="<?php echo base_url('assets/css/talent_pool.css'); ?>">

<style>
button#clearFilters {
    color: blue !important;
    text-decoration: none;
}
.sidebar {
    display: none;
}
div#candidateList {
    height: 100vh;
}
h1.h3.mb-0.text-gray-800 {
    display: none;
}
.talent-pool {
    background: #6495ed9c;
    height: 100vh;
}
.form-control {
    padding: 0 0.75rem;
}
label {
    font-size: 13px;
    font-weight: 500;
}
.skills {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.skill {
  background: #eef2ff;
  color: #1e3a8a;
  padding: 4px 10px;
  border-radius: 12px;
  font-size: 12px;
  white-space: nowrap;
}
.form-control {
    border-top: 0;
    border-left: 0;
    border-right: 0;
}
</style>
<div class="talent-pool">
  <div class="row">

    <!-- LEFT FILTERS -->
    <aside class="col-md-2 filters">
        <div class="filter-header d-flex justify-content-between align-items-center mb-2">
            <strong>
                <?= $filtered_results ?> / <?= $total_results ?> results
            </strong>
        
            <button type="button" id="clearFilters" class="btn btn-link text-danger p-0">
                <i class="fa fa-trash"></i> Clear search
            </button>
        </div>

      <h6><i class="fa-solid fa-bars-staggered"></i> Filters</h6>
        <hr>
      
      <div class="filter-group">
            <label>City</label>
            <select name="city" id="city" class="form-control filter select2">
                <?php if (!empty($resume->city)) : ?>
                    <option value="<?= $resume->city ?>" selected>
                        <?= $resume->city ?>
                    </option>
                <?php endif; ?>
            </select>
        </div>
    
        <div class="filter-group">
            <label>State</label>
            <select name="state" id="state" class="form-control filter select2">
                <?php if (!empty($resume->state)) : ?>
                    <option value="<?= $resume->state ?>" selected>
                        <?= $resume->state ?>
                    </option>
                <?php else: ?>
                    <option value="">Select State</option>
                <?php endif; ?>
            </select>
        </div>
      
      <div class="filter-group">
        <label>Pincode</label>
        <input type="text" class="form-control filter" name="pincode" placeholder="pincode">
      </div>
      
      <div class="filter-group">
        <label>Designation</label>
        <select name="designation" class="form-control filter">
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

      <div class="filter-group">
        <label>Skills</label>
        <input type="text" class="form-control filter" name="skills" placeholder="skills">
      </div>

      <div class="filter-group">
        <label>Experience (Years)</label>
        <select class="form-control filter" name="experience">
          <option value="">Select Experience</option>
          <option value="0-1">0–1</option>
          <option value="1-3">1–3</option>
          <option value="3-5">3-5</option>
          <option value="5-7">5–7</option>
          <option value="7-9">7–9</option>
          <option value="9+">9+</option>
        </select>
      </div>
      
      <div class="filter-group">
        <label>CTC </label>
        <select class="form-control filter" name="ctc">
          <option value="">Select CTC</option>
          <option value="0-1 Lakhs">0–1 Lakhs</option>
          <option value="1-3 Lakhs">1–3 Lakhs</option>
          <option value="3-5 Lakhs">3-5 Lakhs</option>
          <option value="5-7 Lakhs">5–7 Lakhs</option>
          <option value="7-9 Lakhs">7–9 Lakhs</option>
          <option value="9+ Lakhs">9+ Lakhs</option>
        </select>
      </div>
    </aside>

    <!-- CENTER LIST -->
    <main class="col-md-6 list-panel">
      <!--<input type="text" id="keyword" class="form-control search" placeholder="Search name, phone, skill...">-->
      
      <div id="candidateList"></div>
    </main>

    <!-- RIGHT PREVIEW -->
    <section class="col-md-4 preview-panel" id="resumePreview">
      <div class="empty-preview">
        Select a resume to preview
      </div>
    </section>

  </div>
</div>

<script>
    var base_url = "<?php echo  base_url(); ?>";
</script>
<script src="<?php echo base_url('assets/js/talent_pool.js'); ?>"></script>

<script>
document.getElementById('clearFilters').addEventListener('click', function () {

    // Reset all filters
    document.querySelectorAll('.filter').forEach(el => {
        if (el.tagName === 'SELECT') {
            el.selectedIndex = 0;
        } else {
            el.value = '';
        }
    });

    // Optional: reset select2 if used
    if (window.jQuery && $('.filter').hasClass('select2-hidden-accessible')) {
        $('.filter').val(null).trigger('change');
    }

    // Reload results (AJAX or normal reload)
    loadResumes(); // your existing AJAX function
});
</script>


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

    // Clear old state first
    $('#state').val(null).trigger('change');

    $.post("<?= base_url('resume_parse/fetch_state_by_city') ?>",
        { city: city },
        function (res) {

            // Create new option properly
            let option = new Option(res.state, res.state, true, true);

            $('#state')
                .empty()
                .append(option)
                .trigger('change');

            // Reload resumes AFTER state updates
            loadResumes();
        },
        'json'
    );
});


$('#state').select2({
    placeholder: "Select State",
    allowClear: true
});
</script>

<script>
    $('#state').select2({
    placeholder: "Select State",
    allowClear: true,
    minimumInputLength: 1,
    ajax: {
        url: "<?= base_url('resume_parse/fetch_states') ?>",
        dataType: "json",
        delay: 250,
        data: params => ({ q: params.term }),
        processResults: data => ({ results: data })
    }
});

</script>

