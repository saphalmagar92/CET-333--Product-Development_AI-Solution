<!-- =============================================
     1. THE CORPORATE FOOTER SECTION 
     ============================================= -->
<footer class="py-5 bg-dark bg-opacity-50 border-top border-white border-opacity-10 mt-5">
    <div class="container">
        <div class="row g-4 text-start">
            <!-- Brand & Location -->
            <div class="col-md-4">
                <h4 class="fw-bold text-primary mb-3">AI-SOLUTION<span class="text-white">.</span></h4>
                <p class="text-secondary small mb-4" style="line-height: 1.8;">
                    Innovating, promoting, and delivering the future of the digital employee experience. 
                    Supporting people at work through high-speed engineering and proactive AI solutions.
                </p>
                <div class="small">
                    <p class="text-white mb-1"><i class="fa-solid fa-location-dot text-primary me-2"></i> Sunderland Innovation Hub, UK</p>
                    <p class="text-secondary"><i class="fa-solid fa-earth-americas text-primary me-2"></i> Worldwide Impact & Support</p>
                </div>
                <!-- Social Links -->
                <div class="d-flex gap-3 fs-5 mt-4">
                    <a href="#" class="text-secondary hover-primary"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" class="text-secondary hover-primary"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="text-secondary hover-primary"><i class="fa-brands fa-github"></i></a>
                </div>
            </div>
            
            <!-- Quick Navigation -->
            <div class="col-md-4 px-md-5">
                <h6 class="text-white text-uppercase small fw-bold mb-4" style="letter-spacing: 1.5px;">Explore</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php#solutions" class="text-secondary text-decoration-none">Software Solutions</a></li>
                    <li class="mb-2"><a href="index.php#past-work" class="text-secondary text-decoration-none">Past Solutions</a></li>
                    <li class="mb-2"><a href="index.php#gallery" class="text-secondary text-decoration-none">Events Gallery</a></li>
                    <li class="mb-2"><a href="index.php#feedback" class="text-secondary text-decoration-none">Customer Feedback</a></li>
                  
                </ul>
            </div>
            
           <div class="col-md-4 text-md-end d-none d-md-block">
    <h6 class="text-white text-uppercase small fw-bold mb-4" style="letter-spacing: 2px;">Our Vision</h6>
    
    <p class="text-secondary small fst-italic mb-4" style="line-height: 1.8; border-right: 3px solid var(--primary); padding-right: 15px; max-width: 300px; margin-left: auto;">
        "Delivering the future of work by leveraging proactive AI and affordable prototyping solutions to speed up global innovation."
    </p>
    
    <!-- Permanent Pro Badge -->
    <div class="sunderland-badge">
        <i class="fa-solid fa-location-dot text-primary me-2" style="font-size: 0.8rem;"></i>
        <span class="text-white fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px; text-transform: uppercase;">
            Proudly Based in Sunderland, UK
        </span>
    </div>
</div>
</footer>

<!-- =============================================
     2. ELITE TECH CHATBOT UI
     ============================================= -->
<div id="chat-toggle" onclick="toggleChat()" style="position: fixed; bottom: 30px; right: 30px; z-index: 10001; cursor: pointer;">
    <div style="background: linear-gradient(135deg, #0ea5e9 0%, #2dd4bf 100%); width: 65px; height: 65px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(14, 165, 233, 0.4);">
        <i class="fa-solid fa-robot text-dark fs-3"></i>
    </div>
</div>

