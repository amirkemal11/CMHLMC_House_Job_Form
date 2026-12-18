<?php
$form_open = !empty($settings['enabled']) && (empty($settings['deadline']) || date('Y-m-d') <= $settings['deadline']);
?>
<style>
  .application-settings { color: #263642; }
  .application-settings .settings-page { max-width: 1050px; margin: 0 auto; padding: 28px 12px; }
  .application-settings .settings-heading { margin-bottom: 24px; }
  .application-settings .settings-heading h1 { margin: 0 0 8px; font-size: 26px; font-weight: 700; }
  .application-settings .settings-heading p { margin: 0; color: #758592; font-size: 14px; }
  .application-settings .settings-card { overflow: hidden; border: 1px solid #e8edf1; border-radius: 10px; background: #fff; box-shadow: 0 5px 22px rgba(36, 55, 70, .06); }
  .application-settings .settings-card-header { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 23px 28px; border-bottom: 1px solid #edf0f3; }
  .application-settings .settings-card-header h2 { margin: 0 0 5px; font-size: 17px; font-weight: 700; }
  .application-settings .settings-card-header p { margin: 0; color: #82909a; font-size: 13px; }
  .application-settings .status-pill { flex-shrink: 0; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
  .application-settings .status-open { color: #168257; background: #e5f6ed; }
  .application-settings .status-closed { color: #b35040; background: #fff0ec; }
  .application-settings .settings-form { padding: 26px 28px 28px; }
  .application-settings .settings-form .form-group { margin-bottom: 23px; }
  .application-settings .settings-form label { display: block; margin-bottom: 8px; color: #344756; font-size: 13px; font-weight: 600; }
  .application-settings .settings-form .form-control { height: 44px; border-color: #d9e1e7; border-radius: 6px; color: #344756; }
  .application-settings .settings-form .form-control:focus { border-color: #5797d0; box-shadow: 0 0 0 3px rgba(57, 130, 193, .12); }
  .application-settings .settings-form small { margin-top: 7px; color: #82909a !important; line-height: 1.5; letter-spacing: 0; }
  .application-settings .settings-actions { padding-top: 4px; }
  .application-settings .settings-actions .btn { min-height: 42px; padding: 10px 21px; border-radius: 6px; font-weight: 600; }
  .application-settings .program-table td { vertical-align: top; min-width: 130px; white-space: normal; }
  .application-settings .program-table ul { margin: 0; padding-left: 18px; }
  .settings-drawer-overlay { position: fixed; inset: 0; z-index: 1190; background: rgba(12, 25, 35, .52); }
  .settings-drawer { position: fixed; z-index: 1200; right: 0; top: 0; width: min(760px, 100%); height: 100vh; background: white; box-shadow: -12px 0 35px rgba(0,0,0,.18); display: flex; flex-direction: column; }
  .settings-drawer[hidden], .settings-drawer-overlay[hidden] { display: none; }
  .settings-drawer-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #e5ebef; }
  .settings-drawer-header h2 { margin: 0; font-size: 19px; }
  .settings-drawer-body { overflow-y: auto; padding: 24px; }
  body.settings-drawer-open { overflow: hidden; }
  @media (min-width: 768px) {
    #wrapper .application-settings.content-wrapper { margin-left: 240px; }
    #wrapper.toggled .application-settings.content-wrapper { margin-left: 0; }
  }
  @media (max-width: 575px) {
    .application-settings .settings-page { padding: 18px 4px; }
    .application-settings .settings-card-header, .application-settings .settings-form { padding: 20px; }
    .application-settings .settings-card-header { align-items: flex-start; }
    .application-settings .settings-actions .btn { width: 100%; }
  }
</style>

<div class="content-wrapper application-settings">
  <div class="container-fluid">
    <div class="settings-page">
      <div class="settings-heading">
        <h1>Application Settings</h1>
        <p>Manage application availability and induction details.</p>
      </div>

      <?php if ($this->session->flashdata('settings_success')): ?>
        <div class="alert alert-success" role="status"><?= html_escape($this->session->flashdata('settings_success')); ?></div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('settings_error')): ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('settings_error')); ?></div>
      <?php endif; ?>

      <div class="settings-card">
        <div class="settings-card-header">
          <div>
            <h2>Form configuration</h2>
            <p>Changes apply to the public application form.</p>
          </div>
          <span class="status-pill <?= $form_open ? 'status-open' : 'status-closed'; ?>">Currently <?= $form_open ? 'open' : 'closed'; ?></span>
        </div>

        <form class="settings-form" method="post" action="<?= site_url('admin/save_application_settings'); ?>">
          <?php if ($this->config->item('csrf_protection')): ?>
            <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
          <?php endif; ?>
          <div class="row">
            <div class="form-group col-md-6">
              <label for="enabled">Application form</label>
              <select class="form-control" name="enabled" id="enabled">
                <option value="1" <?= !empty($settings['enabled']) ? 'selected' : ''; ?>>Open</option>
                <option value="0" <?= empty($settings['enabled']) ? 'selected' : ''; ?>>Closed</option>
              </select>
              <small class="form-text">Choose whether applicants can access and submit the form.</small>
            </div>
            <div class="form-group col-md-6">
              <label for="deadline">Closing date</label>
              <input class="form-control" type="date" id="deadline" name="deadline" value="<?= html_escape($settings['deadline']); ?>">
              <small class="form-text">Closes after this date (Pakistan time). Leave blank for no deadline.</small>
            </div>
            <div class="form-group col-md-6">
              <label for="induction_no">Induction number</label>
              <input class="form-control" type="number" id="induction_no" name="induction_no" min="1" max="999999" required value="<?= (int) $settings['induction_no']; ?>">
              <small class="form-text">Used for new applications and duplicate checks. Existing applications keep their induction.</small>
            </div>
          </div>
          <div class="settings-actions">
            <button type="submit" class="btn btn-primary"><i class="fa fa-check mr-2" aria-hidden="true"></i>Save Settings</button>
          </div>
        </form>
      </div>
      <?php
        $render_specialty = function ($item) {
          echo '<div class="config-row mb-2 d-flex align-items-center"><input class="form-control mr-2" name="specialties[]" aria-label="Specialty name" maxlength="255" placeholder="Specialty name" value="' . html_escape(isset($item['label']) ? $item['label'] : '') . '"><button type="button" class="btn btn-outline-danger config-remove" aria-label="Remove specialty">Remove</button></div>';
        };
        $render_band = function ($index, $item) {
          $min = isset($item['minimum_value']) ? html_escape((string) $item['minimum_value']) : '';
          $max = isset($item['maximum_value']) ? html_escape((string) $item['maximum_value']) : '';
          $marks = isset($item['number_value']) ? html_escape((string) $item['number_value']) : '';
          echo '<div class="config-row border rounded p-3 mb-2"><div class="row align-items-end"><div class="col-md-3 mb-2"><label>Minimum %</label><input class="form-control" type="number" min="0" max="100" step="0.01" name="bands['.$index.'][min]" value="'.$min.'"></div><div class="col-md-3 mb-2"><label>Maximum %</label><input class="form-control" type="number" min="0" max="100" step="0.01" name="bands['.$index.'][max]" value="'.$max.'"></div><div class="col-md-3 mb-2"><label>Merit marks</label><input class="form-control" type="number" min="0" step="0.01" name="bands['.$index.'][marks]" value="'.$marks.'"></div><div class="col-md-3 mb-2"><button type="button" class="btn btn-outline-danger config-remove">Remove</button></div></div></div>';
        };
        $render_document = function ($index, $item) {
          $label = isset($item['label']) ? $item['label'] : '';
          $types = !empty($item['text_value']) ? explode(',', $item['text_value']) : array();
          $required = !empty($item['required']);
          echo '<div class="config-row border rounded p-3 mb-2"><div class="row"><div class="col-md-8 mb-3"><label>Document name</label><input class="form-control" name="documents['.$index.'][name]" maxlength="255" placeholder="For example, CV" value="'.html_escape($label).'"></div><div class="col-md-4 mb-3"><label>Requirement</label><select class="form-control" name="documents['.$index.'][requirement]"><option value="required"'.($required ? ' selected' : '').'>Required</option><option value="optional"'.(!$required ? ' selected' : '').'>Optional</option></select></div><div class="col-12"><label>Accepted file types</label><div class="d-flex flex-wrap">';
          foreach (array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png') as $type) {
            echo '<label class="mr-3"><input type="checkbox" name="documents['.$index.'][types][]" value="'.$type.'"'.(in_array($type, $types, true) ? ' checked' : '').'> '.strtoupper($type).'</label>';
          }
          echo '</div><button type="button" class="btn btn-outline-danger config-remove mt-2">Remove document</button></div></div></div>';
        };
      ?>
      <div class="settings-card mt-4" id="program-settings">
        <div class="settings-card-header">
          <div><h2>Programs and form requirements</h2><p>Manage specialties, professional years, merit bands and documents.</p></div>
          <a class="btn btn-primary" href="<?= site_url('admin/application_settings?new=1#program-settings'); ?>"><i class="fa fa-plus mr-2" aria-hidden="true"></i>Add program</a>
        </div>
        <div class="settings-form">
          <div class="alert alert-warning">Program settings are being integrated with the applicant form and reports. Saving here does not yet change the public form.</div>
          <div class="table-responsive">
            <table class="table table-bordered program-table">
              <thead><tr><th>Program</th><th>Prof / merit</th><th>Specialties</th><th>Merit bands</th><th>Documents</th><th>Status</th><th>Action</th></tr></thead>
              <tbody>
              <?php if (empty($programs)): ?>
                <tr><td colspan="7" class="text-muted">No programs saved yet.</td></tr>
              <?php else: foreach ($programs as $program):
                $groups = isset($all_program_items[$program['id']]) ? $all_program_items[$program['id']] : array(); ?>
                <tr>
                  <td><?= html_escape($program['label']); ?></td>
                  <td><?= (int) $program['number_value']; ?> prof<br>Minimum: <?= html_escape($program['minimum_value']); ?></td>
                  <td><?php if (!empty($groups['specialty'])): ?><ul><?php foreach ($groups['specialty'] as $item): ?><li><?= html_escape($item['label']); ?></li><?php endforeach; ?></ul><?php else: ?>—<?php endif; ?></td>
                  <td><?php if (!empty($groups['band'])): ?><ul><?php foreach ($groups['band'] as $item): ?><li><?= html_escape($item['minimum_value']); ?>–<?= html_escape($item['maximum_value']); ?>%: <?= html_escape($item['number_value']); ?> marks</li><?php endforeach; ?></ul><?php else: ?>—<?php endif; ?></td>
                  <td><?php if (!empty($groups['document'])): ?><ul><?php foreach ($groups['document'] as $item): ?><li><?= html_escape($item['label']); ?> (<?= html_escape(strtoupper($item['text_value'])); ?>; <?= $item['required'] ? 'required' : 'optional'; ?>)</li><?php endforeach; ?></ul><?php else: ?>—<?php endif; ?></td>
                  <td><span class="status-pill <?= $program['enabled'] ? 'status-open' : 'status-closed'; ?>"><?= $program['enabled'] ? 'Enabled' : 'Disabled'; ?></span></td>
                  <td><a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/application_settings?program=' . (int) $program['id'] . '#program-settings'); ?>">Edit</a>
                    <form method="post" action="<?= site_url('admin/set_application_program_status'); ?>" class="mt-2">
                      <?php if ($this->config->item('csrf_protection')): ?><input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>"><?php endif; ?>
                      <input type="hidden" name="program_id" value="<?= (int) $program['id']; ?>"><input type="hidden" name="enabled" value="<?= $program['enabled'] ? '0' : '1'; ?>">
                      <button type="submit" class="btn btn-sm <?= $program['enabled'] ? 'btn-outline-danger' : 'btn-outline-success'; ?>"><?= $program['enabled'] ? 'Deactivate' : 'Activate'; ?></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
          <p class="text-muted mt-3 mb-0">The live BDS rules also award 1 mark per first attempt; 2 marks per subject above 79% (up to three subjects); 2 marks per publication or presentation; 4 marks for IOD CMH LMC graduation, 2 for NUMS and 0 for other colleges; and up to 3 marks for teaching experience. Applications below 14 marks are still accepted. The report displays the saved total out of 40.</p>
        </div>
      </div>
      <div class="settings-drawer-overlay" id="settings-drawer-overlay" hidden></div>
      <aside class="settings-drawer application-settings" id="settings-drawer" role="dialog" aria-modal="true" aria-labelledby="settings-drawer-title" hidden>
        <div class="settings-drawer-header"><h2 id="settings-drawer-title"><?= $selected_program && !empty($selected_program['id']) ? 'Edit program' : 'Add program'; ?></h2><button type="button" class="btn btn-light" id="settings-drawer-close" aria-label="Close program settings">×</button></div>
        <div class="settings-drawer-body">
          <p class="text-muted">Program changes are saved as draft settings.</p>
          <?php if ($drawer_open && $this->session->flashdata('settings_error')): ?><div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('settings_error')); ?></div><?php endif; ?>
          <form id="program-config-form" method="post" action="<?= site_url('admin/save_application_program'); ?>">
            <?php if ($this->config->item('csrf_protection')): ?><input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>"><?php endif; ?>
            <input type="hidden" name="program_id" value="<?= $selected_program ? (int) $selected_program['id'] : 0; ?>">
            <div class="row">
              <div class="form-group col-md-6"><label for="program_name">Program name</label><input class="form-control" name="program_name" id="program_name" maxlength="255" required value="<?= $selected_program ? html_escape($selected_program['label']) : ''; ?>"></div>
              <div class="form-group col-md-6"><label for="program_enabled">Status</label><select class="form-control" name="program_enabled" id="program_enabled"><option value="1" <?= !$selected_program || $selected_program['enabled'] ? 'selected' : ''; ?>>Enabled</option><option value="0" <?= $selected_program && !$selected_program['enabled'] ? 'selected' : ''; ?>>Disabled</option></select></div>
              <div class="form-group col-md-6"><label for="prof_count">Number of professional years</label><input class="form-control" type="number" name="prof_count" id="prof_count" min="1" max="10" required value="<?= $selected_program ? (int) $selected_program['number_value'] : 4; ?>"></div>
              <div class="form-group col-md-6"><label for="passing_marks">Minimum merit marks</label><input class="form-control" type="number" step="0.01" min="0" name="passing_marks" id="passing_marks" required value="<?= $selected_program ? html_escape($selected_program['minimum_value']) : '14'; ?>"></div>
              <div class="form-group col-12"><label>Specialties</label><div id="specialty-rows"><?php foreach ($program_items['specialty'] as $item) $render_specialty($item); ?></div><button type="button" class="btn btn-outline-primary config-add" data-target="specialty">+ Add specialty</button><small class="form-text">Add at least one specialty.</small></div>
              <div class="form-group col-12"><label>Prof merit bands</label><div id="band-rows"><?php foreach ($program_items['band'] as $index => $item) $render_band($index, $item); ?></div><button type="button" class="btn btn-outline-primary config-add" data-target="band">+ Add merit band</button></div>
              <div class="form-group col-12"><label>Documents and accepted file types</label><div id="document-rows"><?php foreach ($program_items['document'] as $index => $item) $render_document($index, $item); ?></div><button type="button" class="btn btn-outline-primary config-add" data-target="document">+ Add document</button></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-check mr-2" aria-hidden="true"></i>Save Program</button>
          </form>
        </div>
      </aside>
    </div>
  </div>
</div>
<template id="specialty-template"><?php $render_specialty(array()); ?></template>
<template id="band-template"><?php $render_band('__INDEX__', array()); ?></template>
<template id="document-template"><?php $render_document('__INDEX__', array()); ?></template>
<script>
  (function () {
    var drawer = document.getElementById('settings-drawer');
    var overlay = document.getElementById('settings-drawer-overlay');
    function closeDrawer() {
      drawer.hidden = true;
      overlay.hidden = true;
      document.body.classList.remove('settings-drawer-open');
      if (window.history && window.history.replaceState) window.history.replaceState(null, '', <?= json_encode(site_url('admin/application_settings#program-settings'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>);
      var addButton = document.querySelector('#program-settings .settings-card-header a');
      if (addButton) addButton.focus();
    }
    document.getElementById('settings-drawer-close').addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', function (event) { if (event.key === 'Escape' && !drawer.hidden) closeDrawer(); });
    if (<?= $drawer_open ? 'true' : 'false'; ?>) {
      drawer.hidden = false;
      overlay.hidden = false;
      document.body.classList.add('settings-drawer-open');
      document.getElementById('program_name').focus();
    }
    var counters = {specialty: 0, band: <?= count($program_items['band']); ?>, document: <?= count($program_items['document']); ?>};
    document.querySelectorAll('.config-add').forEach(function (button) {
      button.addEventListener('click', function () {
        var type = this.dataset.target;
        var template = document.getElementById(type + '-template');
        var container = document.getElementById(type + '-rows');
        var index = counters[type]++;
        var fragment = template.content.cloneNode(true);
        fragment.querySelectorAll('[name]').forEach(function (field) {
          field.name = field.name.replace('__INDEX__', String(index));
        });
        container.appendChild(fragment);
      });
    });
    document.addEventListener('click', function (event) {
      var button = event.target.closest('.config-remove');
      if (button) button.closest('.config-row').remove();
    });
    if (!document.querySelector('#specialty-rows .config-row')) document.querySelector('.config-add[data-target="specialty"]').click();
    document.getElementById('program-config-form').addEventListener('submit', function (event) {
      var specialtyInputs = Array.from(document.querySelectorAll('#specialty-rows input'));
      if (!specialtyInputs.some(function (input) { return input.value.trim() !== ''; })) {
        event.preventDefault();
        if (!specialtyInputs.length) document.querySelector('.config-add[data-target="specialty"]').click();
        var first = document.querySelector('#specialty-rows input');
        first.setCustomValidity('Add at least one specialty.');
        first.reportValidity();
        first.addEventListener('input', function () { first.setCustomValidity(''); }, {once: true});
        return;
      }
      for (var row of document.querySelectorAll('#document-rows .config-row')) {
        var name = row.querySelector('input[type="text"], input:not([type])');
        var types = Array.from(row.querySelectorAll('input[type="checkbox"]'));
        var anyType = types.some(function (input) { return input.checked; });
        if (name.value.trim() && !anyType) {
          event.preventDefault();
          types[0].setCustomValidity('Select at least one file type.');
          types[0].reportValidity();
          types.forEach(function (input) { input.addEventListener('change', function () { types[0].setCustomValidity(''); }, {once: true}); });
          return;
        }
        if (!name.value.trim() && anyType) {
          event.preventDefault();
          name.setCustomValidity('Enter the document name.');
          name.reportValidity();
          name.addEventListener('input', function () { name.setCustomValidity(''); }, {once: true});
          return;
        }
      }
      for (var band of document.querySelectorAll('#band-rows .config-row')) {
        var inputs = Array.from(band.querySelectorAll('input'));
        if (inputs.some(function (input) { return input.value !== ''; }) && inputs.some(function (input) { return input.value === ''; })) {
          event.preventDefault();
          var missing = inputs.find(function (input) { return input.value === ''; });
          missing.setCustomValidity('Complete all fields in this merit band.');
          missing.reportValidity();
          missing.addEventListener('input', function () { missing.setCustomValidity(''); }, {once: true});
          return;
        }
        if (inputs[0].value !== '' && inputs[1].value !== '' && Number(inputs[0].value) > Number(inputs[1].value)) {
          event.preventDefault();
          inputs[1].setCustomValidity('Maximum percentage must be at least the minimum.');
          inputs[1].reportValidity();
          inputs.forEach(function (input) { input.addEventListener('input', function () { inputs[1].setCustomValidity(''); }, {once: true}); });
          return;
        }
      }
    });
  }());
</script>
