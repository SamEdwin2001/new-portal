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
    <?php /* <div class="row" x-data="Messenger()"> */ ?>
    <div class="row" x-data="Messenger()" x-init="window.MessengerInstance = $data">
        

    {{-- Left pane: contacts --}}
    <div class="col-12 col-md-4 col-lg-3 border-end" style="height: calc(100vh - 140px); overflow:auto;">
        <div class="p-3">
            <input class="form-control" placeholder="Search..." x-model="q">
        </div>
        <ul class="list-group list-group-flush">
            <template x-for="c in filteredContacts()" :key="c.id">
                <?php
                /*
                <li class="list-group-item list-group-item-action"
                      :class="{'active': selected && selected.id===c.id}"
                      @click="openChat(c)">
                    <div class="fw-semibold" x-text="c.name"></div>
                    <div class="small text-muted" x-text="c.email"></div>
                </li>
                */
                ?>
                <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    :class="{'active': selected && selected.id===c.id}"
                    @click="openChat(c)">
                  <div>
                    <div class="fw-semibold" x-text="c.name"></div>
                    <div class="small text-muted" x-text="c.email"></div>
                  </div>
                  <span class="badge rounded-pill"
                        :class="c.unread_count>0 ? 'bg-danger' : 'bg-secondary'"
                        x-show="c.unread_count>0"
                        x-text="c.unread_count"></span>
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
        
        <?php
        /*
        <template x-for="m in messages" :key="m.id">
          <div class="mb-2 d-flex" :class="{'justify-content-end': isMine(m)}">
            <div class="p-2 rounded-3" :class="isMine(m) ? 'bg-primary text-white' : 'bg-white border'">
              <div class="small" x-text="m.body"></div>
              <div class="text-end small opacity-75" x-text="formatTime(m.created_at)"></div>
            </div>
          </div>
        </template>
        */
        ?>
        
        <template x-for="m in messages" :key="m.id">
          <div class="mb-2 d-flex" :class="{'justify-content-end': isMine(m)}">
            <div class="p-2 rounded-3" :class="isMine(m) ? 'bg-primary text-white' : 'bg-white border'">
              <div class="small" x-text="m.body"></div>
        
              <div class="d-flex gap-2 align-items-center justify-content-end small opacity-75">
                <span x-text="formatTime(m.created_at)"></span>
        
                <!-- ticks only on my messages -->
                <template x-if="isMine(m)">
                  <span :class="tickClass(m)" x-text="tickText(m)"></span>
                </template>
              </div>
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

