<?php
if(isset($_POST['action'])){
    file_put_contents("gate_status.txt", $_POST['action']);
    echo "✅ Gate command: ".$_POST['action'];
} else {
    echo "❌ No action";
}
?>
