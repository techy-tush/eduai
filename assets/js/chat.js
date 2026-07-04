const chatBox = document.getElementById("chatBox");
const input = document.getElementById("userMessage");
const send = document.getElementById("sendBtn");

function appendMessage(type, text) {

    const div = document.createElement("div");

    div.className = "message " + type;

   div.innerHTML=marked.parse(text);

document.querySelectorAll('pre code').forEach((el)=>{

hljs.highlightElement(el);

});

    chatBox.appendChild(div);

    chatBox.scrollTop = chatBox.scrollHeight;

    return div;

}

async function sendMessage() {

    let message = input.value.trim();

    if (!message) return;

    appendMessage("user", message);

    input.value = "";

    let loading = appendMessage("bot", "Thinking...");

    const form = new FormData();

    form.append("message", message);

    const res = await fetch("api/chat.php", {

        method: "POST",

        body: form

    });

    const data = await res.json();

    loading.remove();

    appendMessage("bot", data.reply);

}

send.onclick = sendMessage;

input.addEventListener("keypress", function(e){

    if(e.key==="Enter"){

        sendMessage();

    }

});