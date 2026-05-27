<?php
/*

@if(auth()->guard('employee')->check())
    @include('layouts.employee.header')
@elseif(auth()->guard('client')->check())
    @include('layouts.header')
@endif

<div class="container-fluid">
  <div class="row" x-data="Messenger()">
    <!-- Left: Contacts -->
    <div class="col-12 col-md-4 col-lg-3 border-end" style="height: calc(100vh - 140px); overflow:auto;">
      <div class="p-3">
        <input class="form-control" placeholder="Search..." x-model="q">
      </div>
      <ul class="list-group list-group-flush">
        <template x-for="c in filteredContacts()" :key="c.id">
          <li class="list-group-item list-group-item-action"
              :class="{'active': selected && selected.id===c.id}"
              @click="openChat(c)">
            <div class="fw-semibold" x-text="c.name"></div>
            <div class="small text-muted" x-text="c.email"></div>
          </li>
        </template>
      </ul>
    </div>

    <!-- Center: Messages -->
    <div class="col-12 col-md-8 col-lg-6 d-flex flex-column" style="height: calc(100vh - 140px);">
      <div class="bg-dark text-white text-center py-2" x-show="!ready">
        Please add pusher settings for using messenger.
      </div>

      <div class="flex-grow-1 p-3" style="overflow:auto; background:#f7f9fc;" id="chatScroll">
        <template x-if="!conversationId">
          <div class="text-center text-muted mt-5">Please select a chat to start messaging</div>
        </template>

        <template x-for="m in messages" :key="m.id">
          <div class="mb-2 d-flex" :class="{'justify-content-end': isMine(m)}">
            <div class="p-2 rounded-3"
                 :class="isMine(m) ? 'bg-primary text-white' : 'bg-white border'">
              <div class="small" x-text="m.body"></div>
              <div class="text-end small opacity-75" x-text="formatTime(m.created_at)"></div>
            </div>
          </div>
        </template>
      </div>

      <form class="p-3 border-top" @submit.prevent="send()">
        <div class="input-group">
          <input type="text" class="form-control" placeholder="Type a message..."
                 x-model="draft" :disabled="!conversationId">
          <button class="btn btn-primary" :disabled="!draft || !conversationId">Send</button>
        </div>
      </form>
    </div>

    <!-- Right: Profile Pane (optional) -->
    <div class="d-none d-lg-block col-lg-3 border-start">
      <div class="p-4">
        <div class="display-6">Messenger</div>
        <div class="mt-4">
          <div class="fw-semibold">You</div>
          <div class="text-muted">
            {{ get_class($actor) === App\Models\Employee::class ? 'Employee' : 'Client' }}:
            {{ $actor->name }}
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Alpine + Axios + Echo --}}
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function Messenger() {
  return {
    q: '',
    contacts: @json($contacts),
    selected: null,
    conversationId: null,
    messages: [],
    draft: '',
    ready: {{ env('PUSHER_APP_KEY') ? 'true' : 'false' }},

    filteredContacts(){
      const q = this.q.toLowerCase();
      return this.contacts.filter(c => !q || c.name.toLowerCase().includes(q) || (c.email||'').toLowerCase().includes(q));
    },

    async openChat(c){
      this.selected = c;
      // decide the opposite type from current actor
      const target_type = `{{ get_class($actor) === App\Models\Employee::class ? 'client' : 'employee' }}`;
      const res = await axios.post(`{{ route('messenger.open') }}`, { target_type, target_id: c.id });
      this.conversationId = res.data.conversation_id;
      this.messages = res.data.messages;
      this.scrollDown();
      this.listenChannel();
    },

    async send(){
      if (!this.draft || !this.conversationId) return;
      const res = await axios.post(`{{ route('messenger.send') }}`, {
        conversation_id: this.conversationId,
        body: this.draft
      });
      this.messages.push(res.data.message); // echo back own message
      this.draft = '';
      this.scrollDown();
    },

    isMine(m){
      // naive check: yours if sender name equals logged actor name
      return m.sender && m.sender.name === `{{ addslashes($actor->name) }}`;
    },

    formatTime(ts){
      try { return new Date(ts).toLocaleString(); } catch { return ts; }
    },

    listenChannel(){
      if (!window.Echo || !this.conversationId) return;
      window.Echo.private('conversations.' + this.conversationId)
        .stopListening('.MessageSent') // prevent double listeners when switching
        .listen('.MessageSent', (e) => {
          // If message came from the other side, push it
          if (!this.messages.find(x => x.id === e.id)) {
            this.messages.push({
              id: e.id,
              body: e.body,
              created_at: e.created_at,
              sender: e.sender
            });
            this.scrollDown();
          }
        });
    },

    scrollDown(){
      setTimeout(() => {
        const el = document.getElementById('chatScroll');
        if (el) el.scrollTop = el.scrollHeight;
      }, 50);
    },
  }
}
</script>
*/
?>



