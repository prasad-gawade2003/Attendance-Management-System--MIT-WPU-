document.addEventListener('DOMContentLoaded', () => {
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotWindow = document.getElementById('chatbot-window');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotSend = document.getElementById('chatbot-send');

    // Function to toggle chatbot visibility
    window.toggleChatbot = function() {
        chatbotWindow.classList.toggle('open');
        if (chatbotWindow.classList.contains('open')) {
            chatbotInput.focus();
            scrollToBottom();
        }
    };

    chatbotToggle.addEventListener('click', toggleChatbot);

    // Function to add a message to the chat window
    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', `${sender}-message`);
        messageDiv.textContent = text;
        chatbotMessages.appendChild(messageDiv);
        scrollToBottom();
    }

    // Function to scroll messages to the bottom
    function scrollToBottom() {
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Simple auto-reply logic for Charlly
    function getBotReply(userMessage) {
        const lowerCaseMessage = userMessage.toLowerCase();

        if (lowerCaseMessage.includes('hello') || lowerCaseMessage.includes('hi')) {
            return "Hi there! I'm Charlly, your MIT-WPU assistant. How can I help you today?";
        } else if (lowerCaseMessage.includes('policies')) {
            return "You can find our academic and discipline policies on the 'Policies' page. Is there a specific policy you'd like to know about?";
        } else if (lowerCaseMessage.includes('calendar')) {
            return "The academic calendar is available on the 'Calendar' page. You can view or download the PDF there.";
        } else if (lowerCaseMessage.includes('contact')) {
            return "You can find our contact details (email, phone, address) on the 'Contact Us' page.";
        } else if (lowerCaseMessage.includes('attendance')) {
            return "For attendance inquiries, please check the 'Dashboard' or contact the administrative office.";
        } else if (lowerCaseMessage.includes('ticket') || lowerCaseMessage.includes('issue') || lowerCaseMessage.includes('problem')) {
            return "I can help you with that. Please describe your issue briefly, and I'll suggest the best way to get help.";
        } else if (lowerCaseMessage.includes('thank you') || lowerCaseMessage.includes('thanks')) {
            return "You're most welcome! Feel free to ask if you need anything else.";
        } else {
            return "I'm sorry, I don't understand that. I can answer questions about policies, the academic calendar, contact information, or general attendance. How can I help?";
        }
    }

    // Handle sending messages
    function sendMessage() {
        const userMessage = chatbotInput.value.trim();
        if (userMessage) {
            addMessage(userMessage, 'user');
            chatbotInput.value = '';
            setTimeout(() => {
                const botReply = getBotReply(userMessage);
                addMessage(botReply, 'bot');
            }, 500); // Simulate typing delay
        }
    }

    chatbotSend.addEventListener('click', sendMessage);
    chatbotInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
});