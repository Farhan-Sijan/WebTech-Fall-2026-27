<?php
function NameValid($Name)
{
    if ($Name=="") {
        return "Enter Your Name";
    }

    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/",$Name)) {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }

    return "";
}

 function Gendervalid($Gender)
 {
    if($Gender=="")
        {
            return "select your gender";
        }

        return "";
 }

function emailvalid($Email)
{
    if($Email=="")
        {
            return "Enter your Email";
        }
        if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
            {
                return "Enter valid email";
            }

            return "";


}

function phonevalid($Phone)
{
    if($Phone=="")
        {
            return "Enter your phone number ";
        }

        if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/",$Phone))
            {
                return  "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";

            }

            return "";
}


function validUserName($UserName)
{
    if($UserName=="")
        {
            return "Enter your user name ";
        }
            if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "enter password";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}






$Name = $Email = $Phone = $UserName = "";
$NameError = $EmailError = $PhoneError = $GenderError = $UserNameError = $PasswordError = "";




if(($_SERVER["REQUEST_METHOD"] ?? "")=="POST") 
    {


  $Name=trim($_POST["Name"] ?? "");
   $Phone=trim($_POST["Phone"]?? "");
   $Gender=$_POST["Gender"] ?? "";
   $Email=trim($_POST["Email"]?? "");
     $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";

    $NameError = NameValid($Name);
    $PhoneError=phonevalid($Phone);
    $EmailError=emailvalid($Email);
    $GenderError=Gendervalid($Gender);
    $UserNameError=validUserName($UserName);
    $PasswordError=validatePassword($Password);

}

?>