{{-- headers per portal --}}
@if(auth()->guard('employee')->check())
    @include('layouts.employee.header')
@elseif(auth()->guard('client')->check())
    @include('layouts.header')
@endif

@php
    /** @var \App\Models\Employee|\App\Models\Client $actor */
    $isEmployee  = auth('employee')->check();
    $OPEN_URL    = $isEmployee ? route('employee.messenger.open') : route('client.messenger.open');
    $SEND_URL    = $isEmployee ? route('employee.messenger.send') : route('client.messenger.send');
    $TARGET_TYPE = $isEmployee ? 'client' : 'employee';
@endphp

{{-- CSRF for Axios --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid">
  <div class="row" x-data="Messenger()">
    {{-- Left pane: contacts --}}
    <div class="col-12 col-md-4 col-lg-3 border-end" style="height: calc(100vh - 140px); overflow:auto;">
        <div class="p-3">
            <input class="form-control" placeholder="Search..." x-model="q">
        </div>
        <ul class="list-group list-group-flush">
            <template x-for="c in filteredContacts()" :key="c.id">
              <li class="list-group-item list-group-item-action"
                  :class="{'active': selected && selected.id===c.id}"
                  @click="openChat(c)">
                <div class="fw-semibold" x-text="c.name"></div>
                <div class="small text-muted" x-text="c.email"></div>
              </li>
            </template>
        </ul>
    </div>

    {{-- Center pane: messages --}}
    <div class="col-12 col-md-8 col-lg-6 d-flex flex-column" style="height: calc(100vh - 140px);">
      <div class="bg-dark text-white text-center py-2" x-show="!ready">
        Please add pusher settings for using messenger.
      </div>

      <div class="flex-grow-1 p-3" style="overflow:auto; background:#f7f9fc;" id="chatScroll">
        <template x-if="!conversationId">
          <div class="text-center text-muted mt-5">Please select a chat to start messaging</div>
        </template>

        <template x-for="m in messages" :key="m.id">
          <div class="mb-2 d-flex" :class="{'justify-content-end': isMine(m)}">
            <div class="p-2 rounded-3" :class="isMine(m) ? 'bg-primary text-white' : 'bg-white border'">
              <div class="small" x-text="m.body"></div>
              <div class="text-end small opacity-75" x-text="formatTime(m.created_at)"></div>
            </div>
          </div>
        </template>
      </div>

      <form class="p-3 border-top" @submit.prevent="send()">
        <div class="input-group">
          <input type="text" class="form-control" placeholder="Type a message..."
                 x-model="draft" :disabled="!conversationId">
          <button class="btn btn-primary" :disabled="!draft || !conversationId">Send</button>
        </div>
      </form>
    </div>

    {{-- Right pane: info --}}
    <div class="d-none d-lg-block col-lg-3 border-start">
      <div class="p-4">
        <div class="display-6">Messenger</div>
        <div class="mt-4">
          <div class="fw-semibold">You</div>
          <div class="text-muted">
            {{ get_class($actor) === App\Models\Employee::class ? 'Employee' : 'Client' }}:
            {{ $actor->name }}
          </div>
        </div>
      </div>
    </div>
    
    <button id="enableNotiBtn" class="btn btn-outline-secondary btn-sm" style="display:none;">
      Enable notifications
    </button>
    <audio id="msgSound" preload="auto">
      <?php /* <source src="https://assets.mixkit.co/active_storage/sfx/2563/2563-preview.mp3" type="audio/mpeg"> */ ?>
      <source src="{{ asset('public/assets/audio/business_sms_tone.mp3') }}" type="audio/mpeg">
      
    </audio>


  </div>
</div>

{{-- Alpine + Axios + Echo --}}
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script>
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common['X-CSRF-TOKEN'] =
  document.querySelector('meta[name="csrf-token"]').getAttribute('content');
</script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
const OPEN_URL    = @json($OPEN_URL);
const SEND_URL    = @json($SEND_URL);
const TARGET_TYPE = @json($TARGET_TYPE);

function Messenger() {
  return {
    q: '',
    contacts: @json($contacts),
    selected: null,
    conversationId: null,
    messages: [],
    draft: '',
    currentChannel: null,   // <— keep the active Echo channel
    ready: {{ env('PUSHER_APP_KEY') ? 'true' : 'false' }},

    filteredContacts(){
      const q = this.q.toLowerCase();
      return this.contacts.filter(c => !q || c.name.toLowerCase().includes(q) || (c.email||'').toLowerCase().includes(q));
    },

    async openChat(c){
      this.selected = c;

      // LEAVE previous channel cleanly (prevents stacked listeners)
      if (this.currentChannel) {
        try {
          const name = this.currentChannel.name || ('private-conversations.' + this.conversationId);
          this.currentChannel.stopListening('.MessageSent');
          // Echo.leave() expects the actual channel name (private-…)
          window.Echo.leave(name);
        } catch(e) { /* ignore */ }
        this.currentChannel = null;
      }

      // reset UI state before loading new history
      this.conversationId = null;
      this.messages = [];

      // load (or create) the conversation + history
      const res = await axios.post(OPEN_URL, { target_type: TARGET_TYPE, target_id: c.id });
      this.conversationId = res.data.conversation_id;
      this.messages = Array.isArray(res.data.messages) ? res.data.messages : [];
      console.log('Opened conversation', this.conversationId);

      this.scrollDown();
      this.listenChannel(); // subscribe for realtime
    },

    async send(){
      if (!this.draft || !this.conversationId) return;
      const res = await axios.post(SEND_URL, {
        conversation_id: this.conversationId,
        body: this.draft
      });
      // push own message (broadcast uses toOthers())
      this.pushUnique(res.data.message);
      this.draft = '';
      this.scrollDown();
    },

    // subscribe to pusher channel and handle events once
    /*
    listenChannel(){
      if (!window.Echo || !this.conversationId) return;

      const channelName = 'conversations.' + this.conversationId;
      // subscribe and keep the reference so we can leave later
      this.currentChannel = window.Echo.private(channelName)
        .stopListening('.MessageSent') // make sure we don't duplicate within same instance
        .listen('.MessageSent', (e) => {
          // de-dupe in case of reconnects
          this.pushUnique({
            id: e.id,
            body: e.body,
            created_at: e.created_at,
            sender: e.sender
          });
          this.scrollDown();
        });

      // (optional) debug connection state
      try {
        const state = window.Echo.connector?.pusher?.connection?.state;
        console.log('Echo state:', state);
      } catch (_) {}
    },
    */
    
    listenChannel(){
      if (!window.Echo || !this.conversationId) return;
    
      const channelName = 'conversations.' + this.conversationId;
    
      this.currentChannel = window.Echo.private(channelName)
        .stopListening('.MessageSent')
        .listen('.MessageSent', (e) => {
          // normalize payload
          const msg = {
            id: e?.id ?? Date.now(),
            body: e?.body ?? '',
            created_at: e?.created_at ?? new Date().toISOString(),
            sender: e?.sender ?? null
          };
    
          // update UI
          this.pushUnique(msg);
          this.scrollDown();
    
          // --- NOTIFY (only if message is from the other side) ---
          const myName = "{{ addslashes($actor->name) }}";
          const fromMe = (msg.sender && msg.sender.name === myName);
    
          // show only when tab is in background; remove this check if you want always
          if (!fromMe && document.visibilityState === 'hidden') {
            Notifier.notify({
              title: (msg.sender?.name || 'New message'),
              body:  msg.body ? (msg.body.length > 120 ? msg.body.slice(0,120)+'…' : msg.body) : 'New message',
              // IMPORTANT: don't prefix with 'public/' for Laravel asset()
              icon: "{{ asset('assets/images/logo-sm.png') }}",
              onClick: function () {
                const el = document.getElementById('chatScroll');
                if (el) el.scrollTop = el.scrollHeight;
              }
            });
          }
        });
    
      try {
        console.log('Echo state:', window.Echo.connector?.pusher?.connection?.state);
      } catch(_) {}
    },

    
    // helper: add message if not already present
    pushUnique(m){
      if (!m || !m.id) return;
      if (!this.messages.find(x => x.id === m.id)) {
        this.messages.push(m);
      }
    },

    isMine(m){
      return m?.sender?.name === `{{ addslashes($actor->name) }}`;
    },

    formatTime(ts){
      try { return new Date(ts).toLocaleString(); } catch { return ts; }
    },

    scrollDown(){
      setTimeout(() => {
        const el = document.getElementById('chatScroll');
        if (el) el.scrollTop = el.scrollHeight;
      }, 50);
    },
  }
}
</script>





<meta name="csrf-token" content="{{ csrf_token() }}">

<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
<script>
  window.Pusher = Pusher;
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '968d175f0b1f0b3a5591',
    cluster: 'ap2',
    forceTLS: true,
    authEndpoint: '{{ url('/broadcasting/auth') }}', // -> /newportal/broadcasting/auth
    withCredentials: true, // send session cookie
    auth: {
      headers: {
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest'
      }
    }
  });
