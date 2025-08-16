 <?php 

include "./inc/db.php";
include "./inc/form.php";
include "./inc/select.php";
include "./inc/close.php";



?>

<?php include_once "./parts/header.php"; ?>


<div class="container">
 
<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
  <div class="col-md-5 p-lg-5 mx-auto my-5">
    <h1 class="display-4 font-weight-normal">Win with  el Doc</h1>
    <p class="lead font-weight-normal">Just wate a few days</p>
    <h3 id="countdown"></h3>
    <a class="btn btn-outline-secondary" href="#">Coming soon</a>
  </div>
 
</div>

<ul class="list-group list-group-flush">
  <li class="list-group-item">تابع البث الماشر علي صفحتي علي الفيس بوك</li>
  <li class="list-group-item">ساقوم ببث مباشر لمده ساعه عباره غن اساله واجوبه حره للجميع</li>
  <li class="list-group-item">خلال الساعه سيتم فتح صفحه التسجيل هنا</li>
  <li class="list-group-item">في نهايه البث سيتم اختيار اسم واحد </li>
  <li class="list-group-item">  canva الرابح سيحصل علي نسخه مجانيه من برنامج  </li>
</ul> 

<div class="position-relative ">
  <div class="col-md-5 p-lg-5 mx-auto my-5">
<form  action="<?php $_SERVER['PHP_SELF']?>" method="POST">
  <h3> please recorde your information</h3>
  <div class="mb-3">
    <label for="FristName" class="form-label">Frist Name</label>
    <input type="text" name="fristName" class="form-control" value="<?php echo $FristName ?>" id="FristName"      >
    <div id="emailHelp" class="form-text error"><?php echo $errors["FristNameError"]?></div>
  </div>
  <div class="mb-3">
    <label for="LastName" class="form-label">Last Name</label>
    <input type="text" name="LastName" class="form-control" value="<?php echo $LastName ?>" id="LastName" >
    <div id="emailHelp" class="form-text error"><?php echo $errors["LastNameError"]?></div>
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email address</label>
    <input type="text" name="email"  class="form-control"  value="<?php echo $email ?>" id="email" >
    <div id="emailHelp" class="form-text error"><?php echo $errors["emailError"]?></div>
</div>
  
  <button type="submit"  name="submit" class="btn btn-primary">Submit</button>
</form>
</div>
 
</div>
<div class="loadercon">
<div id="loader">
	<canvas id="circularLoader" width="200" height="200"></canvas>
</div>

</div>
<!-- Button trigger modal -->
 <div class="d-grid gap-2 my-5 col-8 mx-auto">
<button  id="winner" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
  shoce the winner
</button>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">The Winner</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <?php foreach($users as $user): ?>
        <h3 class ="card-title display-3 text-center  " class="card-text" ><?php echo htmlspecialchars($user['fristName']) . ''.  htmlspecialchars($user['LastName']) . "<br>" . htmlspecialchars($user['email']);?> <h3>
        <?php endforeach;?>  
      </div>
      
    </div>
  </div>
</div>
  
</div>

<div id ="cards" class="row mb-5 pb-5" >
  


  <!-- <div class= "col-sm-6">
     <div class = "card my-2 bg-light">
      <div class ="card-body">
    <h5 class ="card-title" class="card-text" ></h5>
</div>
</div>
  </div> -->
     
<?php
include "./parts/footer.php";
?>

