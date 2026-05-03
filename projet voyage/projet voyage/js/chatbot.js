const chatbotToggler = document.querySelector(".chatbot-toggler");
const closeBtn = document.querySelector(".close-btn");
const chatbox = document.querySelector(".chatbox");
const chatInput = document.querySelector(".chat-input textarea");
const sendChatBtn = document.querySelector(".chat-input span");
const quickBtns = document.querySelectorAll(".quick-suggestions button");

let userMessage = null;
const inputInitHeight = chatInput.scrollHeight;

// Heure formatÃ©e
const getTime = () => {
    const now = new Date();
    return now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
};

const createChatLi = (message, className) => {
    const chatLi = document.createElement("li");
    chatLi.classList.add("chat", className);
    
    if (className === "outgoing") {
        chatLi.innerHTML = `<div class="msg-content"><p></p><div class="chat-time">${getTime()}</div></div>`;
    } else {
        chatLi.innerHTML = `
            <div class="msg-avatar"><i class="fa-solid fa-earth-americas"></i></div>
            <div class="msg-content"><p></p><div class="chat-time">${getTime()}</div></div>`;
    }
    const p = chatLi.querySelector("p");
    if (className === "outgoing") {
        p.textContent = message;
    } else {
        p.innerHTML = message;
    }
    return chatLi;
};

// Animation de frappe (3 dots animÃ©s)
const createTypingIndicator = () => {
    const chatLi = document.createElement("li");
    chatLi.classList.add("chat", "incoming");
    chatLi.innerHTML = `
        <div class="msg-avatar"><i class="fa-solid fa-earth-americas"></i></div>
        <div class="msg-content">
            <p class="typing-indicator">
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
            </p>
        </div>`;
    return chatLi;
};

const generateResponse = (typingElement) => {
    const API_URL = "chatbot.php?message=" + encodeURIComponent(userMessage);

    fetch(API_URL)
    .then(res => res.text())
    .then(data => {
        // Remplacer le typing par la vraie rÃ©ponse
        const responseEl = createChatLi(data, "incoming");
        typingElement.replaceWith(responseEl);
    }).catch(() => {
        const errorEl = createChatLi("Oups ! Une erreur est survenue. Veuillez rÃ©essayer. ðŸ˜•", "incoming");
        typingElement.replaceWith(errorEl);
    }).finally(() => chatbox.scrollTo(0, chatbox.scrollHeight));
};

const handleChat = () => {
    userMessage = chatInput.value.trim();
    if (!userMessage) return;

    chatInput.value = "";
    chatInput.style.height = `${inputInitHeight}px`;

    // Message utilisateur
    chatbox.appendChild(createChatLi(userMessage, "outgoing"));
    chatbox.scrollTo(0, chatbox.scrollHeight);

    // Masquer suggestions aprÃ¨s premier message
    const suggestions = document.querySelector('.quick-suggestions');
    if (suggestions) {
        suggestions.style.display = 'none';
    }

    // Typing indicator avec dÃ©lai rÃ©aliste
    setTimeout(() => {
        const typingEl = createTypingIndicator();
        chatbox.appendChild(typingEl);
        chatbox.scrollTo(0, chatbox.scrollHeight);
        generateResponse(typingEl);
    }, 400);
};

// Quick suggestions
quickBtns.forEach(btn => {
    btn.addEventListener("click", () => {
        chatInput.value = btn.dataset.msg;
        handleChat();
    });
});

// Auto-resize textarea
chatInput.addEventListener("input", () => {
    chatInput.style.height = `${inputInitHeight}px`;
    chatInput.style.height = `${chatInput.scrollHeight}px`;
});

// Enter pour envoyer
chatInput.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && !e.shiftKey && window.innerWidth > 800) {
        e.preventDefault();
        handleChat();
    }
});

sendChatBtn.addEventListener("click", handleChat);
closeBtn.addEventListener("click", () => document.body.classList.remove("show-chatbot"));
chatbotToggler.addEventListener("click", () => {
    document.body.classList.toggle("show-chatbot");
    // Hide greeting when opening chat
    const greeting = document.getElementById('eveGreeting');
    if (greeting) greeting.classList.remove('visible');
});