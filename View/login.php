<?php
include "../Controller/Loginvalidation.php";
?>
<!DOCTYPE html>
<html>
<head>
<title> Login Page </title>
<script>
function collect_data()
{
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value;
    let gender = document.querySelector('input[name="gender"]:checked');
    let valid = true;
    let message="";
    
    if(name.length <5)
    {
        message+="User Name Should be 5 Char, ";
        valid = false;
    }
    
    if(email == "")
    {
        message+="email can't be empty,  ";
        valid = false;
    }
    
    if(gender == null)
    {
        message+="Please select a gender ";
        valid = false;
    }
    else
    {
        gender = gender.value;
    }
    
    if(!valid)
    {
        alert(message);
    }
    
    return valid;
}
</script>
</head>
<body>

<h1>PHP Form Validation Example</h1>
<p style="color:red">* required filed</p>

<form method="post" action="" onsubmit="return collect_data()">

<table>

<tr>
<td> <label for="username"> Name: </label></td>
<td> <input type="text" id="name" name="name">
<span style="color:red">*</span>
<?php echo $name ?>
</td>
</tr>

<tr>
<td> <label for="email"> E-mail: </label></td>
<td> <input type="email" id="email" name="email">
<span style="color:red">*</span>
<?php echo $email ?>
</td>
</tr>

<tr>
<td> <label for="website"> Website: </label></td>
<td> <input type="text" id="website" name="website">
<?php echo $website ?>
</td>
</tr>

<tr>
<td> <label for="comment"> Comment: </label></td>
<td> <textarea id="comment" name="comment" rows="5" cols="30" style="resize:none"> </textarea>
<?php echo $comment ?>
</td>
</tr>

<tr>
<td> <label for="gender"> Gender: </label></td>
<td>
<input type="radio" id="male" name="gender" value="male"> <label>Male</label>
<input type="radio" id="female" name="gender" value="female"> <label>Female</label>
<input type="radio" id="others" name="gender" value="others"> <label>Others</label>
<span style="color:red">*</span>
<?php echo $gender ?>
</td>
</tr>

<tr>
<td>
<input type="submit" id="submit" value="Submit">
</td>
</tr>

</table>

</form>

</body>
</html>