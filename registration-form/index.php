<?php include 'include/header.php'?>
  
    <div class="container-fluid">
    <div style="margin-top: 40px;">
    <h1 style="text-align: center; color: #6A33D3; margin: 0; padding: 0;">SignUp</h1>
    <div style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 6px 6px 10px 0px #6A33D3; max-width: 500px ; margin: auto;" >
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" enctype="multipart/form-data">
    <div class="form-group">
    <input class="form-control" type="text" placeholder="First Name" name="first_name">
    </div>

    <div class="form-group">
    <input class="form-control" type="text" placeholder="Last Name" name="last_name">
    </div>
   
    <div class="form-group">
    <input class="form-control" type="email" placeholder="E-mail" name="email">
    </div>
    <div class="form-group">
    <input class="form-control" type="password" placeholder="Password" name="pwd">
    </div>
    <div class="form-group">
    <input  class="form-control" type="number" placeholder="Mobile Number" name="phone">
    </div>
    <div class="form-group">
    <input style = "background-color: #d9eafaff;" type="file" placeholder="Choose File" name="myfile">
    </div>
    <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="gender" id="inlineRadio1" value="Male">
    <label class="form-check-label" for="inlineRadio1">Male</label>
    </div> 
    <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="gender" id="inlineRadio1" value="Female">
    <label class="form-check-label" for="inlineRadio1">Female</label>
    </div>
        <div class="form-group">
    <button class="btn btn-success btn-lg" type="submit" name="submit">Next</button>
    </div>

    <?php require 'backend/logic.php'?>

    </form>
    </div>
    </div>
    </div>

<?php include 'include/footer.php'?>