
<div style="
display:flex;
justify-content:center;
margin:70px 0;
">

<div style="
background:#f7efe3;
padding:35px 45px;
border-radius:18px;
box-shadow:0 8px 20px rgba(0,0,0,0.08);
text-align:center;
max-width:520px;
width:100%;
border:1px solid rgba(0,0,0,0.04);
transition:0.3s;
">

<h2 style="
margin-bottom:8px;
font-size:28px;
font-weight:600;
color:#333;
">
Enjoying PG Life?
</h2>

<p style="
color:#6d6d6d;
font-size:15px;
margin-bottom:22px;
">
Your feedback helps us improve the platform.
</p>

<a href="app_review.php"
style="
display:inline-flex;
align-items:center;
gap:8px;
background:#3BAA84;
color:white;
padding:12px 24px;
border-radius:10px;
text-decoration:none;
font-weight:500;
font-size:15px;
box-shadow:0 4px 10px rgba(59,170,132,0.35);
transition:all 0.25s ease;
"
onmouseover="this.style.background='#2f9573'"
onmouseout="this.style.background='#3BAA84'"
>

⭐ Rate the App

</a>

</div>
</div>
        <div class="footer-copyright">
            © 2026 Copyright PG Life
        </div>
    </div>
</div>

<!-- ================= STUDENT ASSISTANT ================= -->

<style>
#assistant-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgb(225, 235, 236), #ddeff1);
    color: #fff;
    font-size: 26px;
    border: none;
    cursor: pointer;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    z-index: 9999;
}

#assistant-box {
    position: fixed;
    bottom: 100px;
    right: 20px;
    width: 340px;
    height: 460px;
    background: #ffffff;
    border-radius: 18px;
    display: none;
    flex-direction: column;
    box-shadow: 0 20px 40px rgba(0,0,0,0.25);
    z-index: 9999;
}

#assistant-header {
    background: linear-gradient(135deg, #46cde5, #25d1eb);
    color: white;
    padding: 14px;
    font-weight: 600;
    border-radius: 18px 18px 0 0;
}

#assistant-messages {
    flex: 1;
    padding: 12px;
    overflow-y: auto;
    background: #f8fafc;
}

.chat-ai {
    background: #e0e7ff;
    color: #1e3a8a;
    padding: 10px 14px;
    border-radius: 14px;
    margin-bottom: 10px;
    max-width: 80%;
}

.chat-user {
    background: #2563eb;
    color: white;
    padding: 10px 14px;
    border-radius: 14px;
    margin-bottom: 10px;
    max-width: 80%;
    margin-left: auto;
}

#assistant-input {
    border: 1px solid #c7d2fe;
    border-radius: 20px;
    padding: 10px;
    margin: 10px;
}

.app-review-card{
background:#ffffff;
padding:25px;
border-radius:12px;
text-align:center;
box-shadow:0 4px 15px rgba(0,0,0,0.1);
margin:40px auto;
width:420px;
}

.app-review-card h3{
margin-bottom:8px;
font-weight:600;
}

.app-review-card p{
color:#777;
font-size:14px;
margin-bottom:18px;
}

.app-review-btn{
background:#4CAF50;
color:white;
padding:10px 20px;
border-radius:8px;
text-decoration:none;
font-weight:500;
}

.app-review-btn:hover{
background:#3e9142;
}
</style>

<button id="assistant-btn">🎓</button>

<div id="assistant-box">
    <div id="assistant-header">Student Assistant 🤖</div>

    <div id="assistant-messages">
        <div class="chat-ai">
            Hi 👋 Ask me like:<br>
            “PG for girls under 8000 in Pune”
        </div>
    </div>

    <input type="text" id="assistant-input" placeholder="Type your question..." />
</div>

<script>
document.getElementById("assistant-btn").onclick = () => {
    const box = document.getElementById("assistant-box");
    box.style.display = box.style.display === "flex" ? "none" : "flex";
};

document.getElementById("assistant-input").addEventListener("keypress", function (e) {
    if (e.key === "Enter") {
        const msg = this.value.trim();
        if (!msg) return;
        this.value = "";

        const chat = document.getElementById("assistant-messages");
        chat.innerHTML += `<div class="chat-user">${msg}</div>`;

        fetch("api/ai_chat.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: "message=" + encodeURIComponent(msg)
        })
        .then(res => res.json())
        .then(data => {
            chat.innerHTML += `<div class="chat-ai">${data.reply}</div>`;
            chat.scrollTop = chat.scrollHeight;
        });
    }
});
</script>

<!-- ================= ORIGINAL SCRIPTS ================= -->
<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/common.js"></script>
