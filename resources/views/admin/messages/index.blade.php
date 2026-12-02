<x-admin-layout>
    <div class="dashboard-heading">
        <div><h1>HOD messages</h1><p>Enquiries submitted through the contact form, newest first.</p></div>
        <span class="message-count-badge">{{ $messages->count() }} {{ $messages->count() === 1 ? 'message' : 'messages' }}</span>
    </div>
    <section class="dashboard-panel inbox-panel">
        <div class="panel-heading"><h2>Inbox</h2></div>
        @forelse ($messages as $message)
            <article class="inbox-message">
                <time class="inbox-date">{{ $message->created_at }}</time>
                <h3>{{ $message->subject }}</h3>
                <p class="inbox-sender">From {{ $message->name }} · <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p>
                <p class="inbox-message-body" style="white-space: pre-wrap">{{ $message->message }}</p>
            </article>
        @empty
            <div class="messages-empty-state"><h3>No messages yet</h3><p>Messages submitted through the contact form will appear here.</p></div>
        @endforelse
    </section>
</x-admin-layout>
