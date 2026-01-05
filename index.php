<!DOCTYPE html>
<html>
    <head>
<link rel="stylesheet" href="Style.css">
<link rel="icon" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAOEAAADhCAMAAAAJbSJIAAAAbFBMVEX///8CAgIAAAAwMDDW1tawsLCzs7NsbGyvr697e3svLy9+fn7h4eHa2tqUlJT8/Py/v7+goKDQ0NAmJiZzc3M3NzdNTU2Hh4f29vZnZ2cbGxtZWVnv7++6urqOjo5hYWEMDAwiIiIWFhY+Pj5+etNFAAADX0lEQVR4nO3c63aiMBSGYYzHsSh4ti32ML3/e5xQRyuBGSHsJCx8n3+s1W75CiEHUqMIAAAAAAAAAAAAAAAAAAAAAAAAAAAA+LEazoc+zIerMAFnyp9xkIRTNfBFTcMl9JMyaEL3wiZUy8XIrcVShU04cf4x48AJ3T/kZr1P2P9rSEKHSCiEhA6RUEjohDPnHxM6Yf+vIQnbC53w0dphIlK4WCV0wsI1XO8OAnUPu/XtYZcSjpXaCNSdF5fWAs4Pn9RAqfR6mDwppYYCdYe6zq+fwzRfq3kSqNtc/KnU67XNZPv8by2TUBfaZ5fD5FXfGrFAXQvZKb0GHG2+18SkEg7UfHQ5TtJJ9r+f92PyvegnmHAQap37Hw7ngJIJdUSJB7OM4/5vQNGEOuL+KFBOwOLlElA2oY74shCo19rpmk86YZ7xJFCwpbebgOIJdcQ3mZGgteP7bUD5hDrie9DGGG8KAXUvJlB0WCwZrLvPpcV8+emsJneM10aReFb8gVW5aFr56e4lS/Nc6r1OLA5Q4soXhkbRZZCA2bR8LveZg2jd1dT5pWmAcVu8swk4uJ015AE39YqoL++NsdQE652oETCuGTBAY6xogjYBf9ev4rcxHp9lAjaqotSzt54x/rLaY9LmCp4L+GqM6YfdJhrzIfPZuIz68NIYSz1yvZOzfYoWqyj3O9ySrVXA8i3a/Aqey2xdj8TXQgEt73RdyBz1SbO7hu2eooVCW/cPVIt2aAasNVSrLuRlp2nadENiKaDNQ+a7kJ9naeP+UN9ZIgGVx8FpozGNGTC2vEV9jmmiJuNSqYeM90li3bmFVDcRYKKvG2OtuWvrodq5zC7AYk1WpzFazweNgCHm+FFlYzSXXIoB87603sZuo+gy1KLp3bW21Diz4+neUlyn1toiR+ul8w6tlz7AmnfU//cW0QO8eyrMFPr5/vAB3gFH/X+PHyVO9mK4/4eju7KbHn00F95Ps+nAfhqPe6I+w3T6Lve13byCy4eGgfa1Ve1NlBi1bTqzN7G8g1Zmf+lbt/aX9n+PcP93spOwPRI6REIhJHSIhEJCJ3y0/+xygYQOkVAICR16jO8Y6v/3RHlCQkfGHu7QC/dDp0q9/95EAAAAAAAAAAAAAAAAAAAAAAAAAAAAdNQflBQzVx7ouEsAAAAASUVORK5CYII=">
<title>  Separate the digit </title>
<meta name="viewport" content="width=device-width">
<meta name="description" content="طراحی رقم جداکن با php">
<meta  charset="UTF-8">
</head>
    <body>
     <br>
    <form  action="index.php" method="get">
     <br>
        <div class="div1">
     <br>
            <span><b class="a">!</b><b  class="b_red">سه <b class="b_w">رقم <b class="b_red">سه</b > <b class="b_w"> رقم کن</b> </b></b></span>
        </div>
    <br>
<div style="text-align: center;">
    <label class="l1"> <b>  : عدد را برای جدا کردن وارد کنید  </b></label>
    <br>
    <br>
    <input class="inp1" name="inp_id" type="text" maxlength="33" required>
    <br>
    <br>
    <button class="btn1" type="submit"> <b>تایید</b></button>
</form>
<br>
<div class="div2"> 
     <?php

if(isset($_GET['inp_id'])){

$input1 = $_GET['inp_id'];


  if(isset($_GET['inp_id'])){


    $input2 = number_format($input1);
  

  }

}

echo '<br>';


echo $input2;

    ?> 
</div>
</div>
    </body>
</html>
 <!-- 
// if(isset($_GET['inp_id'])){
// $input1 = $_GET['inp_id'];
//   if(isset($_GET['inp_id'])){
//     $input2 = number_format($input1);
//   }
// }
// echo '<br>';
// echo $input2;
-->