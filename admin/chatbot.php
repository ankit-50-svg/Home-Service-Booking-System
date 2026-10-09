<?php
// Authentication is already handled by dashboard.php
?>

<style>

* {
    box-sizing: border-box;
}

/* =========================
   CHATBOT POPUP
========================= */

.chatbot-wrapper {
    display: none;

    position: fixed !important;

    right: 25px !important;
    bottom: 95px !important;

    left: auto !important;
    top: auto !important;

    transform: none !important;

    width: 800px;
    height: 800px;

    z-index: 999999 !important;
}

/* =========================
   CHATBOT CARD
========================= */

.chatbot-card {
    width: 800px;
    height: 800px;

    max-width: 90vw;
    max-height: 85vh;

    background: #ffffff;

    border-radius: 18px;

    overflow: hidden;

    box-shadow: 0 20px 60px rgba(0,0,0,0.30);

    display: flex;
    flex-direction: column;
}
/* =========================
   HEADER
========================= */

.chat-header {

    height: 80px;

    padding: 15px 20px;

    background: #0f172a;

    color: white;

    display: flex;

    align-items: center;

    justify-content: space-between;
}

.bot-info {

    display: flex;

    align-items: center;

    gap: 12px;
}

.bot-icon {

    width: 48px;
    height: 48px;

    border-radius: 12px;

    background: #2563eb;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 24px;
}

.bot-info h2 {

    font-size: 18px;

    margin: 0;
}

.bot-info p {

    margin: 4px 0 0;

    font-size: 12px;

    color: #cbd5e1;
}

.online {

    color: #22c55e;
}

/* CLOSE BUTTON */

.close-btn {

    width: 38px;
    height: 38px;

    border: none;

    border-radius: 8px;

    background: #1e293b;

    color: white;

    font-size: 18px;

    cursor: pointer;
}

.close-btn:hover {

    background: #dc2626;
}

/* =========================
   CHAT BODY
========================= */

.chat-body {

    flex: 1;

    padding: 25px;

    overflow-y: auto;

    background: #f8fafc;
}

/* MESSAGE */

.message {

    display: flex;

    margin-bottom: 18px;
}

.message.bot {

    justify-content: flex-start;
}

.message.admin {

    justify-content: flex-end;
}

.message-content {

    max-width: 70%;

    padding: 13px 16px;

    border-radius: 14px;

    font-size: 14px;

    line-height: 1.5;

    white-space: pre-wrap;
}

/* BOT */

.bot .message-content {

    background: #ffffff;

    border: 1px solid #e2e8f0;

    color: #334155;

    border-top-left-radius: 4px;
}

/* ADMIN */

.admin .message-content {

    background: #2563eb;

    color: white;

    border-top-right-radius: 4px;
}

/* =========================
   TYPING
========================= */

.typing {

    display: none;

    color: #64748b;

    font-size: 12px;

    margin-bottom: 10px;
}

/* =========================
   QUICK COMMANDS
========================= */

.quick-section {

    padding: 12px 20px;

    background: white;

    border-top: 1px solid #e2e8f0;
}

.quick-title {

    font-size: 12px;

    color: #64748b;

    margin-bottom: 9px;
}

.quick-buttons {

    display: flex;

    flex-wrap: wrap;

    gap: 8px;
}

.quick-btn {

    border: 1px solid #dbeafe;

    background: #eff6ff;

    color: #2563eb;

    padding: 8px 13px;

    border-radius: 20px;

    cursor: pointer;

    font-size: 12px;
}

.quick-btn:hover {

    background: #2563eb;

    color: white;
}

/* =========================
   INPUT
========================= */

.chat-input-area {

    display: flex;

    gap: 10px;

    padding: 15px 20px;

    background: white;

    border-top: 1px solid #e2e8f0;
}

#question {

    flex: 1;

    height: 48px;

    border: 1px solid #cbd5e1;

    border-radius: 10px;

    padding: 0 15px;

    outline: none;

    font-size: 14px;
}

