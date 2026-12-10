<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Laravel Live Chat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">
    <div class="mx-auto max-w-lg rounded bg-white p-6 shadow">
        <div id="messages" class="mb-4 h-80 space-y-2 overflow-y-auto border p-4">
            @foreach ($messages as $msg)
                <div><strong>{{ $msg->user->name }}:</strong> {{ $msg->body }}</div>
            @endforeach
        </div>

        <form id="chat-form" class="flex gap-2">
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
            appendMessage(e.message.user.name, e.message.body);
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
            appendMessage(data.user.name, data.body);
        });
    </script>
</body>
</html>
