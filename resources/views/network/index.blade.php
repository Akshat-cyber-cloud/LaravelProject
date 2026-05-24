<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Network — LearnBridge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="db-body theme-{{ auth()->user()->active_theme ?? 'default' }}">

<div class="db-shell">

    <!-- ═══════════════════════════════════════
         LEFT SIDEBAR
    ════════════════════════════════════════ -->
    <aside class="db-sidebar">
        <!-- Logo -->
        <div class="db-logo">
            <div class="db-logo-mark">
                <span></span><span></span>
                <span></span><span></span>
            </div>
            <span class="db-logo-text">LearnBridge</span>
        </div>

        <!-- Nav -->
        <nav class="db-nav">
            <a href="{{ route('dashboard') }}" class="db-nav-item" id="nav-home">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                Home
            </a>
            @if(auth()->user()->role === 'student')
            <a href="{{ route('remedial-path') }}" class="db-nav-item" id="nav-remedial">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                AI Study Plan
            </a>
            <a href="{{ route('focus-lounge') }}" class="db-nav-item" id="nav-focus-lounge" style="position: relative;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8zM6 1v3M10 1v3M14 1v3"/></svg>
                Cozy Focus Lounge
                <span style="position: absolute; right: 12px; top: 12px; width: 6px; height: 6px; border-radius: 50%; background: #14b8a6; box-shadow: 0 0 6px #14b8a6;"></span>
            </a>
            <a href="{{ route('network') }}" class="db-nav-item active" id="nav-network">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Connect with Friends
            </a>
            @endif
        </nav>

        <!-- Sign out at bottom -->
        <div class="db-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}" style="margin:0">
                @csrf
                <button type="submit" class="db-nav-item db-nav-signout">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══════════════════════════════════════
         MAIN AREA
    ════════════════════════════════════════ -->
    <div class="db-main">

        <!-- Top Header Bar -->
        <header class="db-header">
            <div class="db-search-wrap">
                <svg class="db-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Search friends, study groups..." class="db-search-input" id="db-search">
            </div>

            <div class="db-header-right">
                <!-- User pill -->
                <div class="db-user-pill">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=4F46E5&color=fff&size=36" alt="{{ auth()->user()->name }}" class="db-user-avatar">
                    <span class="db-user-name-pill">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="db-content" style="padding: 32px 40px; display: flex; flex-direction: column;">
            
            <div style="margin-bottom: 24px; border-bottom: 1px solid #e2e8f0; padding-bottom: 20px; display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                    <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.2rem; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Student Network</h1>
                    <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Connect, collaborate, and study with verified students.</p>
                </div>
                <div style="display: flex; gap: 12px;">
                    <span style="background: #e0e7ff; color: #4338ca; font-size: 0.85rem; font-weight: 700; padding: 8px 16px; border-radius: 100px; display: flex; align-items: center; gap: 6px;">
                        <span style="width: 8px; height: 8px; background: #4338ca; border-radius: 50%; box-shadow: 0 0 0 2px rgba(67, 56, 202, 0.2);"></span>
                        {{ count($users) }} Verified Peers
                    </span>
                </div>
            </div>

            @if(session('success'))
                <div style="background: #ecfdf5; border: 1px solid #059669; color: #047857; padding: 12px 20px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- 1. Pending Invitations Section (If any) -->
            @if(count($incomingRequests) > 0)
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; margin-bottom: 24px;">
                    <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.1rem; color: #0f172a; margin: 0 0 12px 0; display: flex; align-items: center; gap: 8px;">
                        <span style="background: #ef4444; width: 8px; height: 8px; border-radius: 50%; display: inline-block;"></span>
                        Pending Invitations Received ({{ count($incomingRequests) }})
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 12px;">
                        @foreach($incomingRequests as $req)
                            <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($req->sender->name) }}&background=random&color=fff&size=36" style="border-radius: 50%;" alt="{{ $req->sender->name }}">
                                    <div style="display: flex; flex-direction: column;">
                                        <span style="font-size: 0.85rem; font-weight: 700; color: #1e293b;">{{ $req->sender->name }}</span>
                                        <span style="font-size: 0.7rem; color: #64748b;">{{ $req->sender->domain ?? 'General Stream' }}</span>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 6px;">
                                    <form action="{{ route('network.accept', $req->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <button type="submit" style="background: #10b981; border: none; color: white; padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; cursor: pointer;">Accept</button>
                                    </form>
                                    <form action="{{ route('network.reject', $req->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <button type="submit" style="background: #ef4444; border: none; color: white; padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; cursor: pointer;">Decline</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Main Layout Grid -->
            <div style="display: grid; grid-template-columns: 350px 1fr; gap: 24px; align-items: start;">
                
                <!-- Left Column: Real Users Directory -->
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); overflow: hidden; display: flex; flex-direction: column; height: 580px;">
                    <div style="padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #0f172a; font-family: 'Outfit', sans-serif;">
                        Find Peers to Connect
                    </div>
                    <div style="flex: 1; overflow-y: auto; padding: 12px;">
                        @if(count($users) > 0)
                            @foreach($users as $u)
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px; border-radius: 12px; transition: background 0.2s;" class="peer-item">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="position: relative;">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($u->name) }}&background=random&color=fff&size=40" style="border-radius: 50%;" alt="{{ $u->name }}">
                                            @if($loop->index % 3 == 0)
                                                <div style="position: absolute; bottom: 0; right: 0; width: 10px; height: 10px; background: #10B981; border: 2px solid #fff; border-radius: 50%;"></div>
                                            @endif
                                        </div>
                                        <div style="display: flex; flex-direction: column;">
                                            <span style="font-size: 0.9rem; font-weight: 700; color: #1e293b;">{{ $u->name }}</span>
                                            <span style="font-size: 0.75rem; color: #64748b;">{{ $u->role === 'student' ? 'Student' : 'User' }} • {{ $u->domain ?? 'General' }}</span>
                                        </div>
                                    </div>

                                    @if(in_array($u->id, $friendIds))
                                        <!-- Connected / Friends -->
                                        <a href="?chat_with={{ $u->id }}" style="background: #e0e7ff; color: #4338ca; text-decoration: none; border-radius: 100px; padding: 6px 12px; font-size: 0.75rem; font-weight: 700; transition: all 0.2s;" class="chat-btn">
                                            Chat
                                        </a>
                                    @elseif(in_array($u->id, $outgoingPendingIds))
                                        <!-- Outgoing pending -->
                                        <button style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #94a3b8; border-radius: 100px; padding: 6px 12px; font-size: 0.75rem; font-weight: 600; cursor: not-allowed;" disabled>
                                            Pending
                                        </button>
                                    @else
                                        <!-- Invite option -->
                                        <form action="{{ route('network.invite', $u->id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            <button type="submit" style="background: transparent; border: 1px solid #cbd5e1; color: #475569; border-radius: 100px; padding: 6px 12px; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#4f46e5'; this.style.color='#fff'; this.style.borderColor='#4f46e5';" onmouseout="this.style.background='transparent'; this.style.color='#475569'; this.style.borderColor='#cbd5e1';">
                                                Invite
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <div style="text-align: center; padding: 40px 20px; color: #64748b; font-size: 0.9rem;">
                                You are the first user here! Invite friends to join LearnBridge.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right Column: Premium Active Chat Interface -->
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; flex-direction: column; height: 580px; position: relative; overflow: hidden;">
                    
                    @if($activeFriend)
                        <!-- Active Conversation Info -->
                        <div style="padding: 16px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(8px); z-index: 10;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #4f46e5, #ec4899); display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 1.2rem; box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);">
                                    {{ substr($activeFriend->name, 0, 1) }}
                                </div>
                                <div>
                                    <h3 style="margin: 0; font-family: 'Outfit', sans-serif; font-size: 1.15rem; color: #0f172a;">{{ $activeFriend->name }}</h3>
                                    <div style="font-size: 0.8rem; color: #10B981; font-weight: 600; display: flex; align-items: center; gap: 4px;">
                                        <span style="width: 6px; height: 6px; background: #10B981; border-radius: 50%; display: inline-block;"></span> 
                                        {{ $activeFriend->domain ?? 'General Stream' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Chat Messages Area -->
                        <div style="flex: 1; padding: 24px; overflow-y: auto; display: flex; flex-direction: column; gap: 16px; background: #fcfdfe; z-index: 5;" id="chat-messages-container">
                            
                            <div style="text-align: center; margin-bottom: 10px;">
                                <span style="font-size: 0.75rem; font-weight: 600; color: #94a3b8; background: #f1f5f9; padding: 4px 12px; border-radius: 100px;">Direct Message History</span>
                            </div>

                            @if(count($chatMessages) > 0)
                                @foreach($chatMessages as $msg)
                                    @if($msg->sender_id === auth()->id())
                                        <!-- Sent Message -->
                                        <div style="display: flex; gap: 12px; max-width: 80%; align-self: flex-end; justify-content: flex-end;">
                                            <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-end;">
                                                <span style="font-size: 0.7rem; color: #94a3b8;">{{ $msg->created_at->diffForHumans() }}</span>
                                                <div style="background: #4f46e5; padding: 10px 16px; border-radius: 16px; border-bottom-right-radius: 4px; color: #ffffff; font-size: 0.92rem; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15); line-height: 1.4;">
                                                    {{ $msg->message }}
                                                </div>
                                            </div>
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=000&color=fff&size=32" style="border-radius: 50%; align-self: flex-end;" alt="You">
                                        </div>
                                    @else
                                        <!-- Received Message -->
                                        <div style="display: flex; gap: 12px; max-width: 80%;">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($activeFriend->name) }}&background=random&color=fff&size=32" style="border-radius: 50%; align-self: flex-end;" alt="{{ $activeFriend->name }}">
                                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                                <span style="font-size: 0.7rem; color: #94a3b8;">{{ $msg->created_at->diffForHumans() }}</span>
                                                <div style="background: #f1f5f9; padding: 10px 16px; border-radius: 16px; border-bottom-left-radius: 4px; color: #334155; font-size: 0.92rem; box-shadow: 0 2px 5px rgba(0,0,0,0.02); line-height: 1.4;">
                                                    {{ $msg->message }}
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <div style="text-align: center; color: #94a3b8; font-size: 0.9rem; padding: 60px 20px;" id="no-messages-placeholder">
                                    No chat messages yet. Say hello to {{ $activeFriend->name }}!
                                </div>
                            @endif

                        </div>

                        <!-- Chat Input Form -->
                        <div style="padding: 16px 24px; background: #ffffff; border-top: 1px solid #f1f5f9; z-index: 10;">
                            <form id="chat-form" action="{{ route('network.message') }}" method="POST" style="margin: 0;">
                                @csrf
                                <input type="hidden" name="receiver_id" value="{{ $activeFriend->id }}">
                                <div style="display: flex; align-items: center; gap: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 100px; padding: 8px 16px;">
                                    <input type="text" name="message" id="chat-input-field" placeholder="Type a message..." style="flex: 1; border: none; background: transparent; outline: none; font-size: 0.95rem; color: #1e293b; padding: 4px 0;" required autocomplete="off">
                                    <button type="submit" style="background: #4f46e5; border: none; width: 36px; height: 36px; border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: -2px;"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    @else
                        <!-- No Active Connections -->
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px; text-align: center;">
                            <div style="width: 80px; height: 80px; border-radius: 50%; background: #e0e7ff; display: flex; align-items: center; justify-content: center; color: #4338ca; margin-bottom: 20px;">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </div>
                            <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.5rem; color: #0f172a; margin-bottom: 8px;">No Connected Study Partners</h2>
                            <p style="color: #64748b; font-size: 0.95rem; max-width: 320px; line-height: 1.5; margin: 0 0 20px 0;">
                                Invite other registered students from the directory on the left. Once they accept your invite, you'll be able to study together and talk here in real-time!
                            </p>
                        </div>
                    @endif

                </div>

            </div>

        </div><!-- /db-content -->
    </div><!-- /db-main -->

