<html>

<head>
    <title>Project 7-2: Adding Employees to a Database</title>

    <style>

        div#message{
            text-align: center;
            margin-left: auto;
            margin-right: auto;
            width: 40%;
            border: solid 2px green;
        }

    </style>
</head>

<body>

<h2>Project 7-2: Adding employees to a Database</h2>
<h3>Add New Employee</h3>

<form action="Try%20This%207-2%20Adding%20Employees%20to%20a%20Database.php" method="post">
    Employee name: <br/>
    <input type="text" name="emp_name" size="40/">
    <p></p>
    Employee designation: <br/>
    <input type="text" name="emp_desig" size="40"/>
    <p></p>
    <input type="submit" name="submit" value="Submit" title="Click to submit the form"/>
</form>

<!-- "If PHP generates a message after the form, that message will naturally appear below the form in the browser.
      This is because the HTML output follows the order in which PHP and HTML generate it."[1]  -->

<?php

// if form submitted
// process form input
if (isset($_POST["submit"])){

    $mysqli = new mysqli("localhost", "root", null);

    if ($mysqli->connect_error){
        echo "ERROR: Cannot connect to the host.<br/>".mysqli_connect_error();
    }


    if ($mysqli->query("CREATE DATABASE IF NOT EXISTS employee"))
        echo "Database was created successfully.";
    else
        echo "Database was not created successfully.";

    $mysqli->select_db("employee");

    // open message block
    echo '<div id="message">';

    // retrieve and check input values
    $inputError = false;
    if (empty($_POST['emp_name'])){
        echo "ERROR: employee name is empty!";
    } else{
        $name=$mysqli->escape_string($_POST['emp_name']);
    }

    if (empty($_POST['emp_desig'])){  // "A better implementation"[1]
        echo 'Employee designation is empty!';
        $inputError = true;
    }else{
        $designation = $mysqli->escape_string($_POST['emp_desig']);
    }

    // add values to database using INSERT query
    if ($inputError == false){

        $sql = "INSERT INTO employees(names, destination) VALUES ('$name', '$designation')";

        if($mysqli->query($sql) !== false)
            echo "New employee record added with ID: ".$mysqli->insert_id;
        else
            echo "ERROR: Could not execute query: $sql.".$mysqli->error;

    }

    // close message block
    echo '</div>';

    // close connection
    $mysqli->close();

}


?>

</body>

</html>


Reference:
1. https://chatgpt.com/c/6af2cded-0aa4-83ee-9d76-d1cffd8176f8