<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="panel p-6">
                <div class="flex items-center gap-3 mb-4 pb-4 border-b">
                    <div class="w-10 h-10 rounded-full bg-forest-600 text-white flex items-center justify-center text-lg">
                        🤖
                    </div>
                    <div>
                        <h1 class="font-display text-lg font-semibold text-ink">Job Board Assistant</h1>
                        <p class="text-xs text-ink-soft">Ask me anything about jobs</p>
                    </div>
                </div>

                <div id="chat-box" class="h-96 overflow-y-auto mb-4 space-y-3 pr-1"></div>

                <form id="chat-form" class="flex gap-2">
                    <input
                        type="text"
                        id="chat-input"
                        class="flex-1 border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500"
                        placeholder="Type your question..."
                        autocomplete="off"
                        required
                    >
                    <button type="submit" class="bg-forest-600 hover:bg-forest-700 text-white px-5 py-2.5 rounded-lg font-medium transition-colors">
                        Send
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const chatBox = document.getElementById('chat-box');
        const chatForm = document.getElementById('chat-form');
        const chatInput = document.getElementById('chat-input');
        const chatSendBtn = chatForm.querySelector('button[type="submit"]');

        function addMessage(text, isUser) {
            const wrapper = document.createElement('div');
            wrapper.className = isUser ? 'flex justify-end' : 'flex justify-start';

            const bubble = document.createElement('div');
            bubble.className = isUser
                ? 'bg-forest-600 text-white px-4 py-2.5 rounded-2xl rounded-br-sm max-w-xs text-sm'
                : 'bg-paper-dim text-ink px-4 py-2.5 rounded-2xl rounded-bl-sm max-w-xs text-sm';
            bubble.textContent = text;

            wrapper.appendChild(bubble);
            chatBox.appendChild(wrapper);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function showTypingIndicator() {
            const wrapper = document.createElement('div');
            wrapper.id = 'typing-indicator';
            wrapper.className = 'flex justify-start';

            const bubble = document.createElement('div');
            bubble.className = 'bg-paper-dim px-4 py-3 rounded-2xl rounded-bl-sm flex items-center gap-1.5';
            bubble.innerHTML = `
                <span class="w-1.5 h-1.5 rounded-full bg-ink-soft/60 animate-bounce" style="animation-delay: 0ms"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-ink-soft/60 animate-bounce" style="animation-delay: 150ms"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-ink-soft/60 animate-bounce" style="animation-delay: 300ms"></span>
            `;

            wrapper.appendChild(bubble);
            chatBox.appendChild(wrapper);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function hideTypingIndicator() {
            document.getElementById('typing-indicator')?.remove();
        }

        function setSending(isSending) {
            chatInput.disabled = isSending;
            chatSendBtn.disabled = isSending;
            chatSendBtn.classList.toggle('opacity-50', isSending);
        }

        chatForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const message = chatInput.value.trim();
            if (!message) return;

            addMessage(message, true);
            chatInput.value = '';
            setSending(true);
            showTypingIndicator();

            try {
                const response = await fetch('{{ route('chatbot.ask') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ message }),
                });

                const data = await response.json();
                hideTypingIndicator();
                addMessage(data.reply ?? 'Sorry, something went wrong.', false);
            } catch (error) {
                hideTypingIndicator();
                addMessage('Error connecting to the assistant.', false);
            } finally {
                setSending(false);
                chatInput.focus();
            }
        });
    </script>
</x-app-layout>