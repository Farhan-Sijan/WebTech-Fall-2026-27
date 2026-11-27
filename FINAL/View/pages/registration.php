<!DOCTYPE html>
<html lang = "en-US">
    <head>
        <meta charset="UTF-8">
        <title> Registration </title>
        <link rel="stylesheet" href="../Design/Design.css">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <h1> Registration Page </h1>
        <form method ="post" action="" target="_blank"> 
            <label for="Name"> Name </label>
            <input type="text" id="Name" name="name">

            <label for="phone"> Phone </label>
            <input type="tel" id="Phone" name="phone">

            <label for="Email"> Email </label>
            <input type="email" id="Email" name="Email">

            <label for="Username"> Username </label>
            <input type="text" id="Username" name="Username">

             <label for="Password"> Password </label>
            <input type="password" id="Password" name="Password">

            <input type="submit" id="submit" value="Register">

        </form>
    </body>
</html>

<?php


$number1=20;

$number2=30;

var_dump($number1);
echo"<br>";
var_dump($number2);



echo"<br>";
echo"<br>";


// associative array 


$name=array("Name"=>"Farhan","CGPA"=>3.77,"id"=>"24-56435-1");

var_dump($name);


echo"<br>";
echo"<br>";



//practice for each loop

foreach($name as $x=>$y)
    {
        echo "$x = $y <br>";
    }


echo"<br>";


// class object 


class calculation{

public $a, $b, $c;
 
   function sum()
   {
      $this->c=$this->a + $this->b; 
      return $this->c;
   }

   function sub()
   {
    $this->c=$this->a - $this->b;
    return $this->c;
   }

}

   $c1 = new calculation();
   
   $c1->a=20;
   $c1->b=10;
   
   $c2=new calculation();

   $c2->a=30;
   $c2->b=10;

   echo "sum value is : ". $c1->sum()."<br>";
   echo "sum value is : ".$c2->sub()."<br>";

//constractor 

class person{
   
       public $name;
       public $age;

       function __construct($name,$age)
       {
        $this->name=$name;
        $this->age=$age;
       }

       function show()
       {
        echo $this->name." - ".$this->age."<br>";
       }
}

$p1=new person("Farhan",24);

$p2=new person("sijan",20);

$p1->show();
$p2->show();


?>