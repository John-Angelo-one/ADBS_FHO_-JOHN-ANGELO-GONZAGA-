<?php
?>
<h2>Employees</h2>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Code</th><th>Name</th><th>Department</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach($employees as $e): ?>
    <tr>
      <td><?=htmlspecialchars($e['id'])?></td>
      <td><?=htmlspecialchars($e['employee_code'])?></td>
      <td><?=htmlspecialchars($e['surname'] . ', ' . $e['given_name'])?></td>
      <td><?=htmlspecialchars($e['department'])?></td>
      <td>
        <a class="btn btn-sm btn-primary" href="/?route=employees_view&id=<?=$e['id']?>">View</a>
        <a class="btn btn-sm btn-warning" href="/?route=employees_edit&id=<?=$e['id']?>">Edit</a>
        <?php if (Auth::hasRole(['hr_staff','hr_head'])): ?>
          <a class="btn btn-sm btn-danger" href="/?route=employees_delete&id=<?=$e['id']?>" onclick="return confirm('Delete?')">Delete</a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
