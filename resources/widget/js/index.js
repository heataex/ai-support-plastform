
import '../css/widget.css';

(function () {
    'use strict';

    // 1. Lấy thẻ script đang nhúng Widget
    const script = document.currentScript;

    if (!script) {
        console.error('[AI Support] Không tìm thấy thẻ script.');
        return;
    }

    // 2. Lấy public key
    const publicKey = script.dataset.widgetKey;

    if (!publicKey) {
        console.error('[AI Support] Thiếu data-widget-key.');
        return;
    }

    // 3. Kiểm tra Widget đã được khởi tạo chưa
    if (document.getElementById('ai-support-widget')) {
        return;
    }

    // 4. Xác định địa chỉ máy chủ Laravel
    const scriptUrl = new URL(script.src);
    const platformBaseUrl = new URL('../', scriptUrl);

    if (!document.getElementById('ai-support-widget-stylesheet')) {
        const stylesheet = document.createElement('link');
        stylesheet.id = 'ai-support-widget-stylesheet';
        stylesheet.rel = 'stylesheet';
        stylesheet.href = new URL('widget/widget.css', platformBaseUrl).toString();
        document.head.appendChild(stylesheet);
    }

    // 5. Tạo phần tử chứa Widget
    const container = document.createElement('div');
    container.id = 'ai-support-widget';

    // 6. Tạo nút mở chat
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'ai-support-launcher';
    button.setAttribute('aria-label', 'Mở hộp thoại hỗ trợ');
    button.setAttribute('aria-expanded', 'false');

    const chatIcon = `
        <svg viewBox="0 0 24 24" width="28" height="28" fill="none" aria-hidden="true" focusable="false">
            <path d="M20.4 11.5a8.4 8.4 0 0 1-8.4 8.4 8.6 8.6 0 0 1-3.8-.9l-3.8 1 1-3.7a8.4 8.4 0 1 1 15-4.8Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="12" cy="9.4" r="2" fill="#e9a17e"/>
            <path d="M8.5 15.5c.6-1.6 1.8-2.4 3.5-2.4s2.9.8 3.5 2.4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
        </svg>
    `;
    const closeIcon = `
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" aria-hidden="true" focusable="false">
            <path d="m7 7 10 10M17 7 7 17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
    `;

    button.innerHTML = chatIcon;

    // 7. Tạo iframe hiển thị giao diện chat
    const iframe = document.createElement('iframe');
    iframe.className = 'ai-support-frame';
    iframe.title = 'AI Support Chat';
    iframe.src = 'about:blank';
    iframe.allow = 'clipboard-write';

    // 8. Gắn các phần tử vào website
    container.appendChild(iframe);
    container.appendChild(button);
    document.body.appendChild(container);

    // 9. Xử lý mở và đóng cửa sổ chat
    let isOpen = false;

    button.addEventListener('click', function () {
        isOpen = !isOpen;

        if (isOpen) {
            iframe.src = new URL(
                `widget/frame?key=${encodeURIComponent(publicKey)}`,
                platformBaseUrl
            ).toString();

            iframe.classList.add('is-open');
            button.innerHTML = closeIcon;
            button.setAttribute('aria-label', 'Đóng hộp thoại hỗ trợ');
            button.setAttribute('aria-expanded', 'true');
        } else {
            iframe.classList.remove('is-open');
            button.innerHTML = chatIcon;
            button.setAttribute('aria-label', 'Mở hộp thoại hỗ trợ');
            button.setAttribute('aria-expanded', 'false');
        }
    });

    console.log('[AI Support] Widget initialized.');
})();
