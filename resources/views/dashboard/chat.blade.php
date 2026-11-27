@extends('layouts.app')
@section('title', 'Chat')

@section('page-content')
@php
$contacts = [
    ['id'=>1,'name'=>'Pak Budi (Pemilik)','role'=>'Pemilik Kos','last'=>'Baik, kamar sudah siap besok ya','time'=>'10:32','unread'=>2,'online'=>true,'color'=>'#1d4ed8','initials'=>'PB',
     'messages'=>[
        ['from'=>'them','text'=>'Halo, apakah kamar nomor 5 masih tersedia?','time'=>'10:00'],
        ['from'=>'me','text'=>'Halo Pak! Masih tersedia kok 😊','time'=>'10:05'],
        ['from'=>'them','text'=>'Bagus, bisa saya lihat besok pagi?','time'=>'10:20'],
        ['from'=>'me','text'=>'Bisa, jam 9 pagi ya Pak','time'=>'10:25'],
        ['from'=>'them','text'=>'Baik, kamar sudah siap besok ya','time'=>'10:32'],
     ]
    ],
    ['id'=>2,'name'=>'Siti Rahayu','role'=>'Penghuni','last'=>'Makasih infonya kak!','time'=>'09:15','unread'=>0,'online'=>true,'color'=>'#7c3aed','initials'=>'SR',
     'messages'=>[
        ['from'=>'them','text'=>'Kak, WiFi di kamar 3 lemot banget nih','time'=>'08:50'],
        ['from'=>'me','text'=>'Noted, nanti aku lapor ke pemilik ya','time'=>'09:00'],
        ['from'=>'them','text'=>'Makasih infonya kak!','time'=>'09:15'],
     ]
    ],
    ['id'=>3,'name'=>'Budi Santoso','role'=>'Penghuni','last'=>'Ok siap kak 👍','time'=>'Kemarin','unread'=>1,'online'=>false,'color'=>'#059669','initials'=>'BS',
     'messages'=>[
        ['from'=>'me','text'=>'Hei Budi, jangan lupa bayar sewa bulan ini ya','time'=>'Kemarin 14:00'],
        ['from'=>'them','text'=>'Ok siap kak 👍','time'=>'Kemarin 14:30'],
     ]
    ],
    ['id'=>4,'name'=>'Bu Ani (Admin)','role'=>'Admin','last'=>'Sudah kami proses, mohon tunggu','time'=>'Sen','unread'=>0,'online'=>false,'color'=>'#dc2626','initials'=>'BA',
     'messages'=>[
        ['from'=>'me','text'=>'Bu, ada pertanyaan soal kontrak sewa','time'=>'Sen 09:00'],
        ['from'=>'them','text'=>'Sudah kami proses, mohon tunggu','time'=>'Sen 10:00'],
     ]
    ],
];
@endphp

<div class="ks-content">

    {{-- ══ HEADER ══ --}}
    <div class="ks-header" style="padding:3rem 1.5rem 2.5rem;">
        <div class="ks-header-deco"></div>
        <p style="color:#93c5fd;font-size:0.78rem;font-weight:600;letter-spacing:0.08em;margin:0 0 4px;position:relative;z-index:2;">PESAN</p>
        <h1 style="color:#fff;font-size:1.5rem;font-weight:800;margin:0;position:relative;z-index:2;">Chat</h1>
    </div>

    <div class="ks-page-body">
        {{-- Search bar --}}
        <div style="position:relative;margin-bottom:1rem;">
            <span style="position:absolute;left:0.9rem;top:50%;transform:translateY(-50%);color:#94a3b8;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <input type="text" placeholder="Cari percakapan..." style="width:100%;height:46px;border:2px solid #e2e8f0;border-radius:14px;padding:0 1rem 0 2.8rem;font-size:0.875rem;outline:none;background:#fff;font-family:inherit;" oninput="filterChats(this.value)"/>
        </div>

        {{-- Chat list --}}
        <div id="chatList">
            @foreach($contacts as $c)
            <div class="ks-chat-item" id="chatItem{{ $c['id'] }}" onclick="openChat({{ $c['id'] }})">
                <div class="ks-avatar" style="background:{{ $c['color'] }};">
                    {{ $c['initials'] }}
                    @if($c['online'])<div class="ks-online-dot"></div>@endif
                </div>
                <div class="ks-chat-meta">
                    <div style="display:flex;align-items:center;gap:0.4rem;margin-bottom:2px;">
                        <p class="ks-chat-name">{{ $c['name'] }}</p>
                        @if($c['online'])<span style="font-size:0.65rem;color:#22c55e;font-weight:600;">• Online</span>@endif
                    </div>
                    <p class="ks-chat-preview">{{ $c['last'] }}</p>
                </div>
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:0.3rem;">
                    <span class="ks-chat-time">{{ $c['time'] }}</span>
                    @if($c['unread'] > 0)
                    <span class="ks-unread-badge">{{ $c['unread'] }}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>{{-- /ks-content --}}