#question:focus {

    border-color: #2563eb;

    box-shadow:
        0 0 0 3px rgba(37, 99, 235, 0.10);
}

#sendBtn {

    width: 48px;

    height: 48px;

    border: none;

    border-radius: 10px;

    background: #2563eb;

    color: white;

    font-size: 18px;

    cursor: pointer;
}

#sendBtn:hover {

    background: #1d4ed8;
}

#sendBtn:disabled {

    opacity: 0.6;

    cursor: not-allowed;
}

/* =========================
   CLEAR BUTTON
========================= */

.clear-btn {

    border: none;

    background: #1e293b;

    color: white;

    padding: 9px 13px;

    border-radius: 8px;

    cursor: pointer;

    margin-right: 8px;
}

.clear-btn:hover {

    background: #334155;
}

/* =========================
   MOBILE
========================= */

@media (max-width: 850px) {

    .chatbot-wrapper {

        right: 10px;

        bottom: 10px;

        width: calc(100vw - 20px);

        height: calc(100vh - 20px);
    }

    .chatbot-card {

        width: 100%;

        height: 100%;

        max-width: none;

        max-height: none;
    }

    .message-content {

        max-width: 85%;
    }

    .clear-btn {

        display: none;
    }
}


@media (max-width: 600px) {
    .chatbot-wrapper {
        inset: auto 8px 8px 8px !important;
        width: auto !important;
        height: calc(100vh - 16px) !important;
        max-height: 720px;
        height: min(720px, calc(100dvh - 16px)) !important;
    }

    .chatbot-card {
        width: 100%;
        height: 100%;
        min-height: 0;
        border-radius: 14px;
    }

    .chat-header {
        min-height: 64px;
        height: auto;
        padding: 10px 12px;
        flex-shrink: 0;
    }

    .bot-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
    }

    .chat-body {
        min-height: 0;
        padding: 14px 12px;
    }

    .quick-section {
        padding: 10px 12px;
    }

    .quick-buttons {
        gap: 6px;
        max-height: 90px;
        overflow-y: auto;
    }

    .quick-btn {
        padding: 8px 10px;
        white-space: nowrap;
    }

    .chat-input-area {
        gap: 8px;
        padding: 10px 12px calc(10px + env(safe-area-inset-bottom));
        flex-shrink: 0;
    }

    #question {
        min-width: 0;
        width: 100%;
        height: 44px;
        font-size: 16px;
    }

    #sendBtn {
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
    }
}
</style>


<!-- =========================
     CHATBOT
========================= -->

<div class="chatbot-wrapper" id="chatbotWrapper">

    <div class="chatbot-card">

        <!-- HEADER -->

        <div class="chat-header">

            <div class="bot-info">

                <div class="bot-icon">
                    🤖
                </div>

                <div>

                    <h2>
                        AI Assistant
                    </h2>

                    <p>
                        <span class="online">●</span>
                        Online • Admin Assistant
                    </p>

                </div>

            </div>


            <div>

                <button
                    class="clear-btn"
                    onclick="clearChat()">

                    Clear

                </button>

                <button
                    class="close-btn"
                    onclick="closeChatbot()">

                    ✕

                </button>

            </div>

        </div>


        <!-- CHAT BODY -->

        <div
            class="chat-body"
            id="chatBody">


            <!-- WELCOME -->

            <div class="message bot">

                <div class="message-content">

                    🤖 Hello Admin!

                    I am your Home Service AI Assistant.

                    I can help you with:

                    • Users
                    • Providers
                    • Bookings
                    • Payments
                    • Services
                    • Reviews
                    • Reports

                    Type "help" to see all available commands.

                </div>

            </div>


            <!-- TYPING -->

            <div
                class="typing"
                id="typing">

                🤖 AI is typing...

            </div>

        </div>


        <!-- QUICK COMMANDS -->

        <div class="quick-section">

            <div class="quick-title">

                Quick Commands

            </div>


            <div class="quick-buttons">


                <button
                    class="quick-btn"
                    onclick="quickCommand('Total users')">

                    👥 Users

                </button>


                <button
                    class="quick-btn"
                    onclick="quickCommand('Total providers')">

                    👨‍🔧 Providers

                </button>


                <button
                    class="quick-btn"
                    onclick="quickCommand('Total bookings')">

                    📋 Bookings

                </button>


                <button
                    class="quick-btn"
                    onclick="quickCommand('Total payments')">

                    💳 Payments

                </button>


                <button
                    class="quick-btn"
                    onclick="quickCommand('Total revenue')">

                    📊 Revenue

                </button>


                <button
                    class="quick-btn"
                    onclick="quickCommand('Help')">

                    ❓ Help

                </button>


            </div>

        </div>


        <!-- INPUT -->

        <div class="chat-input-area">


            <input
                type="text"
                id="question"
                placeholder="Ask something..."
                autocomplete="off"
            >


            <button
                id="sendBtn"
                onclick="sendMessage()">

                ➤

            </button>


        </div>

    </div>

