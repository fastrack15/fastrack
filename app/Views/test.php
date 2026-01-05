<?php foreach ($categories as $parent): ?>
    <?php if (!empty($parent['children'])): ?>
        <optgroup label="<?= esc($parent['category_code']) ?>. <?= esc($parent['name']) ?>">
            <?php foreach ($parent['children'] as $child): ?>
                <option value="<?= $child['id'] ?>">
                    <?= esc($child['category_code']) ?>. <?= esc($child['name']) ?>
                </option>
            <?php endforeach; ?>
        </optgroup>
    <?php else: ?>
        <option value="<?= $parent['id'] ?>">
            <?= esc($parent['category_code']) ?>. <?= esc($parent['name']) ?>
        </option>
    <?php endif; ?>
<?php endforeach; ?>