{{-- ══ CHAT ROOM (slide up) ══ --}}
<div class="ks-chatroom" id="chatRoom">
    <div class="ks-chatroom-header">
        <button class="ks-chatroom-back" onclick="closeChat()">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="15,18 9,12 15,6"/></svg>
        </button>
        <div class="ks-avatar" id="roomAvatar" style="width:38px;height:38px;font-size:0.85rem;background:#1d4ed8;position:relative;">--
            <div class="ks-online-dot" id="roomOnlineDot" style="display:none;"></div>
        </div>
        <div>
            <p id="roomName" style="color:#fff;font-size:0.95rem;font-weight:700;margin:0;"></p>
            <p id="roomStatus" style="color:#bfdbfe;font-size:0.72rem;margin:0;"></p>
        </div>
    </div>

    <div class="ks-msgs" id="msgArea"></div>

    <div class="ks-msg-input-bar">
        <input type="text" class="ks-msg-input" id="msgInput" placeholder="Ketik pesan..." onkeydown="if(event.key==='Enter') sendMsg()"/>
        <button class="ks-send-btn" onclick="sendMsg()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22,2 15,22 11,13 2,9"/></svg>
        </button>
    </div>
</div>

<script>
var contacts = @json($contacts);
var openId = null;
var chatData = {};
contacts.forEach(c => { chatData[c.id] = [...c.messages]; });

function openChat(id) {
    openId = id;
    var c = contacts.find(x => x.id === id);
    document.getElementById('roomName').textContent = c.name;
    document.getElementById('roomAvatar').childNodes[0].textContent = c.initials;
    document.getElementById('roomAvatar').style.background = c.color;
    document.getElementById('roomStatus').textContent = c.online ? '🟢 Online' : '⚫ Offline';
    document.getElementById('roomOnlineDot').style.display = c.online ? 'block' : 'none';
    renderMsgs(id);
    document.getElementById('chatRoom').classList.add('open');
    // mark as read
    c.unread = 0;
    document.getElementById('chatItem' + id).querySelector('.ks-unread-badge') &&
        (document.getElementById('chatItem' + id).querySelector('.ks-unread-badge').style.display = 'none');
}

function closeChat() {
    document.getElementById('chatRoom').classList.remove('open');
    openId = null;
}

function renderMsgs(id) {
    var area = document.getElementById('msgArea');
    area.innerHTML = chatData[id].map(m =>
        `<div class="ks-msg ${m.from === 'me' ? 'me' : 'them'}">
            ${m.text}
            <span class="ks-msg-time">${m.time}</span>
        </div>`
    ).join('');
    setTimeout(() => { area.scrollTop = area.scrollHeight; }, 50);
}

function sendMsg() {
    var inp = document.getElementById('msgInput');
    var text = inp.value.trim();
    if (!text || !openId) return;
    var now = new Date();
    var t = now.getHours().toString().padStart(2,'0') + ':' + now.getMinutes().toString().padStart(2,'0');
    chatData[openId].push({ from:'me', text:text, time:t });
    inp.value = '';
    renderMsgs(openId);
    // fake reply after 1s
    setTimeout(() => {
        var replies = ['Oke, baik!', 'Siap, terima kasih 😊', 'Nanti saya cek ya', 'Noted 👍', 'Oke noted!'];
        chatData[openId].push({ from:'them', text: replies[Math.floor(Math.random()*replies.length)], time: t });
        renderMsgs(openId);
    }, 1200);
}

function filterChats(q) {
    q = q.toLowerCase();
    contacts.forEach(c => {
        var el = document.getElementById('chatItem' + c.id);
        el.style.display = (c.name.toLowerCase().includes(q) || c.last.toLowerCase().includes(q)) ? '' : 'none';
    });
}
</script>
@endsection
