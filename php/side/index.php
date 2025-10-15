<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="style.css">
<body>



<header class="flex-container">
    <H1>Prompt Generator</H1>
</header>


<?php

$prompt = "";
$ErrorMessages = array("role"=>"", "target"=>"", "format"=>"", "application"=>"", "example"=>"","code"=>"");
$data = array("role"=>"", "target"=>"", "format"=>"", "application"=>"", "example"=>"", "code"=>"");
$not_empty =   false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $temp_not_empty = true;
    foreach ($data as $key => $value) {
    if (empty($_POST[$key])) 
        {
        if ($key == "example" or $key == "code")
        {}
        else{
            $ErrorMessages[$key] = "Fülle dieses Feld aus";
            $temp_not_empty = false;
        }
            
        }
    else
    {
        $data[$key] = test_input($_POST[$key]);
    }

    }
    $not_empty = $temp_not_empty;
if ($not_empty) {
      $prompt = create_prompt($data);
    }
}

function test_input($data){
    $data = trim($data);
    $data = stripcslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
function create_prompt($data){
    $prompt = "Rolle: " . $data["role"] . "\n Ziel: " . $data["target"] . "\n Format: " . $data["format"] . "\n Aufgabe: " . $data["application"];
    if ($data["example"] !="") $prompt = $prompt . "\n Beispiel: " . $data["example"];
    if ($data["code"] !="") $prompt = $prompt . "\n Code: " . $data["code"]; 
    
    return $prompt;
}

?>
<main class="flex-container">
    <div id="form_container" class="flex-container">
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label for="role">Rolle:</label><br>
        <input type="text" name="role">
        <span class="error"> <?php echo $ErrorMessages["role"]; ?></span>
        <br>

        <label for="target">Ziel:</label><br>
        <input type="text" name="target">
        <span class="error"> <?php echo $ErrorMessages["target"]; ?></span>
        <br>
        
        <label for="Ton/Format">Ton/Format</label><br>
        <input type="text" name="format">
        <span class="error"> <?php echo $ErrorMessages["format"]; ?></span>
        <br>
        
        <label for="application">Anweisungen</label><br>
        <textarea name="application" rows="5" cols="40"></textarea>
        <span class="error"> <?php echo $ErrorMessages["application"]; ?></span>
        <br>
        
        <label for="example">Beispiel</label><br>
        <textarea name="example" rows="5" cols="40"></textarea>
        <br>
        <label for="code">Code</label><br>
        <textarea name="code" rows="5" cols="40"></textarea>
        <br>


        <input value="Promp erstellen" type="submit">
        </form>
    </div>
<div class="flex-container" id="prompt_container">
    
        <?php
        if($not_empty){
                echo "<input value='Copy' type='button' name='copy_clipboard' id='copy_clipboard'>";
                echo "<p id='prompt'>$prompt</p>";
        }
        ?>


</div>
    
</main>


<footer>
    <div class="flex-container">
        

    </div>
</footer>
<script>
    document.getElementById("copy_clipboard").onclick =function(){
        copyToClipboard(document.getElementById("prompt"))
    }
    function copyToClipboard(e) {
    var tempItem = document.createElement('input');

    tempItem.setAttribute('type','text');
    tempItem.setAttribute('display','none');
    
    let content = e;
    if (e instanceof HTMLElement) {
    		content = e.innerHTML;
    }
    
    tempItem.setAttribute('value',content);
    document.body.appendChild(tempItem);
    
    tempItem.select();
    document.execCommand('Copy');

    tempItem.parentElement.removeChild(tempItem);
}
</script>
</body>
</html>