</div><!-- /db-shell -->

<script>
// Helper to escape HTML characters
function escapeHtml(text) {
    if (!text) return '';
    return text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

// Auto scroll chat to bottom
const chatContainer = document.getElementById('chat-messages-container');
if (chatContainer) {
    chatContainer.scrollTop = chatContainer.scrollHeight;
}

// Search filter logic
const searchInput = document.getElementById('db-search');
if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('.peer-item').forEach(function(item) {
            const name = item.querySelector('span').innerText.toLowerCase();
            if (name.includes(query)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    });
}

// AJAX Real-time Chat Submission
const chatForm = document.getElementById('chat-form');
if (chatForm) {
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const inputField = document.getElementById('chat-input-field');
        const msgText = inputField.value.trim();
        if (!msgText) return;

        const formData = new FormData(chatForm);

        // Optimistically clear input field
        inputField.value = '';

        fetch(chatForm.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Remove placeholder if present
                const placeholder = document.getElementById('no-messages-placeholder');
                if (placeholder) placeholder.remove();

                // Append sent message to chat container
                const msgHtml = `
                    <div style="display: flex; gap: 12px; max-width: 80%; align-self: flex-end; justify-content: flex-end;">
                        <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-end;">
                            <span style="font-size: 0.7rem; color: #94a3b8;">Just now</span>
                            <div style="background: #4f46e5; padding: 10px 16px; border-radius: 16px; border-bottom-right-radius: 4px; color: #ffffff; font-size: 0.92rem; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15); line-height: 1.4;">
                                ${escapeHtml(msgText)}
                            </div>
                        </div>
                        <img src="${data.avatar}" style="border-radius: 50%; align-self: flex-end; width: 32px; height: 32px;" alt="You">
                    </div>
                `;
                chatContainer.insertAdjacentHTML('beforeend', msgHtml);
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        })
        .catch(err => {
            console.error('Failed to send message:', err);
        });
    });
}
// Real-time WebSockets with Laravel Echo
function initEcho() {
    console.log('Initializing Laravel Echo listener...');
    const currentUserId = "{{ auth()->id() }}";
    window.Echo.private(`chat.${currentUserId}`)
        .listen('.MessageSent', (e) => {
            console.log('Received real-time message:', e);
            
            const activeFriendId = "{{ $activeFriend ? $activeFriend->id : '' }}";
            // Check if the incoming message is from the active friend we are chatting with
            if (e.sender_id === activeFriendId) {
                // Remove placeholder if present
                const placeholder = document.getElementById('no-messages-placeholder');
                if (placeholder) {
                    placeholder.remove();
                }

                // Append the incoming message from the friend
                const receivedHtml = `
                    <div style="display: flex; gap: 12px; max-width: 80%;">
                        <img src="${e.avatar}" style="border-radius: 50%; align-self: flex-end; width: 32px; height: 32px;" alt="${e.sender_name}">
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <span style="font-size: 0.7rem; color: #94a3b8;">${e.created_at_diff}</span>
                            <div style="background: #f1f5f9; padding: 10px 16px; border-radius: 16px; border-bottom-left-radius: 4px; color: #334155; font-size: 0.92rem; box-shadow: 0 2px 5px rgba(0,0,0,0.02); line-height: 1.4;">
                                ${escapeHtml(e.message)}
                            </div>
                        </div>
                    </div>
                `;

                if (chatContainer) {
                    chatContainer.insertAdjacentHTML('beforeend', receivedHtml);
                    chatContainer.scrollTop = chatContainer.scrollHeight;
                }
            } else {
                console.log('New message received from user ID:', e.sender_id);
                // Find chat button for this friend and highlight it
                const peerItems = document.querySelectorAll('.peer-item');
                peerItems.forEach(item => {
                    const chatBtn = item.querySelector('.chat-btn');
                    if (chatBtn && chatBtn.getAttribute('href').includes(`chat_with=${e.sender_id}`)) {
                        chatBtn.style.background = '#10b981';
                        chatBtn.style.color = '#fff';
                        chatBtn.innerText = 'New Msg!';
                    }
                });
            }
        });
}

if (window.Echo) {
    initEcho();
} else {
    window.addEventListener('EchoLoaded', initEcho);
}

</script>

</body>
</html>
