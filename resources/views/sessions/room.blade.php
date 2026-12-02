<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $session->title }} — Live Class</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <style>
        body { background:#0f172a; color:#fff; margin:0; font-family:sans-serif; }
        #videos { display:flex; flex-wrap:wrap; gap:12px; padding:16px; justify-content:center; }
        .video-box { position:relative; background:#1e293b; border-radius:12px; overflow:hidden; }
        .video-box video { width:100%; height:100%; object-fit:cover; display:block; }
        .video-box .label { position:absolute; bottom:8px; left:10px; background:rgba(0,0,0,.6); padding:2px 8px; border-radius:20px; font-size:12px; }
        #localBox { width:280px; height:200px; }
        .remote-box { width:480px; height:340px; }
        #controls { position:fixed; bottom:0; left:0; right:0; background:rgba(15,23,42,.95); padding:16px; display:flex; justify-content:center; gap:12px; }
        .ctrl-btn { border:none; border-radius:50%; width:52px; height:52px; font-size:20px; cursor:pointer; }
        #sessionInfo { background:#1e293b; padding:12px 20px; display:flex; align-items:center; justify-content:space-between; }
        #timer { font-size:14px; color:#94a3b8; }
        #liveTag { background:#ef4444; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:bold; animation:pulse 1.5s infinite; }
        #statusBar { text-align:center; padding:6px; font-size:12px; color:#94a3b8; background:#0f172a; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
    </style>
</head>
<body>

<div id="sessionInfo">
    <div class="d-flex align-items-center gap-3">
        <span id="liveTag">🔴 LIVE</span>
        <div>
            <div class="fw-bold">{{ $session->title }}</div>
            <div style="font-size:12px;color:#94a3b8;">{{ $session->assignment->request->student->name }} · {{ $session->assignment->request->subject }}</div>
        </div>
    </div>
    <div class="d-flex align-items-center gap-3">
        @if(!$session->isLive())
        <span class="badge text-bg-warning">Waiting for teacher</span>
        @endif
        <span id="timer">00:00</span>
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light">← Dashboard</a>
    </div>
</div>

<div id="statusBar">Connecting…</div>

<div id="videos">
    <div class="video-box" id="localBox">
        <video id="myVideo" autoplay muted playsinline></video>
        <div class="label">{{ auth()->user()->name }} (You)</div>
    </div>
</div>

<div id="controls">
    <button class="ctrl-btn" id="btnMic"    style="background:#334155;">🎤</button>
    <button class="ctrl-btn" id="btnCam"    style="background:#334155;">📷</button>
    <button class="ctrl-btn" id="btnScreen" style="background:#334155;">🖥️</button>
    @if($isTeacher)
    <form method="POST" action="{{ route('teacher.sessions.complete', $session) }}" class="d-inline">
        @csrf
        <button type="submit" class="ctrl-btn" style="background:#16a34a;" title="End Session">✅</button>
    </form>
    @endif
    <form method="POST" action="{{ route('sessions.leave', $session) }}" class="d-inline">
        @csrf
        <button type="submit" class="ctrl-btn" style="background:#dc2626;" title="Leave">📵</button>
    </form>
</div>

<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.getRegistrations().then(regs => regs.forEach(r => r.unregister()));
}

const MY_ID      = @json(auth()->id());
const MY_NAME    = @json(auth()->user()->name);
const CSRF       = document.querySelector('meta[name="csrf-token"]').content;
const joinUrl    = @json(route('room.signal.join',    $session->webrtc_room_id));
const membersUrl = @json(route('room.signal.members', $session->webrtc_room_id));
const pingUrl    = @json(route('room.signal.ping',    $session->webrtc_room_id));
const signalUrl  = @json(route('room.signal.signal',  $session->webrtc_room_id));
const pollUrl    = @json(route('room.signal.poll',    $session->webrtc_room_id));
const leaveUrl   = @json(route('room.signal.leave',   $session->webrtc_room_id));

const serverStartedAt = {{ $session->started_at ? $session->started_at->timestamp : 'null' }};
let seconds = serverStartedAt ? Math.floor(Date.now()/1000) - serverStartedAt : 0;
setInterval(() => {
    seconds++;
    document.getElementById('timer').textContent =
        String(Math.floor(seconds/60)).padStart(2,'0') + ':' + String(seconds%60).padStart(2,'0');
}, 1000);

const ICE_SERVERS = {
    iceServers: [
        { urls: 'stun:stun.l.google.com:19302' },
        { urls: 'stun:stun1.l.google.com:19302' },
    ]
};

let localStream = null;
let micOn = true, camOn = true;
const peers  = {};  // userId -> { pc, name }
const iceBuf = {};  // userId -> [candidates]

const post = (url, body) => fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
    body: JSON.stringify(body),
});

