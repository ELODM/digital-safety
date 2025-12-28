{{-- Composant Chatbot IA Flottant --}}
<style>
    /* Variables CSS */
    :root {
        --chatbot-primary: #2563eb;
        --chatbot-primary-dark: #1d4ed8;
        --chatbot-secondary: #10b981;
        --chatbot-bg: #f8fafc;
        --chatbot-message-user: #2563eb;
        --chatbot-message-bot: #ffffff;
        --chatbot-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    /* Bouton flottant */
    .chatbot-toggle {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--chatbot-primary) 0%, var(--chatbot-primary-dark) 100%);
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--chatbot-shadow);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 9999;
        overflow: hidden;
    }

    .chatbot-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 30px 60px -12px rgba(37, 99, 235, 0.4);
    }

    .chatbot-toggle::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, transparent 100%);
    }

    .chatbot-toggle svg {
        width: 28px;
        height: 28px;
        fill: white;
        transition: transform 0.3s ease;
    }

    .chatbot-toggle.active svg {
        transform: rotate(90deg);
    }

    /* Notification badge */
    .chatbot-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        width: 20px;
        height: 20px;
        background: #ef4444;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: white;
        animation: pulse-badge 2s infinite;
    }

    @keyframes pulse-badge {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Fenêtre du chatbot */
    .chatbot-window {
        position: fixed;
        bottom: 100px;
        right: 24px;
        width: 400px;
        height: 550px;
        background: white;
        border-radius: 20px;
        box-shadow: var(--chatbot-shadow);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        z-index: 9998;
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px) scale(0.95);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .chatbot-window.active {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    /* Header */
    .chatbot-header {
        background: linear-gradient(135deg, var(--chatbot-primary) 0%, var(--chatbot-primary-dark) 100%);
        padding: 20px;
        color: white;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chatbot-avatar {
        width: 48px;
        height: 48px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .chatbot-info h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }

    .chatbot-info p {
        margin: 4px 0 0;
        font-size: 13px;
        opacity: 0.9;
    }

    .chatbot-status {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .chatbot-status::before {
        content: '';
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        animation: pulse-status 2s infinite;
    }

    @keyframes pulse-status {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    /* Messages container */
    .chatbot-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        background: var(--chatbot-bg);
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .chatbot-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chatbot-messages::-webkit-scrollbar-track {
        background: transparent;
    }

    .chatbot-messages::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    /* Message bubble */
    .chat-message {
        display: flex;
        gap: 10px;
        max-width: 85%;
        animation: fadeInUp 0.3s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chat-message.user {
        align-self: flex-end;
        flex-direction: row-reverse;
    }

    .chat-message.bot {
        align-self: flex-start;
    }

    .message-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .chat-message.user .message-avatar {
        background: var(--chatbot-primary);
        color: white;
    }

    .chat-message.bot .message-avatar {
        background: #e2e8f0;
    }

    .message-content {
        padding: 12px 16px;
        border-radius: 18px;
        font-size: 14px;
        line-height: 1.5;
    }

    .chat-message.user .message-content {
        background: var(--chatbot-primary);
        color: white;
        border-bottom-right-radius: 4px;
    }

    .chat-message.bot .message-content {
        background: white;
        color: #1e293b;
        border-bottom-left-radius: 4px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .message-content strong {
        font-weight: 600;
    }

    .message-time {
        font-size: 11px;
        opacity: 0.6;
        margin-top: 4px;
        text-align: right;
    }

    /* Typing indicator */
    .typing-indicator {
        display: flex;
        gap: 4px;
        padding: 12px 16px;
        background: white;
        border-radius: 18px;
        border-bottom-left-radius: 4px;
        width: fit-content;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .typing-indicator span {
        width: 8px;
        height: 8px;
        background: #94a3b8;
        border-radius: 50%;
        animation: typing 1.4s infinite ease-in-out;
    }

    .typing-indicator span:nth-child(2) {
        animation-delay: 0.2s;
    }

    .typing-indicator span:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes typing {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-6px); }
    }

    /* Suggestions */
    .chatbot-suggestions {
        padding: 12px 20px;
        background: white;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .suggestion-chip {
        padding: 6px 14px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        font-size: 12px;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .suggestion-chip:hover {
        background: var(--chatbot-primary);
        color: white;
        border-color: var(--chatbot-primary);
    }

    /* Input area */
    .chatbot-input {
        padding: 16px 20px;
        background: white;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .chatbot-input input {
        flex: 1;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 25px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s ease;
    }

    .chatbot-input input:focus {
        border-color: var(--chatbot-primary);
    }

    .chatbot-input input::placeholder {
        color: #94a3b8;
    }

    .chatbot-send {
        width: 44px;
        height: 44px;
        background: var(--chatbot-primary);
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .chatbot-send:hover {
        background: var(--chatbot-primary-dark);
        transform: scale(1.05);
    }

    .chatbot-send:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
        transform: none;
    }

    .chatbot-send svg {
        width: 20px;
        height: 20px;
        fill: white;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .chatbot-window {
            width: calc(100% - 32px);
            right: 16px;
            bottom: 90px;
            height: 70vh;
        }

        .chatbot-toggle {
            right: 16px;
            bottom: 16px;
        }
    }

    /* Message content formatting */
    .message-content p {
        margin: 0 0 8px;
    }

    .message-content p:last-child {
        margin-bottom: 0;
    }

    .message-content ul, .message-content ol {
        margin: 8px 0;
        padding-left: 20px;
    }

    .message-content li {
        margin: 4px 0;
    }
</style>

{{-- Bouton flottant --}}
<button class="chatbot-toggle" id="chatbot-toggle" title="Assistant IA SafetyBot">
    <svg viewBox="0 0 24 24" id="chat-icon">
        <path d="M12 3c5.5 0 10 3.58 10 8s-4.5 8-10 8c-1.24 0-2.43-.18-3.53-.5C5.55 21 2 21 2 21c2.33-2.33 2.7-3.9 2.75-4.5C3.05 15.07 2 13.13 2 11c0-4.42 4.5-8 10-8z"/>
    </svg>
    <svg viewBox="0 0 24 24" id="close-icon" style="display: none;">
        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
    </svg>
    <span class="chatbot-badge" id="chatbot-badge" style="display: none;">1</span>
</button>

{{-- Fenêtre du chatbot --}}
<div class="chatbot-window" id="chatbot-window">
    {{-- Header --}}
    <div class="chatbot-header">
        <div class="chatbot-avatar">🤖</div>
        <div class="chatbot-info">
            <h3>SafetyBot</h3>
            <p class="chatbot-status">Assistant IA Sécurité</p>
        </div>
    </div>

    {{-- Messages --}}
    <div class="chatbot-messages" id="chatbot-messages">
        <div class="chat-message bot">
            <div class="message-avatar">🤖</div>
            <div>
                <div class="message-content">
                    <strong>Bonjour ! 👋</strong><br><br>
                    Je suis <strong>SafetyBot</strong>, votre assistant IA pour la gestion de la sécurité.<br><br>
                    Comment puis-je vous aider aujourd'hui ?
                </div>
                <div class="message-time">{{ now()->format('H:i') }}</div>
            </div>
        </div>
    </div>

    {{-- Suggestions --}}
    <div class="chatbot-suggestions" id="chatbot-suggestions">
        <button class="suggestion-chip" data-message="Statistiques actuelles">📊 Statistiques</button>
        <button class="suggestion-chip" data-message="Comment évaluer un risque ?">⚠️ Risques</button>
        <button class="suggestion-chip" data-message="Aide">❓ Aide</button>
    </div>

    {{-- Input --}}
    <div class="chatbot-input">
        <input type="text" id="chatbot-input-field" placeholder="Posez votre question..." autocomplete="off">
        <button class="chatbot-send" id="chatbot-send" title="Envoyer">
            <svg viewBox="0 0 24 24">
                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
            </svg>
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('chatbot-toggle');
    const window_ = document.getElementById('chatbot-window');
    const messages = document.getElementById('chatbot-messages');
    const input = document.getElementById('chatbot-input-field');
    const sendBtn = document.getElementById('chatbot-send');
    const suggestions = document.getElementById('chatbot-suggestions');
    const chatIcon = document.getElementById('chat-icon');
    const closeIcon = document.getElementById('close-icon');
    const badge = document.getElementById('chatbot-badge');

    let isOpen = false;
    let isLoading = false;

    // Toggle chatbot
    toggle.addEventListener('click', function() {
        isOpen = !isOpen;
        window_.classList.toggle('active', isOpen);
        toggle.classList.toggle('active', isOpen);
        
        chatIcon.style.display = isOpen ? 'none' : 'block';
        closeIcon.style.display = isOpen ? 'block' : 'none';
        badge.style.display = 'none';
        
        if (isOpen) {
            input.focus();
        }
    });

    // Send message
    function sendMessage(text) {
        if (!text.trim() || isLoading) return;

        // Hide suggestions after first message
        suggestions.style.display = 'none';

        // Add user message
        addMessage(text, 'user');
        input.value = '';

        // Show typing indicator
        isLoading = true;
        sendBtn.disabled = true;
        const typingEl = showTypingIndicator();

        // Send to server
        fetch('{{ route("chatbot.chat") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: text })
        })
        .then(response => response.json())
        .then(data => {
            typingEl.remove();
            if (data.success) {
                addMessage(data.response, 'bot', data.timestamp);
            } else {
                addMessage("Désolé, une erreur s'est produite. Veuillez réessayer.", 'bot');
            }
        })
        .catch(error => {
            typingEl.remove();
            addMessage("Erreur de connexion. Veuillez vérifier votre connexion internet.", 'bot');
            console.error('Chatbot error:', error);
        })
        .finally(() => {
            isLoading = false;
            sendBtn.disabled = false;
            input.focus();
        });
    }

    // Add message to chat
    function addMessage(text, type, time = null) {
        const now = time || new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
        const avatar = type === 'user' ? '👤' : '🤖';
        
        // Format text (convert markdown-like syntax)
        let formattedText = text
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>')
            .replace(/• /g, '&bull; ');

        const messageEl = document.createElement('div');
        messageEl.className = `chat-message ${type}`;
        messageEl.innerHTML = `
            <div class="message-avatar">${avatar}</div>
            <div>
                <div class="message-content">${formattedText}</div>
                <div class="message-time">${now}</div>
            </div>
        `;
        
        messages.appendChild(messageEl);
        messages.scrollTop = messages.scrollHeight;
    }

    // Show typing indicator
    function showTypingIndicator() {
        const typingEl = document.createElement('div');
        typingEl.className = 'chat-message bot';
        typingEl.id = 'typing-indicator';
        typingEl.innerHTML = `
            <div class="message-avatar">🤖</div>
            <div class="typing-indicator">
                <span></span>
                <span></span>
                <span></span>
            </div>
        `;
        messages.appendChild(typingEl);
        messages.scrollTop = messages.scrollHeight;
        return typingEl;
    }

    // Event listeners
    sendBtn.addEventListener('click', () => sendMessage(input.value));
    
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage(input.value);
        }
    });

    // Suggestion chips
    document.querySelectorAll('.suggestion-chip').forEach(chip => {
        chip.addEventListener('click', function() {
            sendMessage(this.dataset.message);
        });
    });

    // Show notification after 3 seconds if chat is closed
    setTimeout(() => {
        if (!isOpen) {
            badge.style.display = 'flex';
        }
    }, 3000);
});
</script>

