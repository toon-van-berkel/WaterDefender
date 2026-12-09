<div class="z-10">
    <button
        id="open-support-chat-button"
        command="show-support-chat"
        popovertarget="support-chat-dialog"
        commandfor="support-chat-dialog"
        class="fixed right-4 bottom-4 rounded-full bg-orange-300 p-2 shadow-2xl"
    >
        <x-svg.support class="h-8 w-8" />
    </button>

    <dialog
        popover
        id="support-chat-dialog"
        closedby="any"
        class="fixed top-auto right-4 bottom-4 left-auto h-2/3 w-2/3 rounded-2xl bg-orange-300 p-2 shadow"
    >
        <div class="flex size-full min-h-0 flex-col gap-2">
            <div class="flex justify-between rounded-md bg-orange-400 px-4 py-2">
                <div></div>
                <h3 class="font-bold">Support</h3>
                <button type="button" popovertarget="support-chat-dialog" popovertargetaction="hide">Close</button>
            </div>
            <div class="flex min-h-0 flex-1 flex-col rounded-md bg-white p-2">
                <div id="messages" class="mb-4 flex min-h-0 flex-1 flex-col gap-1 overflow-y-auto p-2">
                    @foreach ($messages as $msg)
                        <div><strong>{{ $msg->user->email }}:</strong> {{ $msg->body }}</div>
                    @endforeach
                </div>
                <form id="chat-form" class="flex shrink-0 gap-2">
                    <input
                        type="text"
                        id="message-input"
                        class="flex-1 rounded border p-2"
                        placeholder="Type a message..."
                        required
                    />
                    <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Send</button>
                </form>
            </div>
        </div>
    </dialog>

    <script type="module">
        const messagesBox = document.getElementById('messages');
        const form = document.getElementById('chat-form');
        const input = document.getElementById('message-input');

        const appendMessage = (user, body) => {
            console.log('APPEND MESSAGE');
            const div = document.createElement('div');
            div.innerHTML = `<strong>${user}:</strong> ${body}`;
            messagesBox.appendChild(div);
            messagesBox.scrollTop = messagesBox.scrollHeight;
        };

        // Listen for broadcasts from Reverb
        window.Echo.channel('chat').listen('MessageSent', (e) => {
            console.log('WEBSOCKET DATA');
            appendMessage(e.message.user.email, e.message.body);
        });

        // Send message
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const body = input.value;
            input.value = '';

            console.log('FORM DATA: ' + JSON.stringify({ body }));
            const res = await fetch('/chat', {
                method: 'POST',
                headers: {
                    'X-Socket-ID': Echo.socketId(),
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ body }),
            });

            const data = await res.json();
            appendMessage(data.user.email, data.body);
        });
    </script>
</div>
