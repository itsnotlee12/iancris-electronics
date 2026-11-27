<!-- AI Chatbot Widget -->
<div id="chatbot-container" class="fixed bottom-6 right-6 z-50">
    <!-- Chatbot Button -->
    <button id="chatbot-toggle" class="bg-blue-600 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-blue-700 transition-all duration-300 hover:scale-110">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
        </svg>
    </button>
    
    <!-- Chatbot Window -->
    <div id="chatbot-window" class="hidden absolute bottom-20 right-0 w-96 h-[500px] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden border border-gray-200">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold">IanCris Assistant</h3>
                    <p class="text-xs text-blue-100">Online now</p>
                </div>
            </div>
            <button id="chatbot-close" class="hover:bg-blue-800 p-2 rounded-full transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <!-- Messages -->
        <div id="chatbot-messages" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <div class="bg-white rounded-2xl rounded-tl-none p-3 shadow-sm max-w-[75%]">
                    <p class="text-sm text-gray-800">Hi! 👋 I'm your IanCris Electronics assistant. How can I help you today?</p>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="px-4 py-2 bg-white border-t border-gray-200">
            <div class="flex gap-2 overflow-x-auto pb-2">
               
                <button onclick="sendQuickMessage('Store hours')" class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-full text-xs whitespace-nowrap hover:bg-blue-200 transition">
                    🕐 Store Hours
                </button>
                <button onclick="sendQuickMessage('Show products')" class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-full text-xs whitespace-nowrap hover:bg-blue-200 transition">
                    🛍️ Products
                </button>
                <button onclick="sendQuickMessage('Contact info')" class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-full text-xs whitespace-nowrap hover:bg-blue-200 transition">
                    📞 Contact
                </button>
                <button onclick="sendQuickMessage('Gallery')" class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-full text-xs whitespace-nowrap hover:bg-blue-200 transition">
                    📸 Gallery
                </button>
                <button onclick="sendQuickMessage('How to order')" class="px-3 py-1.5 bg-purple-100 text-purple-700 rounded-full text-xs whitespace-nowrap hover:bg-purple-200 transition">
                    📋 How to Order
                </button>
            </div>
        </div>
        
        <!-- Input -->
        <div class="p-4 bg-white border-t border-gray-200">
            <form id="chatbot-form" class="flex gap-2">
                <input type="text" id="chatbot-input" placeholder="Type your message..." class="flex-1 px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                <button type="submit" class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center hover:bg-blue-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
// Chatbot functionality
const chatbotToggle = document.getElementById('chatbot-toggle');
const chatbotWindow = document.getElementById('chatbot-window');
const chatbotClose = document.getElementById('chatbot-close');
const chatbotForm = document.getElementById('chatbot-form');
const chatbotInput = document.getElementById('chatbot-input');
const chatbotMessages = document.getElementById('chatbot-messages');

chatbotToggle.addEventListener('click', () => {
    chatbotWindow.classList.toggle('hidden');
});

chatbotClose.addEventListener('click', () => {
    chatbotWindow.classList.add('hidden');
});

chatbotForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const message = chatbotInput.value.trim();
    if (message) {
        sendMessage(message);
        chatbotInput.value = '';
    }
});

function sendMessage(message) {
    // Add user message
    addMessage(message, 'user');
    
    // Simulate bot response
    setTimeout(() => {
        const response = getBotResponse(message.toLowerCase());
        addMessage(response, 'bot');
    }, 800);
}

function sendQuickMessage(message) {
    sendMessage(message);
}

function addMessage(text, sender) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'flex items-start gap-3 animate-slide-up';
    
    if (sender === 'user') {
        messageDiv.className += ' flex-row-reverse';
        messageDiv.innerHTML = `
            <div class="w-8 h-8 bg-gray-700 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div class="bg-blue-600 text-white rounded-2xl rounded-tr-none p-3 shadow-sm max-w-[75%]">
                <p class="text-sm">${text}</p>
            </div>
        `;
    } else {
        messageDiv.innerHTML = `
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
            </div>
            <div class="bg-white rounded-2xl rounded-tl-none p-3 shadow-sm max-w-[75%]">
                <p class="text-sm text-gray-800">${text}</p>
            </div>
        `;
    }
    
    chatbotMessages.appendChild(messageDiv);
    chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
}

