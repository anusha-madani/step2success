<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Career Counselling</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: white;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Chat Box */
.chat-container {
    width: 400px;
    height: 600px;
    background: white;
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* Header */
.chat-header {
    background: #0d6efd;
    color: white;
    padding: 15px;
    font-weight: bold;
}

/* Messages */
.chat-box {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
}

.message {
    padding: 10px 15px;
    border-radius: 15px;
    margin-bottom: 10px;
    max-width: 70%;
}

.user {
    background: #0d6efd;
    color: white;
    margin-left: auto;
}

.bot {
    background: #f1f1f1;
}

/* Input */
.chat-input {
    display: flex;
    border-top: 1px solid #ddd;
}

.chat-input input {
    flex: 1;
    padding: 10px;
    border: none;
}

.chat-input button {
    background: #0d6efd;
    color: white;
    border: none;
    padding: 10px 15px;
}
</style>
</head>

<body>

<div class="chat-container">
    <div class="chat-header">AI Career Counselor 🤖</div>

    <div class="chat-box" id="chatBox"></div>

    <div class="chat-input">
        <input type="text" id="message" placeholder="Ask about your career...">
        <button onclick="sendMessage()">Send</button>
    </div>
</div>

<script>
function sendMessage() {
    let input = document.getElementById("message");
    let message = input.value;

    if(message.trim() === "") return;

    let chatBox = document.getElementById("chatBox");

    // user msg
    chatBox.innerHTML += `<div class="message user">${message}</div>`;

    fetch('/chat', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ message: message })
    })
    .then(res => res.text())
    .then(data => {
        chatBox.innerHTML += `<div class="message bot">${data}</div>`;
        chatBox.scrollTop = chatBox.scrollHeight;
    });

    input.value = "";
}
</script>

</body>
</html>