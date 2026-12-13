import { leaveConversation, listenConversation } from './realtime';

const messageList = document.getElementById('conversation-messages');
const replyForm = document.getElementById('conversation-reply-form');

if (messageList && replyForm) {
    const conversationId = messageList.dataset.conversationId;
    const messageInput = document.getElementById('conversation-reply-content');
    const sendButton = document.getElementById('conversation-reply-send');
    const errorMessage = document.getElementById('conversation-reply-error');
    const realtimeStatus = document.getElementById('conversation-realtime-status');
    const realtimeIndicator = document.getElementById('conversation-realtime-indicator');
    const renderedMessageIds = new Set(
        Array.from(messageList.querySelectorAll('[data-message-id]'))
            .map((message) => message.dataset.messageId)
    );

    function updateRealtimeStatus(status) {
        const statusLabels = {
            connected: 'Trực tuyến',
            connecting: 'Đang kết nối...',
            disconnected: 'Mất kết nối',
            reconnecting: 'Đang kết nối lại...',
            failed: 'Kết nối thất bại'
        };

        realtimeStatus.textContent = statusLabels[status] ?? 'Đang kết nối...';
        realtimeStatus.className = status === 'connected'
            ? 'text-xs font-semibold text-[#28766d]'
            : 'text-xs font-semibold text-[#985d1d]';
        realtimeIndicator.className = status === 'connected'
            ? 'h-2 w-2 rounded-full bg-[#5b9b79]'
            : 'h-2 w-2 rounded-full bg-[#d3a54f]';
    }

    function formatTimestamp(value) {
        const timestamp = new Date(value);

        if (Number.isNaN(timestamp.getTime())) {
            return '';
        }

        return timestamp.toLocaleTimeString('vi-VN', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function updateAssignedStaff(message) {
        if (message.sender_type !== 'staff' || !message.sender_name) {
            return;
        }

        const assignedStaffName = document.getElementById('assigned-staff-name');
        const assignedStaffAvatar = document.getElementById('assigned-staff-avatar');

        if (assignedStaffName) {
            assignedStaffName.textContent = message.sender_name;
        }

        if (assignedStaffAvatar) {
            assignedStaffAvatar.textContent = message.sender_name.charAt(0).toUpperCase();
        }
    }

    function appendMessage(message) {
        const messageId = String(message.id);

        if (!message.id || renderedMessageIds.has(messageId)) {
            return;
        }

        renderedMessageIds.add(messageId);

        const isStaffMessage = ['staff', 'ai'].includes(message.sender_type);
        const article = document.createElement('article');
        article.className = `flex w-full max-w-[1100px] ${isStaffMessage ? 'justify-end' : 'justify-start'}`;
        article.dataset.messageId = messageId;

        const contentWrapper = document.createElement('div');
        contentWrapper.className = 'w-full max-w-[760px]';

        const meta = document.createElement('div');
        meta.className = `mb-1.5 flex flex-wrap items-center gap-2 px-1 ${isStaffMessage ? 'justify-end' : 'justify-start'}`;

        const sender = document.createElement('span');
        sender.className = 'text-xs font-semibold text-slate-600';
        sender.textContent = message.sender_name || (isStaffMessage ? 'Nhân viên hỗ trợ' : 'Khách hàng');

        const time = document.createElement('time');
        time.className = 'text-[11px] text-slate-400';
        time.dateTime = message.created_at ?? '';
        time.textContent = formatTimestamp(message.created_at);

        meta.append(sender, time);

        const bubble = document.createElement('div');
        bubble.className = `inline-block max-w-full rounded-2xl px-5 py-3.5 shadow-sm ${
            isStaffMessage
                ? 'rounded-br-md bg-[#24766d] text-white shadow-[#195e57]/10'
                : 'rounded-bl-md border border-[var(--app-line)] bg-[var(--app-paper)] text-slate-800 shadow-slate-900/5'
        }`;

        const content = document.createElement('p');
        content.className = 'whitespace-pre-wrap break-words text-[14px] leading-6';
        content.textContent = message.content ?? '';
        bubble.appendChild(content);

        const bubbleRow = document.createElement('div');
        bubbleRow.className = `flex ${isStaffMessage ? 'justify-end' : 'justify-start'}`;
        bubbleRow.appendChild(bubble);

        contentWrapper.append(meta, bubbleRow);
        article.appendChild(contentWrapper);
        messageList.appendChild(article);
        messageList.scrollTop = messageList.scrollHeight;

        updateAssignedStaff(message);

        const messageCount = document.getElementById('conversation-message-count');

        if (messageCount) {
            const currentCount = Number(messageCount.dataset.count);
            const nextCount = currentCount + 1;

            messageCount.dataset.count = String(nextCount);
            messageCount.textContent = nextCount.toLocaleString('vi-VN');
        }
    }

    async function sendReply(event) {
        event.preventDefault();

        const content = messageInput.value.trim();

        if (!content) {
            return;
        }

        sendButton.disabled = true;
        errorMessage.textContent = '';
        errorMessage.classList.add('hidden');

        try {
            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': replyForm.querySelector('input[name="_token"]').value
            };
            const socketId = window.Echo?.socketId();

            if (socketId) {
                headers['X-Socket-ID'] = socketId;
            }

            const response = await fetch(replyForm.dataset.url, {
                method: 'POST',
                credentials: 'same-origin',
                headers,
                body: JSON.stringify({ content })
            });
            const data = await response.json();

            if (!response.ok || !data.success || !data.message) {
                throw new Error(data.message || 'Không thể gửi tin nhắn.');
            }

            messageInput.value = '';
            appendMessage(data.message);
        } catch (error) {
            console.error('[AI Support] Gửi phản hồi thất bại:', error);
            errorMessage.textContent = error.message || 'Không thể gửi tin nhắn. Vui lòng thử lại.';
            errorMessage.classList.remove('hidden');
        } finally {
            sendButton.disabled = false;
            messageInput.focus();
        }
    }

    replyForm.addEventListener('submit', sendReply);
    listenConversation(conversationId, appendMessage);
    updateRealtimeStatus(window.Echo?.connectionStatus() ?? 'disconnected');
    window.Echo?.connector?.onConnectionChange(updateRealtimeStatus);
    messageList.scrollTop = messageList.scrollHeight;

    window.addEventListener('beforeunload', () => leaveConversation(conversationId));
}