</script>
















<script>
  // ---- Notification helpers ----
  const Notifier = (() => {
    const btn = document.getElementById('enableNotiBtn');
    const ping = document.getElementById('msgSound');
    let blinkTimer = null, originalTitle = document.title;

    function canNotify() {
      return 'Notification' in window;
    }

    function showEnableIfNeeded() {
      if (!canNotify()) return;
      if (Notification.permission === 'default') {
        btn && (btn.style.display = 'inline-block');
      }
    }

    async function requestPermission() {
      try {
        const res = await Notification.requestPermission();
        if (res === 'granted') btn && (btn.style.display = 'none');
      } catch (e) {}
    }

    function focusOrOpen() {
      if (document.visibilityState === 'hidden') {
        window.focus();
      }
    }

    function blinkTitleStart(text) {
      if (blinkTimer) return;
      let flag = false;
      blinkTimer = setInterval(() => {
        document.title = flag ? text : originalTitle;
        flag = !flag;
      }, 800);
    }
    function blinkTitleStop() {
      if (blinkTimer) {
        clearInterval(blinkTimer);
        blinkTimer = null;
        document.title = originalTitle;
      }
    }

    // stop blinking when tab gains focus
    window.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'visible') blinkTitleStop();
    });

    function playSound() {
      try { ping && ping.play().catch(()=>{}); } catch(e) {}
    }

    function notify({title, body, icon, onClick}) {
      // only notify if tab is hidden
      if (document.visibilityState === 'visible') return;

      if (canNotify() && Notification.permission === 'granted') {
        const n = new Notification(title, { body, icon });
        n.onclick = () => { window.focus(); onClick && onClick(); n.close(); };
        playSound();
      } else {
        // fallback: title blink + sound
        blinkTitleStart(`🔔 ${title}`);
        playSound();
      }
    }

    btn && btn.addEventListener('click', requestPermission);
    showEnableIfNeeded();

    return { notify, requestPermission, showEnableIfNeeded, blinkTitleStop };
  })();
</script>

<script>
  // ask once after 2s
  setTimeout(() => {
    if ('Notification' in window && Notification.permission === 'default') {
      Notifier.requestPermission();
    }
  }, 2000);
</script>