function cleanSdp(desc) {
    return {
        type: desc.type,
        sdp: desc.sdp.split('\r\n').filter(l => !/^a=ssrc:/.test(l)).join('\r\n')
    };
}

function status(msg) { document.getElementById('statusBar').textContent = msg; }

function getOrCreateBox(userId, name) {
    const id = 'rv-' + userId;
    let box = document.getElementById(id);
    if (!box) {
        box = document.createElement('div');
        box.className = 'video-box remote-box';
        box.id = id;
        box.innerHTML = `<video autoplay playsinline></video><div class="label">${name}</div>`;
        document.getElementById('videos').appendChild(box);
    }
    return box;
}

function removeBox(userId) { document.getElementById('rv-' + userId)?.remove(); }

function createPC(userId, name) {
    if (peers[userId]) { peers[userId].pc.close(); removeBox(userId); }

    const pc = new RTCPeerConnection(ICE_SERVERS);
    peers[userId] = { pc, name };
    iceBuf[userId] = [];

    if (localStream) localStream.getTracks().forEach(t => pc.addTrack(t, localStream));

    pc.ontrack = e => {
        console.log('ontrack from', userId, e.streams);
        const box = getOrCreateBox(userId, name);
        const vid = box.querySelector('video');
        if (e.streams[0] && vid.srcObject !== e.streams[0]) vid.srcObject = e.streams[0];
    };

    pc.onicecandidate = e => {
        if (e.candidate) iceBuf[userId].push(e.candidate.toJSON());
    };

    pc.onconnectionstatechange = () => {
        if (['failed', 'disconnected', 'closed'].includes(pc.connectionState)) {
            removeBox(userId);
            delete peers[userId];
            knownMembers.delete(userId);
            offeredTo.delete(userId);
        }
    };

    return pc;
}

async function flushIce() {
    for (const [uid, candidates] of Object.entries(iceBuf)) {
        if (!candidates.length) continue;
        iceBuf[uid] = [];
        await post(signalUrl, { to: parseInt(uid), data: { type: 'ice', candidates } });
    }
}

// Higher ID always offers — prevents glare
async function makeOffer(userId, name) {
    const pc    = createPC(userId, name);
    const offer = await pc.createOffer();
    await pc.setLocalDescription(offer);
    await post(signalUrl, { to: userId, data: { type: 'offer', sdp: cleanSdp(pc.localDescription) } });
}

async function handleSignal(from, fromName, data) {
    if (data.type === 'hello') {
        // Lower-ID peer already in room is announcing itself to us.
        // If we have the higher ID and haven't offered yet, offer now.
        if (MY_ID > from && !offeredTo.has(from)) {
            offeredTo.add(from);
            knownMembers.add(from);
            await makeOffer(from, fromName);
        }
        return;
    }

    if (data.type === 'offer') {
        const existing = peers[from];

        // Glare: we already sent an offer to this peer.
        // Higher ID wins — lower ID rolls back and answers instead.
        if (existing && existing.pc.signalingState === 'have-local-offer') {
            if (MY_ID > from) {
                // We win — ignore their offer; they will receive our offer and answer
                return;
            }
            // We lose — close our offer and answer theirs
            existing.pc.close();
            delete peers[from];
            iceBuf[from] = [];
        }

        offeredTo.add(from);
        knownMembers.add(from);
        const pc = createPC(from, fromName);
        await pc.setRemoteDescription(new RTCSessionDescription(data.sdp));
        const answer = await pc.createAnswer();
        await pc.setLocalDescription(answer);
        await post(signalUrl, { to: from, data: { type: 'answer', sdp: cleanSdp(pc.localDescription) } });

    } else if (data.type === 'answer') {
        const p = peers[from];
        if (p && p.pc.signalingState === 'have-local-offer') {
            await p.pc.setRemoteDescription(new RTCSessionDescription(data.sdp));
        }

    } else if (data.type === 'ice') {
        const p = peers[from];
        if (!p) return;
        const list = data.candidates || (data.candidate ? [data.candidate] : []);
        for (const c of list) {
            try { await p.pc.addIceCandidate(new RTCIceCandidate(c)); } catch {}
        }
    }
}

