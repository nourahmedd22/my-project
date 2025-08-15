<?php 
$Firstname = $Firstname ?? '';
$Lastname = $Lastname ?? '';
$email = $email ?? '';

include './inc/conn.php';
include './inc/form.php';

include './inc/select.php';

?>
<?php include_once './parts/header.php'; ?>

<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
 <div class="col-md-5 p-lg-5 mx-auto">
    <img src="images\Screenshot 2025-08-15 161822.png" alt="">
      <h1 class="display-4 fw-normal">Win with nour</h1>
      <p class="lead fw-normal">Timer for opening the registration</p>
      <h3 id="countdown"></h3>
      <p class="lead fw-normal">To withdraw to win a free copy of the program</p>
     
         <div class="container">
          <h3> READ THE INSTRUCTIONS </h3>
        <ul class="list-group list-group-flush">
  <li class="list-group-item">follow the live broadcast on my facebook page on the date mentioned above</li>
  <li class="list-group-item">i will broadcast live for an hour which is a question and answers for everyone</li>
  <li class="list-group-item">during this hour the registration page will be opened for your name and email</li>
  <li class="list-group-item">by the end of the broadcast one person will be chosen randomly</li>
  <li class="list-group-item">the winner will get a free copy of the programs</li>
    </ul>
    </div>

</div>



     <div class="container">
<div class="position-relative text-center ">
 <div class="col-md-5 p-lg-5 mx-auto my-5">
<form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST" >
    <h3> Please enter your personal information </h3>
  <div class="mb-3">
    <label for="Firstname" class="form-label">Firstname</label>
    <input type="text"  name="Firstname"  class="form-control" id="Firstname" value="<?php echo $Firstname ?>">
  <div class="form-text error"><?php echo $errors['firstnameError'] ?></div>
  </div>
  <div class="mb-3">
    <label for="Lastname" class="form-label">Secondname</label>
    <input type="text"  name="Lastname" class="form-control" id="Lastname" value="<?php echo $Lastname ?>">
    <div class="form-text error"><?php echo $errors['lastnameError'] ?></div>
  </div>


<div class="mb-3">
    <label for="email" class="form-label">Email address</label>
    <input type="text" name="email" class="form-control" id="email"  value="<?php echo $email ?>">
    <div class="form-text error"><?php echo $errors['emailError'] ?></div>
  </div>


  <button type="submit" name="submit" class="btn btn-primary">Submit</button>
</form>

</div>
</div>

<div class="loader-con">
<div id="loader">
	<canvas id="circularLoader" width="200" height="200"></canvas>
</div>
</div>


<div class="d-grid gap-2 col-6 mx-auto my-5">
<button type="button" id="winner" class="btn btn-primary">
choose the winner
</button>
</div>

<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
    
        <h5 class="modal-title" id="modalLabel">THE WINNER IS</h5>
    
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <?php foreach($users as $user): ?>
        <h5 class="display-3 text-center modal-title" id="modalLabel"><?php echo htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastname']) ?></h5>
        <?php endforeach; ?>
      </div>
     
    </div>
  </div>
</div>






<?php include './inc/db_close.php'; ?>
<?php include './parts/footer.php'; ?>










