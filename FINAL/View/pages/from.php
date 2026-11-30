<?php
include "../../Controller/fromController.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Validation</title>
  <link rel="stylesheet" href="../Design/form.css">
</head>
<body>

 <h1>from validation</h1>

  <form method="post" action="">

  <label for="name">name</label>
  <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name); ?>">
  <span class ="error">
    <?php echo $NameError; ?> </span>

    <label for="Email">Email</label>
    <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
    <span class="error">
        <?php echo $EmailError; ?> </span>

        <label for="phone">phone</label>
        <input type="tel" id="Phone" name="Phone" value="<? php echo htmlspecialchars("$Phone"); ?>">
        <span class="error">
            <?php echo $PhoneError; ?> </span>

        <label> gender : </label>

        <input type="radio" id ="Female" name="Gender" value="Female">
        <label for="Female">Female</label>

        <input type="radio" id="Male" name="Gender" value="Male">
        <label for="Male">Male </label>

        <span class="error">
   <?php echo $GenderError; ?> </span>


   <label for="UserName">UserName</label>
   <input text="text" id="UserName" name="UserName" value="<? php echo htmlspecialchars("$UserName"); ?>">

           <span class="error">
                <?php echo $UserNameError; ?>
            </span>

            <label for="Password">Password</label>
            <input type="password" id="Password" name="password">
            <span class="error">
                <?php echo $PasswordError; ?>
            </span>

            <input type="submit" id="submit" value="Register">   
    
</body>
</html>