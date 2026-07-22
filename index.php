<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practice PHP</title>
</head>
<body>
    
    <?php
        
        $me = ["name" => "kier June Bert Tubig", "age" => "19", "address" => "Sulipan, Apalit, Pampanga"];
        echo "<h1>MY BIO-DATA</h1>";
        echo "<b>Name: </b><i>";
        echo $me["name"];
        echo "<br>";
        echo "<b>Age: </b><i>";
        echo $me["age"];
        echo "<br>";
        echo "<b>Address: </b><i>";
        echo $me["address"];
        echo "<br><br>";    
        print "I am $me[name],". " and ". " I am $me[age]". " Years  Old,". " I'm From $me[address]";

        $txt = "PHP";
        echo "<br>";
        print "I love ". $txt . " weh";
        echo "<br><br>";

        echo '<button onclick="clickMe()">Click me</button>';
        echo  "<Script>
        function clickMe(){
            alert ('HELLO WORLD');
        }
        </Script";
        
    ?>

    
</body>
</html>