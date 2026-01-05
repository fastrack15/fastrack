<?php
$d = $document;
?>
<ul class="list-group">
    <li class="list-group-item"><span class="font-weight-bold">Document Code :</span> <?= esc($d['document_code']) ?></li>
    <li class="list-group-item "><span class="font-weight-bold">Upload Info :</span> <?= esc($d['upload_by_name']) ?>, <?= date('d M Y', strtotime($d['upload_date'])) ?></span></li>
    <li class="list-group-item"><span class="font-weight-bold">Location :</span> <span><?= esc($d['hardcopy_name']) ?> - <?= esc($d['position']) ?></span></li>
    <li class="list-group-item"><span class="font-weight-bold">Category :</span> <span><?= esc($d['category_name']) ?></span></li>
    <li class="list-group-item"><span class="font-weight-bold">Criteria :</span> <span><?= esc($d['criteria_name']) ?></span></li>
    <li class="list-group-item"><span class="font-weight-bold">Description :</span> <span><?= esc($d['description']) ?></span></li>
    <li class="list-group-item"><span class="font-weight-bold">Tags :</span> <span><?= esc($d['tags'] ? str_replace(' ', ', ', $d['tags']) : '-') ?></span></li>
</ul>