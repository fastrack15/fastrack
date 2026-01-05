  <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
      <li class="nav-item">
          <a class="nav-link active" id="pills-file-tab" data-toggle="pill" href="#pills-file" role="tab" aria-controls="pills-contact" aria-selected="false">Files</a>
      </li>
      <li class="nav-item">
          <a class="nav-link" id="pills-size-tab" data-toggle="pill" href="#pills-size" role="tab" aria-controls="pills-profile" aria-selected="false">Size</a>
      </li>
      <li class="nav-item">
          <a class="nav-link" id="pills-user-tab" data-toggle="pill" href="#pills-user" role="tab" aria-controls="pills-home" aria-selected="true">User</a>
      </li>
      <li class="nav-item">
          <a class="nav-link" id="pills-cat-act-tab" data-toggle="pill" href="#pills-cat-act" role="tab" aria-controls="pills-cat-act" aria-selected="false">Category</a>
      </li>
      <li class="nav-item">
          <a class="nav-link" id="pills-crit-act-tab" data-toggle="pill" href="#pills-crit-act" role="tab" aria-controls="pills-cat-act" aria-selected="false">Criteria</a>
      </li>
  </ul>

  <div class="tab-content" id="pills-tabContent">
      <div class="tab-pane fade" id="pills-user" role="tabpanel" aria-labelledby="pills-home-tab">
          <div class="table-wrap">
              <div class="table-responsive">
                  <table class="table table-sm table-hover mb-0">
                      <thead>
                          <tr>
                              <th style="width: 40%;">User</th>
                              <th style="width: 60%;">Upload</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php if (!empty($topUserUpload)) : ?>
                              <?php
                                $max = max(array_column($topUserUpload, 'total_uploads')) ?: 1;
                                foreach ($topUserUpload as $row):
                                    $percent = round(($row['total_uploads'] / $max) * 100);
                                ?>
                                  <tr>
                                      <td>
                                          <span class="d-inline-block text-truncate" style="max-width: 200px;" title='<?= esc($row['user_name']) ?>'>
                                              <?= esc($row['user_name']) ?>
                                          </span>
                                      </td>
                                      <td>
                                          <div class="progress-wrap lb-side-left mnw-125p">
                                              <div class="progress-lb-wrap">
                                                  <label class="progress-label mnw-50p"><?= number_format($row['total_uploads'], 0, ',', '.') ?></label>
                                                  <div class="progress progress-bar-rounded progress-bar-xs">
                                                      <div class="progress-bar bg-primary " style="width: <?= $percent ?>%;"
                                                          role="progressbar"
                                                          aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </td>
                                  </tr>
                              <?php endforeach; ?>
                          <?php else : ?>
                              <tr>
                                  <td colspan="2">Data not found.</td>
                              </tr>
                          <?php endif ?>
                      </tbody>
                  </table>

              </div>
          </div>




      </div>

      <div class="tab-pane fade" id="pills-size" role="tabpanel" aria-labelledby="pills-profile-tab">
          <div class="table-wrap">
              <div class="table-responsive">
                  <table class="table table-sm table-hover mb-0">
                      <thead>
                          <tr>
                              <th style="width: 40%;">Place</th>
                              <th style="width: 60%;">Total Size</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php if (!empty($topRuasFilesize)) : ?>
                              <?php
                                $maxSize = max(array_column($topRuasFilesize, 'total_size')) ?: 1;
                                foreach ($topRuasFilesize as $row):
                                    $percent = round(($row['total_size'] / $maxSize) * 100);
                                ?>
                                  <tr>
                                      <td>
                                          <span class="d-inline-block text-truncate" style="max-width: 200px;" title='<?= esc($row['ruas_name']) ?>'>
                                              <?= esc($row['ruas_name']) ?>
                                          </span>
                                      </td>
                                      <td>
                                          <div class="progress-wrap lb-side-left mnw-125p">
                                              <div class="progress-lb-wrap">
                                                  <label class="progress-label mnw-50p"><?= $row['formatted_size'] ?></label>
                                                  <div class="progress progress-bar-rounded progress-bar-xs">
                                                      <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $percent ?>%;"
                                                          aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </td>
                                  </tr>
                              <?php endforeach; ?>
                          <?php else : ?>
                              <tr>
                                  <td>Data not found.</td>
                              </tr>
                          <?php endif ?>
                      </tbody>
                  </table>

                  </tbody>
                  </table>
              </div>
          </div>



      </div>

      <div class="tab-pane fade show active" id="pills-file" role="tabpanel" aria-labelledby="pills-contact-tab">
          <div class="table-wrap">
              <div class="table-responsive">
                  <table class="table table-sm table-hover mb-0">
                      <thead>
                          <tr>
                              <th style="width: 40%;">Place</th>
                              <th style="width: 60%;">Files</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php if (!empty($topRuasFiles)) : ?>
                              <?php $maxSize = max(array_column($topRuasFiles, 'total_file')) ?: 1;
                                foreach ($topRuasFiles as $row):
                                    $percent = round(($row['total_file'] / $maxSize) * 100); ?>
                                  <tr>
                                      <td>
                                          <span class="d-inline-block text-truncate" style="max-width: 200px;" title='<?= esc($row['ruas_name']) ?>'>
                                              <?= esc($row['ruas_name']) ?>
                                          </span>
                                      </td>
                                      <td>
                                          <div class="progress-wrap lb-side-left mnw-125p">
                                              <div class="progress-lb-wrap">
                                                  <label class="progress-label mnw-50p"><?= number_format($row['total_file'], 0, ',', '.') ?></label>
                                                  <div class="progress progress-bar-rounded progress-bar-xs">
                                                      <div class="progress-bar bg-primary" style="width: <?= $percent ?>%;"
                                                          role="progressbar"
                                                          aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </td>
                                  </tr>
                              <?php endforeach ?>
                          <?php else : ?>
                              <tr>
                                  <td>Data not found.</td>
                              </tr>
                          <?php endif ?>
                      </tbody>
                  </table>
              </div>
          </div>
      </div>

      <div class="tab-pane fade" id="pills-cat-act" role="tabpanel" aria-labelledby="pills-cat-act-tab">
          <div class="table-wrap">
              <div class="table-responsive">
                  <table class="table table-sm table-hover mb-0">
                      <thead>
                          <tr>
                              <th style="width: 40%;">Category</th>
                              <th style="width: 60%;">Total Size</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php if (!empty($topCategoryFiles)) : ?>
                              <?php
                                $maxSize = max(array_column($topCategoryFiles, 'total_size')) ?: 1;
                                foreach ($topCategoryFiles as $row):
                                    $percent = round(($row['total_size'] / $maxSize) * 100);
                                ?>
                                  <tr>
                                      <td>
                                          <span class="d-inline-block text-truncate" style="max-width: 200px;" title='<?= esc($row['cat_name']) ?>'>
                                              <?= esc($row['cat_name']) ?>
                                          </span>
                                      </td>
                                      <td>
                                          <div class="progress-wrap lb-side-left mnw-125p">
                                              <div class="progress-lb-wrap">
                                                  <label class="progress-label mnw-50p"><?= esc($row['formatted_size']) ?></label>
                                                  <div class="progress progress-bar-rounded progress-bar-xs">
                                                      <div class="progress-bar bg-primary" style="width: <?= $percent ?>%;"
                                                          role="progressbar"
                                                          aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </td>
                                  </tr>
                              <?php endforeach ?>
                          <?php else : ?>
                              <tr>
                                  <td colspan="2">Data not found.</td>
                              </tr>
                          <?php endif ?>
                      </tbody>
                  </table>
              </div>
          </div>
      </div>

      <div class="tab-pane fade" id="pills-crit-act" role="tabpanel" aria-labelledby="pills-crit-act-tab">
          <div class="table-wrap">
              <div class="table-responsive">
                  <table class="table table-sm table-hover mb-0">
                      <thead>
                          <tr>
                              <th style="width: 40%;">Criteria</th>
                              <th style="width: 60%;">Total Size</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php if (!empty($topCriteriaFiles)) : ?>
                              <?php
                                $maxSize = max(array_column($topCriteriaFiles, 'total_size')) ?: 1;
                                foreach ($topCriteriaFiles as $row):
                                    $percent = round(($row['total_size'] / $maxSize) * 100);
                                ?>
                                  <tr>
                                      <td>
                                          <span class="d-inline-block text-truncate" style="max-width: 200px;" title='<?= esc($row['cri_name']) ?>'>
                                              <?= esc($row['cri_name']) ?>
                                          </span>
                                      </td>
                                      <td>
                                          <div class="progress-wrap lb-side-left mnw-125p">
                                              <div class="progress-lb-wrap">
                                                  <label class="progress-label mnw-50p"><?= esc($row['formatted_size']) ?></label>
                                                  <div class="progress progress-bar-rounded progress-bar-xs">
                                                      <div class="progress-bar bg-primary" style="width: <?= $percent ?>%;"
                                                          role="progressbar"
                                                          aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </td>
                                  </tr>
                              <?php endforeach ?>
                          <?php else : ?>
                              <tr>
                                  <td colspan="2">Data not found.</td>
                              </tr>
                          <?php endif ?>
                      </tbody>
                  </table>
              </div>
          </div>
      </div>
  </div>