async function pollSignals() {
    try {
        const res = await fetch(pollUrl);
        if (!res.ok) return;
        const msgs = await res.json();
        for (const msg of msgs) await handleSignal(msg.from, msg.from_name, msg.data);
    } catch(e) { console.error('pollSignals', e.message); }
}

const knownMembers = new Set();
const offeredTo    = new Set();

async function pollMembers() {
    try {
        const res = await fetch(membersUrl);
        if (!res.ok) return;
        const members = await res.json();

        for (const m of members) {
            knownMembers.add(m.user_id);

            if (!offeredTo.has(m.user_id)) {
                if (MY_ID > m.user_id) {
                    // I have higher ID — I offer
                    offeredTo.add(m.user_id);
                    await makeOffer(m.user_id, m.name);
                } else {
                    // I have lower ID — send hello so the higher-ID peer knows to offer me
                    offeredTo.add(m.user_id); // prevent repeated hellos
                    await post(signalUrl, { to: m.user_id, data: { type: 'hello', name: MY_NAME } });
                }
            }
        }

        const activeIds = new Set(members.map(m => m.user_id));
        for (const uid of [...knownMembers]) {
            if (!activeIds.has(uid)) {
                knownMembers.delete(uid);
                offeredTo.delete(uid);
                if (peers[uid]) { peers[uid].pc.close(); delete peers[uid]; }
                removeBox(uid);
            }
        }

        const count = members.length;
        status(count === 0 ? 'Connected — waiting for others…' : `Connected — ${count + 1} participants in room`);
    } catch(e) { console.error('pollMembers', e.message); }
}

async function boot() {
    try {
        localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
    } catch {
        try { localStream = await navigator.mediaDevices.getUserMedia({ audio: true }); } catch {}
    }
    if (localStream) document.getElementById('myVideo').srcObject = localStream;

    try {
        const joinRes  = await post(joinUrl, {});
        const joinBody = await joinRes.json();
        if (!joinRes.ok) { status('Join failed: ' + joinRes.status); return; }
    } catch(e) { status('Join error: ' + e.message); return; }

    status('Connected — waiting for others…');

    setTimeout(pollMembers, 300);
    setTimeout(pollSignals,  600);
    setTimeout(pollMembers, 1500);
    setTimeout(pollSignals, 2000);

    setInterval(flushIce,    1500);
    setInterval(pollSignals, 2000);
    setInterval(pollMembers, 4000);
    setInterval(() => post(pingUrl, {}), 10000);
}

window.addEventListener('beforeunload', () => post(leaveUrl, {}));
boot();

document.getElementById('btnMic').addEventListener('click', () => {
    micOn = !micOn;
    localStream?.getAudioTracks().forEach(t => t.enabled = micOn);
    document.getElementById('btnMic').textContent = micOn ? '🎤' : '🔇';
});

document.getElementById('btnCam').addEventListener('click', () => {
    camOn = !camOn;
    localStream?.getVideoTracks().forEach(t => t.enabled = camOn);
    document.getElementById('btnCam').textContent = camOn ? '📷' : '🚫';
});

document.getElementById('btnScreen').addEventListener('click', async () => {
    try {
        const screen = await navigator.mediaDevices.getDisplayMedia({ video: true });
        const track  = screen.getVideoTracks()[0];
        document.getElementById('myVideo').srcObject = screen;
        document.getElementById('btnScreen').textContent = '🛑';
        Object.values(peers).forEach(({ pc }) => {
            const sender = pc.getSenders().find(s => s.track?.kind === 'video');
            if (sender) sender.replaceTrack(track);
        });
        track.onended = () => {
            const cam = localStream?.getVideoTracks()[0];
            document.getElementById('myVideo').srcObject = localStream;
            document.getElementById('btnScreen').textContent = '🖥️';
            Object.values(peers).forEach(({ pc }) => {
                const sender = pc.getSenders().find(s => s.track?.kind === 'video');
                if (sender && cam) sender.replaceTrack(cam);
            });
        };
    } catch {}
});
</script>
</body>
</html>
