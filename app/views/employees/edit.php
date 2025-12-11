<?php
$e = $employee;
?>
<h2>Edit Employee #<?=htmlspecialchars($e['id'])?></h2>
<form method="post">
  <div class="row">
    <div class="col-md-4">
      <label>Employee Code (cannot change)</label>
      <input class="form-control" name="employee_code" readonly value="<?=htmlspecialchars($e['employee_code'])?>">
    </div>
    <div class="col-md-4">
      <label>Surname *</label>
      <input class="form-control" name="surname" required value="<?=htmlspecialchars($e['surname'])?>">
    </div>
    <div class="col-md-4">
      <label>Given Name *</label>
      <input class="form-control" name="given_name" required value="<?=htmlspecialchars($e['given_name'])?>">
    </div>
  </div>

  <div class="mt-3">
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="/?route=employees">Cancel</a>
  </div>
</form>
