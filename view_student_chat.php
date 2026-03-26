<?php
session_start();
require "includes/database_connect.php";

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$student_id = $_SESSION['user_id'];

if(!isset($_GET['chat_id'])) { die("Chat ID missing"); }
$chat_id = (int)$_GET['chat_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Chat with Owner</title>
<style>
body{
    font-family:Arial; 
    background:#e5ddd5; 
    margin:0;
    padding:0;}
.chat-container{
    width:500px; 
    max-width:90%; 
    margin:40px auto;
    display:flex; 
    flex-direction:column;
    height:600px;
    background:#fff; 
    border-radius:10px; 
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    overflow:hidden;}
.chat-title{
    font-size:20px; 
    font-weight:bold; 
    padding:15px; 
    text-align:center; 
    background:#075e54; 
    color:#fff; 
    border-radius:10px 10px 0 0;
}
.chat-box{
    flex:1; 
    padding:15px; 
    display:flex; 
    flex-direction:column; 
    gap:8px; 
    overflow-y:auto; 
    background:#ece5dd;
}
.message{
    padding:10px 15px; 
    max-width:70%; 
    border-radius:20px; 
    font-size:14px; 
    word-wrap:break-word; 
    display:inline-block; 
    line-height:1.4; 
    position:relative;
}
.user{
    background:#dcf8c6; 
    margin-left:auto; 
    text-align:right;
}
.owner{
    background:#fff; 
    margin-right:auto; 
    text-align:left;
}
.input-area{
    display:flex; 
    padding:10px; 
    border-top:1px solid #ddd; 
    gap:5px; 
    background:#f0f0f0;
}
.input-area input{
    flex:1; 
    padding:12px 15px; 
    border-radius:25px; 
    border:1px solid #ccc; 
    font-size:15px; 
    outline:none;
}
.input-area button{
    padding:12px 25px; 
    border-radius:25px; 
    border:none; 
    background:#075e54; 
    color:white; 
    cursor:pointer; 
    font-weight:bold;
    }
    small{
    font-size:10px;
    color:gray;
    display:block;
    margin-top:3px;
}
</style>
</head>
<body>

<div class="chat-container">
<div class="chat-title">Chat with Owner</div>
<div class="chat-box" id="chat-box"></div>
<div class="input-area">
<input type="text" id="message" placeholder="Type message">
<button onclick="sendMessage()">Send</button>
</div>
</div>

<script>
let chat_id = "<?php echo $chat_id; ?>";

function sendMessage() {
    let msg = document.getElementById("message").value.trim();
    if(msg === "") return;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "send_message.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        loadMessages(); // refresh chat
    }
    xhr.send("chat_id=" + chat_id + "&message=" + encodeURIComponent(msg));
    document.getElementById("message").value = "";
}

function loadMessages(){
    let xhr = new XMLHttpRequest();
    xhr.open("GET","load_messages.php?chat_id="+chat_id,true);
    xhr.onload=function(){
        let chatBox = document.getElementById("chat-box");
        chatBox.innerHTML = this.responseText;
        chatBox.scrollTop = chatBox.scrollHeight;
    }
    xhr.send();
}

// 🔁 Auto refresh
setInterval(loadMessages,1000);

// 🔥 ADD THIS LINE
loadMessages();

document.getElementById("message").addEventListener("keypress", function(e){
    if(e.key === "Enter") sendMessage();
});
</script>

</body>
</html>