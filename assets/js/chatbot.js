(() => {
    "use strict";

    const script = document.currentScript;
    const endpoint = script?.dataset.endpoint || "/chatbot/chat.php";

    const styleLink = document.createElement("link");
    styleLink.rel = "stylesheet";
    styleLink.href = script?.dataset.css || "/assets/css/chatbot.css";
    document.head.appendChild(styleLink);

    let csrfToken = "";
    let isOpen = false;
    let isSending = false;

    const launcher = document.createElement("button");
    launcher.type = "button";
    launcher.className = "jetpack-chat-launcher";
    launcher.setAttribute("aria-label", "Mở JETPACK AI");
    launcher.innerHTML = '<span class="jetpack-chat-launcher-icon">✦</span>';

    const panel = document.createElement("section");
    panel.className = "jetpack-chat-panel";
    panel.setAttribute("aria-label", "JETPACK AI Assistant");
    panel.setAttribute("aria-hidden", "true");
    panel.innerHTML = `
        <header class="jetpack-chat-header">
            <div class="jetpack-chat-avatar">
            
                        <span class="logo-icon-chatbot">
                <img src="/jetpack_electric_ride/assets/images/logo.png"
                     alt="JETPACK Logo">
            </span>

            </div>
            <div class="jetpack-chat-heading">
                <strong>JETPACK AI Assistant</strong>
                <span><i></i> Trợ lý tư vấn xe điện</span>
            </div>
            <button type="button" class="jetpack-chat-close" aria-label="Đóng chatbot">×</button>
        </header>
        <div class="jetpack-chat-messages" role="log" aria-live="polite">
            <div class="jetpack-chat-message bot">
                <div class="jetpack-chat-bubble">
                    Xin chào! 👋 Mình là JETPACK AI. Bạn muốn tìm hiểu về xe điện, giá bán, thông số kỹ thuật hay phụ kiện?
                </div>
            </div>
        </div>
        <div class="jetpack-chat-suggestions">
            <button type="button" data-message="Tôi muốn tìm hiểu các mẫu ô tô điện.">Ô tô điện</button>
            <button type="button" data-message="Tôi muốn tìm hiểu các mẫu xe máy điện.">Xe máy điện</button>
            <button type="button" data-message="Tôi muốn xem các loại phụ kiện.">Phụ kiện</button>
        </div>
        <form class="jetpack-chat-form">
            <label class="jetpack-chat-sr-only" for="jetpack-chat-input">Nhập câu hỏi</label>
            <input id="jetpack-chat-input" type="text" maxlength="1500"
                   placeholder="Nhập câu hỏi của bạn..." autocomplete="off">
            <button type="submit" aria-label="Gửi tin nhắn">➤</button>
        </form>
        <div class="jetpack-chat-disclaimer">Câu trả lời AI chỉ mang tính tham khảo. Vui lòng xác nhận thông tin quan trọng với cửa hàng.</div>
    `;

    document.body.appendChild(launcher);
    document.body.appendChild(panel);

    const messages = panel.querySelector(".jetpack-chat-messages");
    const form = panel.querySelector(".jetpack-chat-form");
    const input = panel.querySelector("#jetpack-chat-input");
    const sendButton = form.querySelector("button[type='submit']");
    const closeButton = panel.querySelector(".jetpack-chat-close");

    function setOpen(open) {
        isOpen = open;
        panel.classList.toggle("is-open", open);
        panel.setAttribute("aria-hidden", open ? "false" : "true");
        launcher.classList.toggle("is-active", open);
        if (open) {
            input.focus();
            messages.scrollTop = messages.scrollHeight;
        }
    }

    function addMessage(text, type) {
        const row = document.createElement("div");
        row.className = `jetpack-chat-message ${type}`;

        const bubble = document.createElement("div");
        bubble.className = "jetpack-chat-bubble";
        // textContent prevents HTML/script injection from user or AI text.
        bubble.textContent = text;

        row.appendChild(bubble);
        messages.appendChild(row);
        messages.scrollTop = messages.scrollHeight;
        return row;
    }

    function setBusy(busy) {
        isSending = busy;
        input.disabled = busy;
        sendButton.disabled = busy;
        sendButton.textContent = busy ? "…" : "➤";
        panel.classList.toggle("is-loading", busy);
    }

    async function loadToken() {
        const response = await fetch(`${endpoint}?action=token`, {
            method: "GET",
            credentials: "same-origin",
            headers: { "Accept": "application/json" }
        });
        const data = await response.json();
        if (!response.ok || !data.ok || !data.csrf_token) {
            throw new Error("Không thể khởi tạo phiên bảo mật.");
        }
        csrfToken = data.csrf_token;
    }

    async function sendMessage(message) {
        const cleanMessage = String(message || "").trim();
        if (!cleanMessage || isSending) return;

        addMessage(cleanMessage, "user");
        input.value = "";
        setBusy(true);

        const typing = addMessage("JETPACK AI đang trả lời...", "bot typing");

        try {
            if (!csrfToken) await loadToken();

            const response = await fetch(endpoint, {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    message: cleanMessage,
                    csrf_token: csrfToken
                })
            });

            const data = await response.json();
            typing.remove();

            if (!response.ok || !data.ok) {
                addMessage(data.message || "Đã xảy ra lỗi. Vui lòng thử lại.", "bot error");
                if (response.status === 403) csrfToken = "";
                return;
            }

            addMessage(data.reply, "bot");
        } catch (error) {
            typing.remove();
            addMessage(error.message || "Không thể kết nối. Vui lòng kiểm tra mạng và thử lại.", "bot error");
        } finally {
            setBusy(false);
            input.focus();
        }
    }

    launcher.addEventListener("click", () => setOpen(!isOpen));
    closeButton.addEventListener("click", () => setOpen(false));

    form.addEventListener("submit", (event) => {
        event.preventDefault();
        sendMessage(input.value);
    });

    panel.querySelectorAll(".jetpack-chat-suggestions button").forEach((button) => {
        button.addEventListener("click", () => sendMessage(button.dataset.message));
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && isOpen) setOpen(false);
    });

    // Fetch the CSRF token when the widget loads; if it fails, retry on first send.
    loadToken().catch(() => {});
})();
