<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <form method = "POST">
            <label>Name</label>
            <input type="Letters" name="Name:  " required><br>
            <label>Subject 1</label>
            <input type="number" name="num1" required><br>
            <label>Subject 2</label>
            <input type="number" name="num2" required><br>
            <label>Subject 3</label>
            <input type="number" name="num3" required><br>
            <label>Subject 4</label>
            <input type="number" name="num4" required><br>
            <label>Subject 5</label>
            <input type="number" name="num5" required><br>
            <button type="submit" name="submit">Average<button>
    </form>
    <?php
        if(isset($_POST{"submit"})) {
            $num1 = $_POST["num1"];
            $num2 = $_POST["num2"];
            $num3 = $_POST["num3"];
            $num4 = $_POST["num4"];
            $num5 = $_POST["num5"];

            $totalsum = ($num1 + $num2 + $num3 + $num4 + $num5);
            $totalave = ($totalsum / 5);
            echo "Total Average is $totalave";
        }
        ?>
                
</body>
</html>