<h5><i class="fa fa-user" style="color: cornflowerblue;"></i> <?= $resume->name ?></h5>
<p><i class="fa fa-envelope" style="color: cornflowerblue;"></i> <?= $resume->email ?> | <i class="fa fa-phone-alt" style="color: cornflowerblue;"></i> <?= $resume->phone ?></p>
<p><i class="fa-brands fa-whatsapp" style="color: cornflowerblue;"></i> <?= $resume->whatsapp_no ?></p>
<p><i class="fa fa-map-marker-alt" style="color: cornflowerblue;"></i> <?= $resume->address ?></p>

<h6 style="background: cornflowerblue;padding: 7px 0px 7px 12px; color: #fff;">Experience</h6>
<?php foreach ($experience as $exp): ?>
  <p>
    <strong><?= $exp->title ?></strong> – <?= $exp->company ?><br>
    <?= $exp->period ?>
  </p>
  <hr>
<?php endforeach; ?>

<h6 style="background: cornflowerblue;padding: 7px 0px 7px 12px; color: #fff;">Education</h6>
<?php foreach ($education as $edu): ?>
  <p>
    <strong><?= $edu->degree ?></strong><br>
    <?= $edu->institution ?> (<?= $edu->year ?>)
  </p>
  <hr>
<?php endforeach; ?>

<div class="action-row" style="float: right;">
<a href="<?= base_url('resume_parse/edit/'.$resume->id) ?>" title="Edit" style="background: cornflowerblue;">Edit</a>

<?php if(has_permission('super_admin')): ?><a href="<?php echo base_url('resume/delete/' . $resume->id); ?>" title="Delete" style="background: red;" onclick="return confirm('Are you sure?')">Delete</a>
<?php endif; ?>
</div>