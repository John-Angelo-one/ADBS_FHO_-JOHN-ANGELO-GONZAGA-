<?php

$e = $employee;
?>
<h2>Employee Details</h2>
<table class="table">
  <tr><th>ID</th><td><?=htmlspecialchars($e['id'])?></td></tr>
  <tr><th>Name</th><td><?=htmlspecialchars($e['surname'] . ', ' . $e['given_name'] . ' ' . $e['middle_name'])?></td></tr>
  <tr><th>Department</th><td><?=htmlspecialchars($e['department'])?></td></tr>
  <tr><th>Position</th><td><?=htmlspecialchars($e['position_title'])?></td></tr>
  <tr><th>Email</th><td><?=htmlspecialchars($e['email'])?></td></tr>
</table>

<h3>Activity Log</h3>
<table class="table table-sm">
  <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Old</th><th>New</th></tr></thead>
  <tbody>
    <?php foreach($logs as $log): ?>
    <tr>
      <td><?=$log['timestamp']?></td>
      <td><?=$log['user_id']?></td>
      <td><?=$log['action']?></td>
      <td><?=htmlspecialchars($log['old_data'])?></td>
      <td><?=htmlspecialchars($log['new_data'])?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
