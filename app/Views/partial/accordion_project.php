<?php if (!empty($accordionData)) : ?>
    <style>
        .truncate-text {
            display: inline-block;
            max-width: 400px;
            vertical-align: middle;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>

    <div class="accordion accordion-type-2 accordion-flush" id="accordion_project">
        <?php foreach ($accordionData as $r) : ?>
            <div class="card mb-2">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <a class="text-dark d-flex align-items-center collapsed"
                        data-toggle="collapse"
                        href="#ruas_<?= $r['ruas']['id']; ?>"
                        aria-expanded="false">
                        <?= esc($r['ruas']['name']); ?>
                        <span class="badge badge-primary ml-2"><?= $r['total_docs']; ?> Files</span>
                    </a>
                    <span class="badge badge-secondary ml-auto"><?= $r['total_size']; ?></span>
                </div>

                <div id="ruas_<?= $r['ruas']['id']; ?>"
                    class="collapse"
                    data-parent="#accordion_project">
                    <div class="card-body p-2">
                        <div class="accordion" id="accordion_category_<?= $r['ruas']['id']; ?>">
                            <?php foreach ($r['categories'] as $cat) : ?>
                                <div class="card mb-1">
                                    <div class="card-header d-flex justify-content-between align-items-center px-2">
                                        <a class="text-dark d-flex align-items-center collapsed"
                                            data-toggle="collapse"
                                            href="#cat_<?= $cat['id']; ?>"
                                            aria-expanded="false">
                                            <?= esc($cat['category_code']) . ' - ' . esc($cat['name']); ?>
                                            <span class="badge badge-secondary ml-2"><?= $cat['total_docs']; ?> Files</span>
                                        </a>
                                        <span class="badge badge-secondary ml-auto"><?= $cat['total_size']; ?></span>
                                    </div>

                                    <div id="cat_<?= $cat['id']; ?>"
                                        class="collapse"
                                        data-parent="#accordion_category_<?= $r['ruas']['id']; ?>">
                                        <div class="card-body px-30 py-2">
                                            <?php if (!empty($cat['children'])): ?>
                                                <div class="accordion" id="accordion_subcat_<?= $cat['id']; ?>">
                                                    <?php foreach ($cat['children'] as $sub): ?>
                                                        <div class="card mb-1">
                                                            <div class="card-header d-flex justify-content-between align-items-center px-2">
                                                                <a class="text-dark d-flex align-items-center collapsed"
                                                                    data-toggle="collapse"
                                                                    href="#subcat_<?= $sub['id']; ?>"
                                                                    aria-expanded="false">
                                                                    <?= esc($sub['category_code']) . ' - ' . esc($sub['name']); ?>
                                                                    <span class="badge badge-secondary ml-2"><?= $sub['total_docs']; ?> Files</span>
                                                                </a>
                                                                <span class="badge badge-secondary ml-auto"><?= $sub['total_size']; ?></span>
                                                            </div>

                                                            <div id="subcat_<?= $sub['id']; ?>"
                                                                class="collapse"
                                                                data-parent="#accordion_subcat_<?= $cat['id']; ?>">
                                                                <div class="card-body px-30 py-2">
                                                                    <?php if (!empty($sub['criteria'])): ?>
                                                                        <div class="accordion" id="accordion_criteria_<?= $sub['id']; ?>">
                                                                            <?php foreach ($sub['criteria'] as $cri): ?>
                                                                                <div class="card mb-1">
                                                                                    <div class="card-header d-flex justify-content-between align-items-center p-2">
                                                                                        <div class="d-flex align-items-center flex-grow-1">
                                                                                            <div class="truncate-text" data-toggle="tooltip" title="<?= esc($cri['criteria_code'] . ' - ' . $cri['name']); ?>">
                                                                                                <?= esc($cri['criteria_code']) . ' - ' . esc($cri['name']); ?>
                                                                                            </div>
                                                                                            <span class="badge badge-light ml-2"><?= $cri['total_docs']; ?> Files</span>
                                                                                        </div>
                                                                                        <span class="badge badge-secondary ml-auto"><?= $cri['total_size']; ?></span>
                                                                                    </div>
                                                                                </div>
                                                                            <?php endforeach; ?>
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <p class="text-muted small mb-0">No criteria available</p>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php elseif (!empty($cat['criteria'])): ?>
                                                <div class="accordion" id="accordion_criteria_<?= $cat['id']; ?>">
                                                    <?php foreach ($cat['criteria'] as $cri): ?>
                                                        <div class="card mb-1">
                                                            <div class="card-header d-flex justify-content-between align-items-center p-2">
                                                                <div class="d-flex align-items-center flex-grow-1">
                                                                    <div class="truncate-text" data-toggle="tooltip" title="<?= esc($cri['criteria_code'] . ' - ' . $cri['name']); ?>">
                                                                        <?= esc($cri['criteria_code']) . ' - ' . esc($cri['name']); ?>
                                                                    </div>
                                                                    <span class="badge badge-light ml-2"><?= $cri['total_docs']; ?> Files</span>
                                                                </div>
                                                                <span class="badge badge-secondary ml-auto"><?= $cri['total_size']; ?></span>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php else: ?>
                                                <p class="text-muted small mb-0">No subcategories or criteria.</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p class="text-muted">No project data found.</p>
<?php endif; ?>