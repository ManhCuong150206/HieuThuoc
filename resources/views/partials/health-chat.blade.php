<div class="health-chat" data-health-chat>
    <button type="button" class="health-chat-toggle" aria-controls="health-chat-panel"
        aria-haspopup="dialog" aria-expanded="false" aria-label="Hỏi đáp sức khỏe" data-chat-open hidden>
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M7 10h10m-10 4h6m8-2a8 8 0 0 1-8 8H4l1.8-3.6A8 8 0 1 1 21 12Z" />
        </svg>
    </button>

    <dialog id="health-chat-panel" class="health-chat-panel" aria-labelledby="health-chat-title"
        aria-describedby="health-chat-note">
        <header class="health-chat-header">
            <h2 id="health-chat-title">Hỏi đáp sức khỏe</h2>
            <button type="button" class="health-chat-close" aria-label="Đóng hỏi đáp sức khỏe" data-chat-close autofocus>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </header>

        <div class="health-chat-history" role="log" aria-label="Lịch sử tin nhắn" tabindex="0" data-chat-history>
            <p class="health-chat-bubble">Bạn có thể hỏi về khái niệm sức khỏe, triệu chứng thường gặp hoặc lưu ý chung.</p>
        </div>

        <div class="health-chat-composer">
            <p class="health-chat-status" role="status" data-chat-status></p>
            <form class="health-chat-form" action="{{ route('chat.send', absolute: false) }}" method="post">
                @csrf
                <label class="sr-only" for="health-chat-message">Câu hỏi sức khỏe</label>
                <textarea id="health-chat-message" name="message" rows="2" maxlength="500" required
                    placeholder="Nhập câu hỏi của bạn" aria-describedby="health-chat-note"></textarea>
                <button type="submit" class="health-chat-send">Gửi</button>
            </form>
            <p id="health-chat-note" class="health-chat-note">Thông tin chỉ mang tính tham khảo, không thay thế tư vấn của bác sĩ/dược sĩ. Vui lòng không nhập thông tin cá nhân.</p>
        </div>
    </dialog>
</div>