</div>


<script>

/* =========================
   ELEMENTS
========================= */

const chatbotWrapper =
    document.getElementById("chatbotWrapper");

const questionInput =
    document.getElementById("question");

const chatBody =
    document.getElementById("chatBody");

const sendBtn =
    document.getElementById("sendBtn");

const typing =
    document.getElementById("typing");


/* =========================
   OPEN CHATBOT
========================= */

function openChatbot() {

    chatbotWrapper.style.display = "block";

    questionInput.focus();
}


/* =========================
   CLOSE CHATBOT
========================= */

function closeChatbot() {

    chatbotWrapper.style.display = "none";
}


/* =========================
   ENTER KEY
========================= */

questionInput.addEventListener(
    "keydown",
    function(event) {

        if (event.key === "Enter") {

            sendMessage();

        }

    }
);


/* =========================
   ADD MESSAGE
========================= */

function addMessage(message, type) {

    const wrapper =
        document.createElement("div");

    wrapper.className =
        "message " + type;


    const content =
        document.createElement("div");

    content.className =
        "message-content";


    content.textContent =
        message;


    wrapper.appendChild(content);


    chatBody.insertBefore(
        wrapper,
        typing
    );


    chatBody.scrollTop =
        chatBody.scrollHeight;
}


/* =========================
   SEND MESSAGE
========================= */

async function sendMessage() {

    const question =
        questionInput.value.trim();


    if (!question) {

        return;

    }


    addMessage(
        question,
        "admin"
    );


    questionInput.value = "";


    sendBtn.disabled = true;


    typing.style.display =
        "block";


    chatBody.scrollTop =
        chatBody.scrollHeight;


    try {

        const response =
            await fetch(
                "chatbot-api.php",
                {
                    method: "POST",

                    headers: {
                        "Content-Type":
                            "application/json"
                    },

                    body: JSON.stringify({
                        question: question
                    })
                }
            );


        const data =
            await response.json();


        typing.style.display =
            "none";


        if (data.success) {

            addMessage(
                data.response,
                "bot"
            );

        } else {

            addMessage(
                "❌ " +
                (
                    data.message ||
                    "Something went wrong."
                ),
                "bot"
            );

        }

    }

    catch (error) {

        typing.style.display =
            "none";


        addMessage(
            "❌ Unable to connect to chatbot API.",
            "bot"
        );

    }


    sendBtn.disabled =
        false;


    questionInput.focus();

}


/* =========================
   QUICK COMMAND
========================= */

function quickCommand(command) {

    questionInput.value =
        command;

    sendMessage();

}


/* =========================
   CLEAR CHAT
========================= */

function clearChat() {

    chatBody.innerHTML = "";


    const welcome =
        document.createElement("div");


    welcome.className =
        "message bot";


    welcome.innerHTML = `
        <div class="message-content">
            🤖 Chat cleared.<br><br>
            Hello Admin! How can I help you?
        </div>
    `;


    chatBody.appendChild(
        welcome
    );


    chatBody.appendChild(
        typing
    );

}

</script>