<style>
  .tick          { font-weight: 700; }
  .tick.gray     { color: #ffffff; }   /* sent/delivered */
  .tick.green    { color: #00ff5e; }   /* read */
</style>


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
const ACK_URL  = @json($isEmployee ? route('employee.messenger.ack')  : route('client.messenger.ack'));
const READ_URL = @json($isEmployee ? route('employee.messenger.read') : route('client.messenger.read'));

const _ = {
  debounce(fn, wait){
    let t; return function(...args){
      clearTimeout(t); t = setTimeout(() => fn.apply(this, args), wait);
    };
  }
};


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
    
    tickText(m){
      // order matters: read > delivered > sent
      if (m?.read_at)       return '✓✓';
      if (m?.delivered_at)  return '✓✓';
      return '✓';
    },
    tickClass(m){
      if (m?.read_at)       return 'tick green';
      if (m?.delivered_at)  return 'tick gray';
      return 'tick gray';
    },
    findContactById(id){
      return this.contacts.find(x => Number(x.id) === Number(id));
    },
    bumpUnreadFor(senderId){
      const c = this.findContactById(senderId);
      if (c) c.unread_count = (Number(c.unread_count)||0) + 1;
    },
    zeroUnreadFor(contactId){
      const c = this.findContactById(contactId);
      if (c) c.unread_count = 0;
    },
    markThreadReadNow: _.debounce(async function(){
      if (!this.conversationId) return;
      try {
        await axios.post(READ_URL, { conversation_id: this.conversationId });
        // reset local unread for current chat
        if (this.selected) this.zeroUnreadFor(this.selected.id);
        // also flip local flags for visible others' messages
        this.messages = this.messages.map(m => {
          if (!this.isMine(m)) m.read_at = (m.read_at || new Date().toISOString());
          return m;
        });
      } catch(e){}
    }, 400),

    
    /*
    async openChat(c){
      this.selected = c;

      // LEAVE previous channel cleanly (prevents stacked listeners)
      if (this.currentChannel) {
        try {
          const name = this.currentChannel.name || ('private-conversations.' + this.conversationId);
          this.currentChannel.stopListening('.MessageSent');
          // Echo.leave() expects the actual channel name (private-…)
          window.Echo.leave(name);
        } catch(e) {  }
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
    */
    
    async openChat(c){
      this.selected = c;
    
      // leave previous
      if (this.currentChannel) {
        try {
          const name = this.currentChannel.name || ('private-conversations.' + this.conversationId);
          this.currentChannel.stopListening('.MessageSent');
          window.Echo.leave(name);
        } catch(e) {}
        this.currentChannel = null;
      }
    
      // clear UI + global id
      this.conversationId = null;
      this.messages = [];
      window.CurrentConversationId = null;   // 👈 clear
    
      // load conversation
      const res = await axios.post(OPEN_URL, { target_type: TARGET_TYPE, target_id: c.id });
      this.conversationId = res.data.conversation_id;
      this.messages = Array.isArray(res.data.messages) ? res.data.messages : [];
    
      // set global AFTER we know id
      window.CurrentConversationId = String(this.conversationId);  // 👈 set
    
      console.log('[CHAT] Opened', window.CurrentConversationId);
      this.scrollDown();
      this.listenChannel();
      // zero the left badge for this contact immediately
        this.zeroUnreadFor(c.id);
        // call server to mark all read in this conversation
        this.markThreadReadNow();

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
        /*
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
              icon: "{{ asset('public/assets/images/logo.webp') }}",
              onClick: function () {
                const el = document.getElementById('chatScroll');
                if (el) el.scrollTop = el.scrollHeight;
              }
            });
          }
        });
        */
        .listen('.MessageSent', async (e) => {
          const msg = {
            id: e?.id ?? Date.now(),
            body: e?.body ?? '',
            created_at: e?.created_at ?? new Date().toISOString(),
            sender: e?.sender ?? null,
            delivered_at: null,
            read_at: null
          };
        
          this.pushUnique(msg);
          this.scrollDown();
        
          const myName = "{{ addslashes($actor->name) }}";
          const fromMe = (msg.sender && msg.sender.name === myName);
        
          if (!fromMe) {
            // 1) Immediately ACK delivered → will trigger MessageDelivered back to sender
            try {
              await axios.post(ACK_URL, { conversation_id: this.conversationId, message_id: msg.id });
            } catch(_){}
        
            // 2) If the tab is hidden (or this window not focused), bump unread badge for this sender
            if (document.visibilityState === 'hidden') {
              this.bumpUnreadFor(msg.sender?.id);
            } else {
              // we’re looking at the thread → mark read soon
              this.markThreadReadNow();
            }
        
            // 3) Desktop notification
            Notifier.notify({
              title: (msg.sender?.name || 'New message'),
              body:  msg.body ? (msg.body.length > 120 ? msg.body.slice(0,120)+'…' : msg.body) : 'New message',
              icon: "{{ asset('public/assets/images/logo.webp') }}"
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

<?php
/*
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
*/
?>

<script>
const Notifier = (() => {
  const ping = document.getElementById('msgSound');

  function play(){ try { ping && ping.play().catch(()=>{}); } catch(_) {} }
  function can(){ return 'Notification' in window; }

  async function ensurePermission(){
    if (!can()) return 'unsupported';
    if (Notification.permission !== 'default') return Notification.permission; // granted|denied
    try { return await Notification.requestPermission(); } catch { return 'denied'; }
  }

  // respect "force": if force=true, don't block when the tab is visible
  async function notify({ title, body, icon, onClick, force = false }){
    if (!force && document.visibilityState === 'visible') return;

    const perm = await ensurePermission();
    if (perm === 'granted') {
      try {
        const n = new Notification(title || 'New message', { body: body || '', icon: icon || undefined });
        n.onclick = () => { window.focus(); onClick && onClick(); n.close(); };
        play();
        return;
      } catch(_) {}
    }
    // fallback when permission is denied or unsupported
    play();
  }

  // ask once after 2s if needed
  setTimeout(async () => {
    if (can() && Notification.permission === 'default') {
      try { await Notification.requestPermission(); } catch(_){}
    }
  }, 2000);

  return { notify };
})();
</script>




<script>
  // ask once after 2s
  /*
    setTimeout(() => {
        if ('Notification' in window && Notification.permission === 'default') {
          Notifier.requestPermission();
        }
        }, 2000);
  */
  
    setTimeout(async () => {
        if ('Notification' in window && Notification.permission === 'default') {
            try
            { 
                await Notification.requestPermission(); 
            }
            catch(_) {}
        }
    }, 2000);

</script>

<script>
const ACTOR_GUARD = {{ $isEmployee ? "'employee'" : "'client'" }};
const ACTOR_ID    = {{ (int)$actor->id }};

(function subscribeUserPing(){
  if (!window.Echo) return;
  const ch = `users.${ACTOR_GUARD}.${ACTOR_ID}`;
  console.log('[PING] subscribing', ch);
/*
  window.Echo.private(ch)
    .stopListening('.NewMessagePing')
    .listen('.NewMessagePing', (e) => {
      // normalize string compare
      const current = (window.CurrentConversationId != null)
        ? String(window.CurrentConversationId)
        : null;

      const pingFor = (e && e.conversation_id != null) ? String(e.conversation_id) : null;
      const isDifferentThread = !current || !pingFor || current !== pingFor;

      console.log('[PING] event', {
        currentConversation: current,
        pingFor: pingFor,
        isDifferentThread,
        tabVisible: document.visibilityState
      });

      // FORCE when visible but it's for another thread; always notify if hidden
      const force = (document.visibilityState === 'visible') && isDifferentThread;

      // Hard fallback to prove it fires at least once
      if (force) {
        try { new Notification('Test ping', { body: e.body || '...' }); } catch(_){}
      }

      Notifier.notify({
        title: (e?.sender?.name || 'New message'),
        body:  e?.body || 'New message',
        icon: "{{ asset('assets/images/logo-sm.png') }}",
        force,   // 👈 key
        onClick: function(){ /* optional focus/scroll */ }
      });
    });
    */
    window.Echo.private(ch)
  .stopListening('.NewMessagePing')
  .listen('.NewMessagePing', (e) => {
    const current = (window.CurrentConversationId != null) ? String(window.CurrentConversationId) : null;
    const pingFor = (e && e.conversation_id != null) ? String(e.conversation_id) : null;
    const isDifferentThread = !current || !pingFor || current !== pingFor;

    // If different chat or tab hidden → bump list counter
    if (isDifferentThread || document.visibilityState === 'hidden') {
      if (e?.sender?.id) {
        const c = (typeof MessengerInstance !== 'undefined') ? MessengerInstance.findContactById(e.sender.id) : null;
        if (c) c.unread_count = (Number(c.unread_count)||0) + 1;
      }
    }

    Notifier.notify({
      title: (e?.sender?.name || 'New message'),
      body:  e?.body || 'New message',
      icon: "{{ asset('assets/images/logo-sm.png') }}",
      force: (document.visibilityState === 'visible' && isDifferentThread),
    });
  })
  // ✅ tick → delivered
  .stopListening('.MessageDelivered')
  .listen('.MessageDelivered', (e) => {
    // find message in current view (if same thread) and set delivered_at
    const isSame = String(e?.conversation_id||'') === String(window.CurrentConversationId||'');
    if (isSame && Array.isArray(MessengerInstance?.messages)) {
      const m = MessengerInstance.messages.find(x => Number(x.id) === Number(e.message_id));
      if (m) m.delivered_at = m.delivered_at || new Date().toISOString();
    }
  })
  // ✅ tick → read
  .stopListening('.MessageRead')
  .listen('.MessageRead', (e) => {
    // mark read for the provided ids (if present) or up to 'read_up_to'
    const isSame = String(e?.conversation_id||'') === String(window.CurrentConversationId||'');
    if (isSame && Array.isArray(MessengerInstance?.messages)) {
      const ids = Array.isArray(e?.message_ids) && e.message_ids.length ? e.message_ids : null;
      const upto = e?.read_up_to ? Number(e.read_up_to) : null;
      MessengerInstance.messages = MessengerInstance.messages.map(m => {
        const mine = MessengerInstance.isMine(m);
        if (!mine) return m;
        const hit = ids ? ids.includes(m.id) : (upto ? Number(m.id) <= upto : false);
        if (hit) m.read_at = m.read_at || new Date().toISOString();
        return m;
      });
    }
  });

})();

document.addEventListener('visibilitychange', () => {
  if (document.visibilityState === 'visible' && window.MessengerInstance?.conversationId) {
    window.MessengerInstance.markThreadReadNow();
  }
});

</script>




