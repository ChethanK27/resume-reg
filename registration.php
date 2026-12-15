<?php $page='registration'; $title='Online Registration'; include 'header.php'; ?>
<section class="wrap pagehead">
  <h1>Registration.</h1><p>Complete the form below. Your submitted information will be displayed on the next page.</p>
</section>
<section class="wrap narrow">
  <form class="card" id="regForm" action="submit.php" method="post" novalidate>
    <h2>Application form</h2><p class="muted">* Required</p>
    <fieldset><legend>Basic information</legend>
      <label>Full name *<input name="name" required></label>
      <label>Email address *<input type="email" name="email" required></label>
      <label>Mobile number *<input name="mobile" inputmode="numeric" maxlength="10" required></label>
      <label>Date of birth *<input type="date" name="dob" required></label>
      <label>Gender *<select name="gender" required><option value="">Select an option</option><option>Female</option><option>Male</option><option>Non-binary</option><option>Prefer not to say</option></select></label>
    </fieldset>
    <fieldset><legend>Course &amp; address</legend>
      <label>Applying for *<select name="course" required><option value="">Choose a course</option><option>Bachelor of Engineering (BE)</option><option>Bachelor of Technology (BTech)</option><option>Master of Computer Applications (MCA)</option><option>Other</option></select></label>
      <label>Address *<textarea name="address" rows="3" required></textarea></label>
      <label>City *<input name="city" required></label>
      <label>State *<input name="state" required></label>
    </fieldset>
    <label class="check"><input type="checkbox" name="confirm" value="1" required> I confirm that the information provided is accurate. *</label>
    <button class="btn" type="submit">Submit application</button>
    <p class="muted">Your details will be displayed after successful validation.</p>
  </form>
</section>
<?php include 'footer.php'; ?>