function getBotResponse(message) {
    // Determine base path for links
    const currentPath = window.location.pathname;
    const isInPages = currentPath.includes('/pages/');
    const basePath = isInPages ? '' : 'pages/';
    
    // Check for store hours inquiry first (priority check)
    if (checkStoreHoursQuery(message)) {
        return getStoreHours();
    }
    
    // Check for price inquiry (priority check)
    if (checkPriceQuery(message)) {
        return getPriceResponse();
    }
    
    // Check for order/checkout process inquiry (priority check)
    if (checkOrderProcessQuery(message)) {
        return getOrderProcessGuide(basePath);
    }
    
    const responses = {
        'products': `You can browse our products <a href="${basePath}products.php" class="text-blue-600 underline">here</a>. We offer CCTV cameras, security systems, and IT equipment.`,
        'show products': `You can browse our products <a href="${basePath}products.php" class="text-blue-600 underline">here</a>. We offer CCTV cameras, security systems, and IT equipment.`,
        'about': `Learn more about IanCris Electronics <a href="${basePath}about.php" class="text-blue-600 underline">here</a>. We specialize in CCTV and IT solutions.`,
        'about us': `Learn more about IanCris Electronics <a href="${basePath}about.php" class="text-blue-600 underline">here</a>. We specialize in CCTV and IT solutions.`,
        'who are you': `We are IanCris Electronics, your trusted partner for CCTV and IT solutions. <a href="${basePath}about.php" class="text-blue-600 underline">Learn more about us</a>!`,
        'company': `Learn more about our company <a href="${basePath}about.php" class="text-blue-600 underline">here</a>. We provide professional CCTV and IT services.`,
        'contact': 'You can reach us at: <br>📧 Email: vensvargas1984@gmail.com<br>📞 Mobile: 0967-256-1040<br>☎️ Tel: 263-1843<br>📍 Cebu City, Philippines',
        'contact info': 'You can reach us at: <br>📧 Email: vensvargas1984@gmail.com<br>📞 Mobile: 0967-256-1040<br>☎️ Tel: 263-1843<br>📍 Cebu City, Philippines',
        'email': 'You can email us at: vensvargas1984@gmail.com',
        'phone': 'You can call us at:<br>📞 Mobile: 0967-256-1040<br>☎️ Tel: 263-1843',
        'address': 'We are located in Cebu City, Philippines',
        'location': 'We are located in Cebu City, Philippines',
        'facebook': 'Visit our Facebook page: <a href="https://www.facebook.com/kris.ian.3781" target="_blank" class="text-blue-600 underline">facebook.com/kris.ian.3781</a>',
        'fb': 'Visit our Facebook page: <a href="https://www.facebook.com/kris.ian.3781" target="_blank" class="text-blue-600 underline">facebook.com/kris.ian.3781</a>',
        'social media': 'Follow us on Facebook: <a href="https://www.facebook.com/kris.ian.3781" target="_blank" class="text-blue-600 underline">facebook.com/kris.ian.3781</a><br>📧 Email: vensvargas1984@gmail.com',
        'gallery': `Check out our project gallery <a href="${basePath}gallery.php" class="text-blue-600 underline">here</a> to see our completed installations!`,
        'projects': `View our completed projects in the <a href="${basePath}gallery.php" class="text-blue-600 underline">gallery</a>. We have installations across Cebu!`,
        'installations': `See our installation projects <a href="${basePath}gallery.php" class="text-blue-600 underline">here</a>. We handle residential and commercial CCTV setups!`,
        'price': 'Please contact us directly for pricing information. We offer competitive rates based on your specific needs.<br>📞 Call: 0967-256-1040',
        'help': 'I can help you with: <br>• Browse products<br>• About us<br>• Contact information<br>• Store hours<br>• How to order<br>• Facebook page<br>• View gallery<br>• Learn about our services',
        'hello': 'Hello! 👋 How can I assist you today?',
        'hi': 'Hi there! 👋 How can I help you?',
        'thanks': 'You\'re welcome! 😊 Is there anything else I can help you with?',
        'thank you': 'You\'re welcome! 😊 Feel free to ask if you need anything else!'
    };
    
    for (let key in responses) {
        if (message.includes(key)) {
            return responses[key];
        }
    }
    
    return 'I\'m here to help! You can ask me about our products, about us, contact information, store hours, Facebook page, gallery, or any other questions. 😊';
}

