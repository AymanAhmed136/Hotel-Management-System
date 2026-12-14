<?php
require_once '../config/database.php'; require_once '../includes/functions.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='save'){
  $id=(int)($_POST['room_id']??0); $number=trim($_POST['room_number']??''); $type=$_POST['room_type']??'Single';
  $price=(float)($_POST['price_per_night']??0); $capacity=(int)($_POST['capacity']??1);
  $desc=trim($_POST['description']??''); $status=$_POST['status']??'Available';
  if($number==='' || $price<0 || $capacity<1 || !in_array($type,['Single','Double','Deluxe','Suite'],true) || !in_array($status,['Available','Maintenance'],true)) flash('Please enter valid room information.','error');
  else {
   try {
    if($id){$s=$pdo->prepare("UPDATE rooms SET room_number=?,room_type=?,price_per_night=?,capacity=?,description=?,status=? WHERE room_id=?");$s->execute([$number,$type,$price,$capacity,$desc,$status,$id]);}
    else {$s=$pdo->prepare("INSERT INTO rooms(room_number,room_type,price_per_night,capacity,description,status) VALUES(?,?,?,?,?,?)");$s->execute([$number,$type,$price,$capacity,$desc,$status]);}
    flash('Room saved successfully.');
   } catch(PDOException $e){flash('Room number must be unique.','error');}
  }
 } elseif($action==='delete'){
  try{$s=$pdo->prepare("DELETE FROM rooms WHERE room_id=?");$s->execute([(int)$_POST['room_id']]);flash('Room deleted.');}
  catch(PDOException $e){flash('This room has reservation records and cannot be deleted. Set it to Maintenance instead.','error');}
 }
 header('Location: rooms.php'); exit;
}
$edit=null;
if(isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM rooms WHERE room_id=?");$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$rows=$pdo->query("SELECT * FROM rooms ORDER BY room_number")->fetchAll();
$page_title='Manage rooms';$asset_prefix='../';$home_link='../index.php';include '../includes/header.php';
?>
<h2>Room Management</h2>
<div class="panel form"><h3><?= $edit?'Edit Room':'Add New Room' ?></h3>
<form method="post"><input type="hidden" name="action" value="save"><input type="hidden" name="room_id" value="<?= (int)($edit['room_id']??0) ?>">
<label>Room number</label><input name="room_number" required value="<?= e($edit['room_number']??'') ?>">
<label>Room type</label><select name="room_type"><?php foreach(['Single','Double','Deluxe','Suite'] as $t): ?><option <?= (($edit['room_type']??'Single')===$t)?'selected':'' ?>><?= $t ?></option><?php endforeach; ?></select>
<label>Price per night (৳)</label><input type="number" step="0.01" min="0" name="price_per_night" required value="<?= e($edit['price_per_night']??'') ?>">
<label>Capacity</label><input type="number" min="1" max="20" name="capacity" required value="<?= e($edit['capacity']??2) ?>">
<label>Description</label><textarea name="description"><?= e($edit['description']??'') ?></textarea>
<label>Status</label><select name="status"><option <?= (($edit['status']??'Available')==='Available')?'selected':'' ?>>Available</option><option <?= (($edit['status']??'')==='Maintenance')?'selected':'' ?>>Maintenance</option></select>
<button>Save Room</button> <?php if($edit): ?><a class="btn secondary" href="rooms.php">Cancel edit</a><?php endif; ?></form></div>
<div class="table-wrap"><table><tr><th>Room</th><th>Type</th><th>Price/night</th><th>Capacity</th><th>Status</th><th>Actions</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= e($r['room_number']) ?></td><td><?= e($r['room_type']) ?></td><td>৳<?= number_format((float)$r['price_per_night'],2) ?></td><td><?= (int)$r['capacity'] ?></td><td><?= e($r['status']) ?></td><td><div class="actions"><a class="btn secondary" href="?edit=<?= (int)$r['room_id'] ?>">Edit</a><form method="post" data-confirm="Delete this room?" class="inline-form"><input type="hidden" name="action" value="delete"><input type="hidden" name="room_id" value="<?= (int)$r['room_id'] ?>"><button class="danger">Delete</button></form></div></td></tr><?php endforeach; ?>
</table></div>
<?php include '../includes/footer.php'; ?>
