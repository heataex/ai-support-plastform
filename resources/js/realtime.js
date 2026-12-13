
/**
 * Lắng nghe tin nhắn mới trong cuộc hội thoại.
 */
export function listenConversation(conversationId, onMessage) {
    if (!window.Echo) {
        console.error('Laravel Echo chưa được khởi tạo.');
        return;
    }

    const channelName = `conversation.${conversationId}`;

    window.Echo.private(channelName)
        .listen('.message.created', (event) => {
            console.log('Nhận tin nhắn realtime:', event);

            onMessage(event);
        });
}

/**
 * Ngừng lắng nghe cuộc hội thoại.
 */
export function leaveConversation(conversationId) {
    if (window.Echo) {
        window.Echo.leave(`conversation.${conversationId}`);
    }
}
