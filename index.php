<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katiba Chatbot - MUST</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .chat-container { width: 100%; max-width: 500px; height: 80vh; background: #ffffff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); display: flex; flex-direction: column; overflow: hidden; }
        .chat-header { background: #007bff; color: white; padding: 15px; text-align: center; font-size: 1.2rem; font-weight: bold; }
        .chat-box { flex: 1; padding: 20px; overflow-y: auto; background: #e9ecef; }
        .message { margin-bottom: 15px; max-width: 80%; padding: 10px 15px; border-radius: 8px; font-size: 0.95rem; line-height: 1.4; }
        .user-message { background: #007bff; color: white; margin-left: auto; border-bottom-right-radius: 0; }
        .bot-message { background: #ffffff; color: #333; margin-right: auto; border-bottom-left-radius: 0; border: 1px solid #dee2e6; }
        .chat-input-area { display: flex; padding: 15px; background: #ffffff; border-top: 1px solid #dee2e6; }
        .chat-input { flex: 1; padding: 10px 15px; border: 1px solid #ced4da; border-radius: 20px; outline: none; font-size: 1rem; }
        .send-btn { background: #007bff; color: white; border: none; padding: 0 20px; margin-left: 10px; border-radius: 20px; cursor: pointer; font-weight: bold; transition: background 0.2s; }
        .send-btn:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="chat-container">
    <div class="chat-header">Katiba Awareness Chatbot</div>
    <div class="chat-box" id="chatBox">
        <div class="message bot-message">Habari! Karibu kwenye mfumo wa Katiba. Unaweza kuniuliza maswali kuhusu Haki na Wajibu wako kisheria. (Mfano: "Haki ya kuishi ni nini?")</div>
    </div>
    <div class="chat-input-area">
        <input type="text" id="userInput" class="chat-input" placeholder="Andika swali lako hapa..." onkeypress="checkEnter(event)">
        <button class="send-btn" onclick="sendMessage()">Tuma</button>
    </div>
</div>

<script>
    function sendMessage() {
        var inputField = document.getElementById("userInput");
        var query = inputField.value.trim();
        if (query === "") return;

        var chatBox = document.getElementById("chatBox");

        // 1. Onyesha swali la mtumiaji kwenye skrini
        var userHtml = '<div class="message user-message">' + query + '</div>';
        chatBox.innerHTML += userHtml;
        inputField.value = "";
        chatBox.scrollTop = chatBox.scrollHeight;

        // 2. Tuma swali kwenda backend kwa kutumia AJAX (Fetch API)
        fetch('chatbot_logic.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'query=' + encodeURIComponent(query)
        })
        .then(response => response.text())
        .then(data => {
            // 3. Onyesha jibu la Chatbot lililotoka kwenye database
            var botHtml = '<div class="message bot-message">' + data + '</div>';
            chatBox.innerHTML += botHtml;
            chatBox.scrollTop = chatBox.scrollHeight;
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function checkEnter(event) {
        if (event.key === 'Enter') {
            sendMessage();
        }
    }
</script>

</body>
</html>