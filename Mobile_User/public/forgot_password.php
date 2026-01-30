<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<meta charset="UTF-8">
<style>
body{font-family:Arial;background:#f4f6f8}
.container{
    max-width:400px;
    margin:80px auto;
    padding:25px;
    background:white;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}
input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
}
.btn{
    width:100%;
    padding:10px;
    background:#667eea;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
.msg{
    margin-top:15px;
    padding:10px;
    border-radius:5px;
    display:none;
}
.success{background:#e6fffa;color:#065f46}
.error{background:#fee2e2;color:#991b1b}
</style>
</head>

<body>

<div class="container">
    <h2>🔑 Forgot Password</h2>

    <form id="forgotForm">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button class="btn">Send Reset Link</button>
    </form>

    <div id="msg" class="msg"></div>

    <p style="text-align:center;margin-top:15px">
        <a href="login.php">← Back to Login</a>
    </p>
</div>

<script>
document.getElementById('forgotForm').addEventListener('submit', async e => {
    e.preventDefault();

    const email = new FormData(e.target).get('email');

    const res = await fetch('../api/forgot_password_api.php', {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({ email })
    });

    const data = await res.json();
    const msg = document.getElementById('msg');

    msg.style.display = 'block';

    if(data.success){
        msg.className = 'msg success';
        msg.innerText = '📧 Password reset link sent. Check your email.';
    } else {
        msg.className = 'msg error';
        msg.innerText = data.message;
    }
});
</script>

</body>
</html>
