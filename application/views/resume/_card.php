<?php error_reporting(E_ALL); ini_set('display_errors', 1); ?>
<?php
if (!empty($resumes)) : ?>

    <?php foreach ($resumes as $r) : ?>
        <div class="candidate-card" data-id="<?= $r['id'] ?>">
            <h5><?= $r['name'] ?></h5>
            <p><span class="st-text">Applied on </span><?= date('F j, Y', strtotime($r['created_at'])); ?></p>
            <p><span class="st-text">Desg.:</span> <?= $r['current_designation'] ?> | <span class="st-text">Exp.:</span> <?= $r['total_experience'] ?> months</p>
            <p><?= $r['city'] ?> , <?= $r['state'] ?> , <?= $r['pincode'] ?></p>
            
            <?php if (!empty($r['skills'])): ?>
            <?php
                $skillsArray = json_decode($r['skills'], true);
                if (is_array($skillsArray)):
            ?>
                <div class="mb-4" style="display: flex;">
                    <div class="skills-text" style="padding-right: 45px;">
                        <span class="st-text">Skills:</span>
                    </div>    
                    <div class="skills">
                        <?php foreach ($skillsArray as $skill): ?>
                            <span class="skill"><?= htmlspecialchars($skill) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                
            <?php endif; ?>
                
                <div class="" style="display: flex;">
                    <div class="skills-text" style="padding-right: 8px;">
                        <span class="st-text">Experience:</span>
                    </div>    
                    <div class="">
                        <?php if (!empty($r['experience'])): ?>
                        <?php foreach ($r['experience'] as $exp): ?>
                            <p>
                                <?= $exp->title ?? '' ?>  <?= $exp->company ?? '' ?>  <?= $exp->period ?? '' ?>
                            </p>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No experience found</p>
                    <?php endif; ?>
                    </div>
                </div>
                
                <div class="" style="display: flex;">
                    <div class="skills-text" style="padding-right: 8px;">
                        <span class="st-text">Education:</span>
                    </div>    
                    <div class="edu-text">
                        <?php if (!empty($r['education'])): ?>
                        <?php foreach ($r['education'] as $edu): ?>
                            <p>
                                <?= $edu->degree ?? '' ?>  <?= $edu->institution ?? '' ?>  <?= $edu->year ?? '' ?>
                            </p>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No education found</p>
                    <?php endif; ?>
                    </div>
                </div>
                
                <p>
                    <?php
                        $items = [];
                        
                        if (!empty($r['email'])) {
                            $items[] = '<i class="fa fa-envelope"></i> ' . $r['email'];
                        }
                        
                        if (!empty($r['phone'])) {
                            $items[] = '<i class="fa fa-phone-alt"></i> ' . $r['phone'];
                        }
                        
                        if (!empty($r['whatsapp_no'])) {
                            $items[] = '<i class="fa-brands fa-whatsapp"></i> ' . $r['whatsapp_no'];
                        }
                        
                        echo implode(' &nbsp; ', $items);
                    ?>
                </p>

                <p><i class="fa fa-map-marker-alt"></i> <?= $r['address'] ?></p>
                
                
                <div class="action-row" style="float: right;">
                <a href="<?= base_url('resume_parse/edit/'.$r['id']) ?>" title="Edit">Edit</a>
                
                <?php if(has_permission('super_admin')): ?>
                    <a href="<?php echo base_url('resume/delete/' . $r['id']); ?>" title="Delete" onclick="return confirm('Are you sure?')">Delete</a>
                <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="text-muted">No resumes found</p>
<?php endif; ?>