<div id="chat-window">
    <div id="chat-header">
        <div class="d-flex align-items-center">
            <div class="status-indicator"></div>
            <div>
                <h6 class="mb-0 text-white fw-bold" style="font-size: 0.95rem;">AI-Solution Assistant</h6>
                <small class="text-secondary" style="font-size: 0.75rem;">Online | Delivering the Future</small>
            </div>
        </div>
        <button onclick="toggleChat()" class="btn-close btn-close-white" style="font-size: 0.7rem;"></button>
    </div>
    
    <div id="chat-body">
        <div class="bot-msg">Welcome to AI-Solution. I am your virtual assistant. How can I help you proactively address your DEX or prototyping requirements today?</div>
    </div>
    
    <div id="typing-indicator" style="padding: 0 25px 15px; font-size: 0.7rem; color: #0ea5e9; display: none; font-style: italic;">
        Assistant is thinking...
    </div>

    <div id="chat-input-area">
        <input type="text" id="chat-input" class="form-control" placeholder="Ask about Sunderland or DEX..." onkeypress="if(event.key==='Enter') sendMessage()">
        <button onclick="sendMessage()" class="send-btn shadow-sm">
            <i class="fa-solid fa-paper-plane"></i>
        </button>
    </div>
</div>

<!-- =============================================
     3. JAVASCRIPT: LOGIC & TYPEWRITER 
     ============================================= -->
<script>
function toggleChat() {
    var win = document.getElementById('chat-window');
    win.style.display = (win.style.display === "none" || win.style.display === "") ? "flex" : "none";
}

function sendMessage() {
    var input = document.getElementById('chat-input');
    var body = document.getElementById('chat-body');
    var typing = document.getElementById('typing-indicator');
    
    if(input.value.trim() === "") return;

    // 1. Display User Message
    var userMsg = document.createElement('div');
    userMsg.className = "user-msg shadow-sm";
    userMsg.innerText = input.value;
    body.appendChild(userMsg);

    var text = input.value.toLowerCase();
    input.value = "";
    body.scrollTop = body.scrollHeight;

    // 2. Show Typing Indicator
    typing.style.display = "block";

    // --- STEP 3: LOGIC BRANCHING ---
    let localReply = "";

    // Check your specific local keywords first
    if (text.includes("hello") || text.includes("hi") || text.includes("hey")) {
        localReply = "Hello! I am the AI-Solution Virtual Assistant. I'm here to help you innovate and speed up your design process.";
    } 
    else if (text.includes("dex") || text.includes("experience")) {
        localReply = "Digital Employee Experience (DEX) is our specialty. We leverage AI to proactively solve software issues before they impact your staff.";
    } 
    else if (text.includes("sunderland")) {
        localReply = "Our Innovation Hub is located in the heart of Sunderland, UK. From here, we deliver the future of work globally.";
    } 
    else if (text.includes("prototype") || text.includes("design")) {
        localReply = "Our AI-powered prototyping is a unique selling point. It is highly affordable and designed to speed up your engineering cycles.";
    }
    else if (text.includes("how are you")) {
        localReply = "I'm functioning at 100% capacity and ready to assist you! How are things at your company today?";
    }

    // --- STEP 4: DECIDE SOURCE (LOCAL OR API) ---
    if (localReply !== "") {
        // USE LOCAL REPLY (Faster)
        setTimeout(() => {
            renderBotMessage(localReply);
        }, 600);
    } else {
        // USE GOOGLE AI (For "anything else")
        fetch('chat_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: text })
        })
        .then(response => response.json())
        .then(data => {
            renderBotMessage(data.reply);
        })
        .catch(error => {
            renderBotMessage("I'm having a bit of trouble connecting to the cloud. Try asking about Sunderland or DEX!");
        });
    }

    // --- HELPER FUNCTION: TYPEWRITER EFFECT ---
    function renderBotMessage(replyText) {
        typing.style.display = "none";
        var botMsg = document.createElement('div');
        botMsg.className = "bot-msg shadow-sm";
        body.appendChild(botMsg);

        let i = 0;
        function type() {
            if (i < replyText.length) {
                botMsg.innerText += replyText.charAt(i);
                i++;
                setTimeout(type, 20); // Real-time typing speed
                body.scrollTop = body.scrollHeight;
            }
        }
        type();
    }
}
</script>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>