<?php 

include './inc/conn.php';
include './inc/form.php';
include './inc/select.php';











?>
<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./css/bootstrap.rtl.min.css" >
  <link rel="stylesheet" href="./css/style.css">
  <title>Document</title>
</head>
<body>
<div class="container">







<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
      <h1 class="display-4 fw-normal">جرب حظك</h1>
      <p class="lead fw-normal">قريبا</p>
      <p id="demo"></p>

      <a class="btn btn-outline-secondary" href="#">Coming soon</a>
    </div>
  </div>


<!--
  <ul class="list-group list-group-flush">
  <li class="list-group-item">الموقع علشاني</li>
  <li class="list-group-item">المنتج جي بكرا علي البث المباشر</li>
  <li class="list-group-item">جرب حظك ممكن تكسب</li>
  <li class="list-group-item">يلا بينا</li>
  <li class="list-group-item">ديه اخر حاجه </li>
</ul>
-->

<div class="position-relative  text-center ">
    <div class="col-md-5 p-lg-5 mx-auto my-5">

<form  action="index.php" method="POST">
  <<h3>دخل معلوماتك</h3>




  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">الاسم الاول</label>
    <input type="text" name="firstname" value="<?php echo htmlspecialchars($firstname); ?>"  class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text error"><?php echo $errors['firstnameError'];?> </div>
  </div>

  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">الاسم الاخير </label>
    <input type="text" name="lastName" value="<?php echo htmlspecialchars($lastName); ?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text error"><?php echo $errors['lastNameError'];?></div>
  </div>

  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">الايميل </label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text error"><?php echo $errors['emailError'];?></div>
  </div>

  <button type="submit" name="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
</div>














<div class="container mt-5">
    
    <div class="row">
        <?php foreach($users as $user): ?>
            <div class="col-sm-6">
                <div class="card my-1 bg-light">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?php echo htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastName']); ?>
                        </h5>
                        <p class="card-text">
                            <?php echo htmlspecialchars($user['email']); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
</div>




<script src= "./js/bootstrap.bundle.min.js" ></script>




<script src="./js/script.js"></script>

</body>
</htm