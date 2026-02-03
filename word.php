<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Counter</title>
    <style>
        h2, p { font-family: cursive; }
        textarea { 
            width: 100%; 
            max-width: 500px; 
            padding: 10px;
            border-radius: 5px;
            resize: vertical; /* Allows user to expand height but not width */
        }
    </style>
</head>
<body>
    <h2>Texts</h2>
    <p>Start writing today</p>
    
    <form method="POST">
       <textarea name="txtbox" rows="8" placeholder="Start typing your story here..."><?php echo isset($_POST['txtbox']) ? htmlspecialchars($_POST['txtbox']) : ''; ?></textarea>
        <br><br>
        <button type="submit" name="submit">Submit</button>
    </form>

    <?php
    
    if (isset($_POST["submit"])) {
        
        
        $userInput = $_POST['txtbox'];

        if (!empty($userInput)) {
            
            $count = str_word_count($userInput);
            
            
            $word_list = str_word_count($userInput, 1);

            echo "<div class='results'>";
            echo "<strong>Total Words:</strong> " . $count . "<br>";
            echo "</div>";
        } else {
            echo "<p style='color:red;'>Please enter some text first.</p>";
        }
    }
    ?>
</body>
</html>
