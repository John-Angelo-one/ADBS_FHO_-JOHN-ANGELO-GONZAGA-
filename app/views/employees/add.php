<?php
?>
<h2>Add Employee (PDS - core fields)</h2>
<form method="post">
  <div class="row">
    <div class="col-md-4">
      <label>Employee Code</label>
      <input class="form-control" name="employee_code" value="<?=htmlspecialchars(old('employee_code'))?>">
    </div>
    <div class="col-md-4">
      <label>Surname *</label>
      <input class="form-control" name="surname" required value="<?=htmlspecialchars(old('surname'))?>">
    </div>
    <div class="col-md-4">
      <label>Given Name *</label>
      <input class="form-control" name="given_name" required value="<?=htmlspecialchars(old('given_name'))?>">
    </div>
  </div>

  <div class="row mt-2">
    <div class="col-md-4">
      <label>Middle Name</label>
      <input class="form-control" name="middle_name" value="<?=htmlspecialchars(old('middle_name'))?>">
    </div>
    <div class="col-md-4">
      <label>Birth Date</label>
      <input class="form-control" type="date" name="birth_date" value="<?=htmlspecialchars(old('birth_date'))?>">
    </div>
    <div class="col-md-4">
      <label>Department</label>
      <input class="form-control" name="department" value="<?=htmlspecialchars(old('department'))?>">
    </div>
  </div>

  <div class="mt-3">
    <button class="btn btn-success">Save</button>
    <a class="btn btn-secondary" href="/?route=employees">Cancel</a>
  </div>
</form>
