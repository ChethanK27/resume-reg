<?php $page='registration'; $title='Registration Confirmation';
$f=[]; $err=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  foreach(['name','email','mobile','dob','gender','course','address','city','state'] as $k) $f[$k]=trim($_POST[$k]??'');
  foreach($f as $k=>$v) if($v==='') $err[]=ucfirst($k).' is required.';
  if($f['name']!=='' && !preg_match("/^[A-Za-z .'-]{2,60}$/",$f['name'])) $err[]='Name may contain letters only.';
  if($f['email']!=='' && !filter_var($f['email'],FILTER_VALIDATE_EMAIL)) $err[]='Enter a valid email address.';
  if($f['mobile']!=='' && !preg_match('/^[6-9][0-9]{9}$/',$f['mobile'])) $err[]='Mobile number must be 10 digits starting with 6-9.';
  if($f['dob']!=='' && strtotime($f['dob'])>time()) $err[]='Date of birth cannot be in the future.';
  if(empty($_POST['confirm'])) $err[]='Please confirm the information is accurate.';
} else { header('Location: registration.php'); exit; }
include 'header.php'; ?>
<section class="wrap pagehead"><h1><?= $err?'Check your form.':'Registration received.' ?></h1>
<p><?= $err?'Fix the items below and submit again.':'Here is a summary of your submitted details.' ?></p></section>
<section class="wrap narrow">
<?php if($err): ?>
  <div class="card errs"><ul><?php foreach($err as $m) echo '<li>'.e($m).'</li>'; ?></ul>
  <a class="btn" href="javascript:history.back()">Back to form</a></div>
<?php else: ?>
  <article class="card"><h2>Applicant details</h2><dl>
  <?php $lab=['name'=>'Full name','email'=>'Email','mobile'=>'Mobile','dob'=>'Date of birth','gender'=>'Gender','course'=>'Applying for','address'=>'Address','city'=>'City','state'=>'State'];
  foreach($lab as $k=>$l) echo '<dt>'.$l.'</dt><dd>'.e($f[$k]).'</dd>'; ?></dl>
  <a class="btn" href="registration.php">New registration</a></article>
<?php endif; ?>
</section>
<?php include 'footer.php'; ?>