function checkStoreHoursQuery(message) {
    const storeHoursKeywords = [
        'hours', 'hour', 'time open', 'time do you open', 'opening', 'closing', 'what time',
        'open today', 'close today', 'until when', 'when open', 'when close', 
        'when do you open', 'when do you close', 'operating hours', 'business hours',
        'store hours', 'shop hours', 'open hours', 'are you open', 'still open',
        'schedule', 'operating time'
    ];
    return storeHoursKeywords.some(keyword => message.includes(keyword));
}

function getStoreHours() {
    const storeHours = { open: '8:00 AM', close: '8:00 PM', days: 'Monday to Sunday' };
    let response = `We are open daily from <strong>${storeHours.open} to ${storeHours.close}</strong> 😊<br><br>`;
    response += `📅 <strong>${storeHours.days}</strong><br>`;
    response += `🕐 <strong>${storeHours.open} - ${storeHours.close}</strong><br><br>`;
    response += `Feel free to visit us or give us a call at <strong>0967-256-1040</strong>!`;
    return response;
}

function checkPriceQuery(message) {
    const priceKeywords = ['price', 'how much', 'cost', 'magkano', 'quotation', 'quote'];
    return priceKeywords.some(keyword => message.includes(keyword));
}

function getPriceResponse() {
    return 'We offer competitive rates based on your specific needs. Please contact us for a quote! 📞 0967-256-1040 or 📧 vensvargas1984@gmail.com';
}

function checkOrderProcessQuery(message) {
    const orderKeywords = [
        'how to order', 'place an order', 'place order', 'buy product', 'buy',
        'purchase', 'checkout', 'order process', 'how to buy', 'ordering', 'order',
        'paano mag order', 'paano bumili'
    ];
    return orderKeywords.some(keyword => message.includes(keyword));
}

function getOrderProcessGuide(basePath) {
    let guide = '<div class="text-left">';
    guide += '<p class="font-semibold text-blue-600 mb-3">📋 How to Place an Order:</p>';
    guide += '<div class="space-y-2 text-sm">';
    
    guide += '<div class="flex gap-2">';
    guide += '<span class="font-bold text-blue-600">1.</span>';
    guide += '<div>';
    guide += '<strong>Create an Account or Login</strong><br>';
    guide += `If you don't have an account yet, <a href="${basePath}register.php" class="text-blue-600 underline">register here</a>. `;
    guide += `Already have an account? <a href="${basePath}login.php" class="text-blue-600 underline">Login here</a>. 👤`;
    guide += '</div></div>';
    
    guide += '<div class="flex gap-2">';
    guide += '<span class="font-bold text-blue-600">2.</span>';
    guide += '<div>';
    guide += '<strong>Browse Products</strong><br>';
    guide += `Go to our <a href="${basePath}products.php" class="text-blue-600 underline">Products page</a> and explore our CCTV cameras, security systems, and IT equipment. 🛍️`;
    guide += '</div></div>';
    
    guide += '<div class="flex gap-2">';
    guide += '<span class="font-bold text-blue-600">3.</span>';
    guide += '<div><strong>Add to Cart</strong><br>Click "Add to Cart" on the products you want to order. 🛒</div></div>';
    
    guide += '<div class="flex gap-2">';
    guide += '<span class="font-bold text-blue-600">4.</span>';
    guide += '<div><strong>Review Your Cart</strong><br>Click the cart icon 🛒 on the upper right to review your selected items.</div></div>';
    
    guide += '<div class="flex gap-2">';
    guide += '<span class="font-bold text-blue-600">5.</span>';
    guide += '<div><strong>Place Order</strong><br>Click the "Place Order" button to proceed. 📝</div></div>';
    
    guide += '<div class="flex gap-2">';
    guide += '<span class="font-bold text-blue-600">6.</span>';
    guide += '<div><strong>Fill Installation Details</strong><br>Enter your contact number and installation address, then confirm your order. ✅</div></div>';
    
    guide += '</div>';
    guide += '<p class="mt-4 text-sm text-gray-600">Need help? Contact us at 📞 0967-256-1040</p>';
    guide += '</div>';
    
    return guide;
}
</script>
