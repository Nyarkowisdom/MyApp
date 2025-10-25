<?php


?> 


<html>
    <head>
        <title> Form Handling</title>
    </head>
    <body>
        <style>
             td{
                background-color:powderblue;
                cursor:pointer;
                
            }
          

        </style>
        <form action="intro.php" method="post" enctype="multipart/form-data">
            <table  width="20%" style="border:5px solid gray" cellpadding="5">
                <t><td>FirstName</td><td><input type="text" name="text"/></td></tr>
                   <t><td>LastName</td><td><input type="text" name="text"/></td></tr>
                      <t><td>Date of birth</td><td><input type="text" name="text" require/></td></tr>
                         <t><td>place of birth</td><td><input type="text" name="text" require/></td></tr>
                            <t><td>Country Code</td><td><input type="text" name="text"require/></td></tr>
                               <t><td>House Number</td><td><input type="text" name="text"require/></td></tr>
                         <t><td>Identification Card</td><td><input type="text" name="text"require/></td></tr>

                <t><td>Contact</td><td><input type="text" name="text"/></td></tr>
                <t><td>Email</td><td><input type="text" name="text"/></td></tr>
                <t><td></td><td><input type="Submit" name="btn" value="Submit"/></td></tr>
            </table>
            </form>
    </body>
    </html>
    <html>
        <head>
            <title></title>

        </head>
        <body>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>"method="post" enctype="multipart/for<md-data">
        <table width="40%" style="border:1px solid gray" cellpadding="5">
        </body>

    </html>