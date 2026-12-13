<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hỗ trợ khách hàng</title>
    <script>
        window.aiSupportWidgetConfig = {
            authEndpoint: @json(url('/api/widget/broadcasting/auth'))
        };
    </script>
    @vite('resources/js/app.js')
    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
        }

        body {
            color: #263a3c;
            font-family: Arial, sans-serif;
            overflow: hidden;
        }

        .chat-widget {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 0;
            background: #f6f4ee;
        }

        .chat-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            background: #263a3c;
            color: #fff;
            border-bottom: 3px solid #d3a54f;
        }

        .chat-avatar {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, .55);
            border-radius: 14px;
        }

        .chat-avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .chat-heading {
            min-width: 0;
            flex: 1;
        }

        .chat-heading h1 {
            margin: 0;
            font-size: 16px;
        }

        .chat-heading p {
            margin: 4px 0 0;
            color: #d9e3df;
            font-size: 12px;
        }

        .chat-status {
            font-size: 12px;
            white-space: nowrap;
        }

        .chat-status::before {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 6px;
            border-radius: 50%;
            background: #fbbf24;
            content: "";
        }

        .chat-status.is-ready::before {
            background: #86c79d;
        }

        .chat-status.is-error::before {
            background: #fca5a5;
        }

        .chat-body {
            min-height: 0;
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .message-item {
            display: flex;
            margin-bottom: 12px;
        }

        .message-item.visitor {
            justify-content: flex-end;
        }

        .message-group {
            max-width: 85%;
        }

        .message-group.visitor {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .message-sender {
            margin: 0 4px 4px;
            color: #687879;
            font-size: 11px;
            font-weight: 600;
        }

        .message-item.system {
            justify-content: center;
        }

        .message-bubble {
            max-width: 85%;
            padding: 10px 12px;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .08);
            overflow-wrap: anywhere;
            font-size: 14px;
            line-height: 1.5;
        }

        .message-item.visitor .message-bubble {
            border-bottom-right-radius: 4px;
            background: #24766d;
            color: #fff;
        }

        .message-item.system .message-bubble {
            background: #fbede7;
            color: #a9563e;
            font-size: 12px;
        }

        .message-time {
            margin-top: 5px;
            color: #687879;
            font-size: 10px;
            text-align: right;
        }

        .message-item.visitor .message-time {
            color: #d9e3df;
        }

        .chat-composer {
            display: flex;
            gap: 8px;
            padding: 12px;
            border-top: 1px solid #e5dfd4;
            background: #fffefa;
        }

        .chat-composer input {
            min-width: 0;
            flex: 1;
            padding: 11px 12px;
            border: 1px solid #e5dfd4;
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
        }

        .chat-composer input:focus {
            border-color: #24766d;
            outline: 2px solid #b9d8d0;
        }

        .chat-composer button {
            padding: 0 16px;
            border: 0;
            border-radius: 10px;
            background: #24766d;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
        }

        .chat-composer button:disabled,
        .chat-composer input:disabled {
            cursor: not-allowed;
            opacity: .6;
        }
    </style>
</head>
<body>
<div class="chat-widget">
    <header class="chat-header">
        <div class="chat-avatar">
            <img src="{{ asset('images/people/visitor-01.webp') }}" alt="Nhân viên hỗ trợ">
        </div>
        <div class="chat-heading">
            <h1>AI Support</h1>
            <p>Chúng tôi sẵn sàng hỗ trợ bạn</p>
        </div>
        <span id="chatStatus" class="chat-status" role="status">Đang kết nối</span>
    </header>

    <main id="chatBody" class="chat-body" role="log" aria-live="polite">
        <div class="message-item assistant">
            <div class="message-bubble">Xin chào! Bạn cần hỗ trợ điều gì?</div>
        </div>
    </main>

    <footer class="chat-composer">
        <input
            id="messageInput"
            type="text"
            maxlength="5000"
            autocomplete="off"
            placeholder="Nhập tin nhắn..."
            aria-label="Tin nhắn của bạn"
            disabled
        >
        <button id="sendButton" type="button" aria-label="Gửi tin nhắn" disabled>Gửi</button>
    </footer>
</div>
<script>
document.addEventListener('DOMContentLoaded', async function () {
    'use strict';

    // ==========================================
    // 1. CẤU HÌNH
    // ==========================================

    const PUBLIC_KEY = @json($publicKey);
    const APP_URL = @json(url('/'));

    const API = {
        initialize: `${APP_URL}/api/widget/initialize`,
        startConversation: `${APP_URL}/api/widget/conversations/start`
    };

    const STORAGE_KEY = `ai_support_visitor_${PUBLIC_KEY}`;

    function getStoredVisitorToken() {
        try {
            return localStorage.getItem(STORAGE_KEY);
        } catch (error) {
            console.warn('[AI Support] Không thể đọc bộ nhớ trình duyệt; phiên này sẽ không được lưu.', error);

            return null;
        }
    }

    function storeVisitorToken(token) {
        try {
            localStorage.setItem(STORAGE_KEY, token);
        } catch (error) {
            console.warn('[AI Support] Không thể lưu phiên vào bộ nhớ trình duyệt.', error);
        }
    }

    let visitorToken = getStoredVisitorToken();
    let visitorId = null;
    let conversationId = null;
    let conversationUuid = null;
    const renderedMessageIds = new Set();

    const chatBody = document.getElementById('chatBody');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.getElementById('sendButton');
    const chatStatus = document.getElementById('chatStatus');

    if (!chatBody || !messageInput || !sendButton) {
        console.error('[AI Support] Không tìm thấy thành phần giao diện chat.');
        return;
    }

    console.log('[AI Support] Bắt đầu khởi tạo Widget...');
    console.log('[AI Support] Public Key:', PUBLIC_KEY);

    function updateRealtimeStatus(status) {
        const isConnected = status === 'connected';
        const isFailed = status === 'failed';

        chatStatus.textContent = isConnected
            ? 'Đang hoạt động'
            : isFailed
                ? 'Mất kết nối realtime'
                : 'Đang kết nối';
        chatStatus.classList.toggle('is-ready', isConnected);
        chatStatus.classList.toggle('is-error', isFailed);
    }


    // ==========================================
    // 2. HÀM GỌI API
    // ==========================================

    async function apiRequest(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...options.headers
            }
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            const error = new Error(data.message || `HTTP Error ${response.status}`);
            error.status = response.status;

            throw error;
        }

        return data;
    }


    // ==========================================
    // 3. KHỞI TẠO VISITOR
    // ==========================================

    async function initializeVisitor() {
        console.log('[AI Support] Đang xác thực Visitor...');

        const headers = {};

        if (visitorToken) {
            headers['Authorization'] = `Bearer ${visitorToken}`;
        }

        const data = await apiRequest(API.initialize, {
            method: 'POST',
            headers,
            body: JSON.stringify({
                website_key: PUBLIC_KEY
            })
        });

        if (!data.success || !data.visitor_token) {
            throw new Error('Không thể khởi tạo Visitor.');
        }

        visitorToken = data.visitor_token;
        visitorId = data.visitor_id;

        storeVisitorToken(visitorToken);

        console.log('[AI Support] Visitor đã khởi tạo:', visitorId);

        return data;
    }


    // ==========================================
    // 4. KHỞI TẠO CONVERSATION
    // ==========================================

    async function initializeConversation() {
        console.log('[AI Support] Đang khởi tạo Conversation...');
        const previousConversationUuid = conversationUuid;

        const data = await apiRequest(API.startConversation, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${visitorToken}`
            },
            body: JSON.stringify({})
        });

        if (!data.success || !data.conversation) {
            throw new Error('Không thể khởi tạo Conversation.');
        }

        conversationId = data.conversation.id;
        conversationUuid = data.conversation.uuid;

        if (previousConversationUuid && previousConversationUuid !== conversationUuid) {
            window.Echo?.leave(`visitor-conversation.${previousConversationUuid}`);
            chatBody.replaceChildren();
            renderedMessageIds.clear();
            renderMessage('Cuộc trò chuyện trước đã đóng. Bạn có thể tiếp tục tại cuộc trò chuyện mới.', 'system');

            if (window.Echo) {
                listenToVisitorConversation();
            }
        }

        console.log('[AI Support] Conversation đã sẵn sàng:', {
            id: conversationId,
            uuid: conversationUuid,
            status: data.conversation.status
        });

        return data.conversation;
    }

    function listenToVisitorConversation() {
        window.Echo.connector.options.auth.headers.Authorization = `Bearer ${visitorToken}`;
        window.Echo.private(`visitor-conversation.${conversationUuid}`)
            .listen('.message.created', function (message) {
                if (message.conversation_uuid !== conversationUuid || !['staff', 'ai'].includes(message.sender_type)) {
                    return;
                }

                renderMessage(
                    message.content,
                    'assistant',
                    message.created_at,
                    message.id,
                    message.sender_name || (message.sender_type === 'ai' ? 'Trợ lý AI' : 'Nhân viên hỗ trợ')
                );
            });
    }


    // ==========================================
    // 5. HIỂN THỊ TIN NHẮN
    // ==========================================

    function renderMessage(content, sender = 'visitor', createdAt = null, messageId = null, senderName = null) {
        const normalizedMessageId = messageId === null ? null : String(messageId);

        if (normalizedMessageId && renderedMessageIds.has(normalizedMessageId)) {
            return;
        }

        if (normalizedMessageId) {
            renderedMessageIds.add(normalizedMessageId);
        }

        const item = document.createElement('div');
        item.className = `message-item ${sender}`;

        const group = document.createElement('div');
        group.className = `message-group ${sender}`;

        if (sender !== 'visitor' && sender !== 'system') {
            const label = document.createElement('div');
            label.className = 'message-sender';
            label.textContent = senderName || 'Nhân viên hỗ trợ';
            group.appendChild(label);
        }

        const bubble = document.createElement('div');
        bubble.className = 'message-bubble';

        const text = document.createElement('div');
        text.textContent = content;

        bubble.appendChild(text);

        if (createdAt) {
            const time = document.createElement('div');
            time.className = 'message-time';

            time.textContent = new Date(createdAt).toLocaleTimeString(
                'vi-VN',
                {
                    hour: '2-digit',
                    minute: '2-digit'
                }
            );

            bubble.appendChild(time);
        }

        group.appendChild(bubble);
        item.appendChild(group);
        chatBody.appendChild(item);

        chatBody.scrollTop = chatBody.scrollHeight;
    }


    // ==========================================
    // 6. GỬI TIN NHẮN
    // ==========================================

    async function sendConversationMessage(content) {
        return apiRequest(
            `${APP_URL}/api/widget/conversations/${conversationId}/messages`,
            {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${visitorToken}`,
                    ...(window.Echo?.socketId()
                        ? { 'X-Socket-ID': window.Echo.socketId() }
                        : {})
                },
                body: JSON.stringify({ content })
            }
        );
    }

    async function sendMessage() {
        const content = messageInput.value.trim();

        if (!content || !conversationId || !visitorToken) {
            return;
        }

        sendButton.disabled = true;
        messageInput.disabled = true;

        try {
            let data;

            try {
                data = await sendConversationMessage(content);
            } catch (error) {
                if (error.status !== 404 && error.status !== 409) {
                    throw error;
                }

                await initializeConversation();
                data = await sendConversationMessage(content);
            }

            if (!data.success || !data.message) {
                throw new Error('Không thể gửi tin nhắn.');
            }

            messageInput.value = '';

            renderMessage(
                data.message.content,
                'visitor',
                data.message.created_at,
                data.message.id
            );

            console.log(
                '[AI Support] Gửi tin nhắn thành công:',
                data.message
            );

        } catch (error) {
            console.error('[AI Support] Gửi tin nhắn thất bại:', error);

            alert('Không thể gửi tin nhắn. Vui lòng thử lại.');

        } finally {
            sendButton.disabled = false;
            messageInput.disabled = false;
            messageInput.focus();
        }
    }


    // ==========================================
    // 7. GẮN SỰ KIỆN GỬI TIN NHẮN
    // ==========================================

    sendButton.addEventListener('click', sendMessage);

    messageInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendMessage();
        }
    });


    // ==========================================
    // 8. KHỞI ĐỘNG WIDGET
    // ==========================================

    try {
        await initializeVisitor();
        await initializeConversation();

        try {
            if (!window.Echo) {
                throw new Error('Laravel Echo chưa được khởi tạo.');
            }

            listenToVisitorConversation();

            updateRealtimeStatus(window.Echo.connectionStatus());
            window.Echo.connector.onConnectionChange(updateRealtimeStatus);
        } catch (error) {
            console.error('[AI Support] Không thể kết nối realtime:', error);
            updateRealtimeStatus('failed');
        }

        console.log('[AI Support] Chức năng gửi tin nhắn đã sẵn sàng.');

        document.body.dataset.widgetStatus = 'ready';
        messageInput.disabled = false;
        sendButton.disabled = false;

        console.log(
            '%c[AI Support] WIDGET READY',
            'background:#16a34a;color:white;padding:8px;font-weight:bold'
        );

    } catch (error) {
        console.error('[AI Support] KHỞI TẠO THẤT BẠI:', error);

        document.body.dataset.widgetStatus = 'error';
        chatStatus.textContent = 'Không kết nối được';
        chatStatus.classList.add('is-error');
        renderMessage('Không thể kết nối lúc này. Vui lòng tải lại trang để thử lại.', 'system');
    }

});
</script>
</body>
</html>
