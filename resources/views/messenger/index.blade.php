{{-- resources/views/messenger/index.blade.php --}}

{{-- headers per portal --}}
@if(auth()->guard('employee')->check())
  @include('layouts.employee.header')
@elseif(auth()->guard('client')->check())
  @include('layouts.header')
@endif

@php
  /** @var \App\Models\Employee|\App\Models\Client $actor */
  $isEmployee  = auth('employee')->check();

  $OPEN_URL    = $isEmployee ? route('employee.messenger.open')   : route('client.messenger.open');
  $SEND_URL    = $isEmployee ? route('employee.messenger.send')   : route('client.messenger.send');
  $UPLOAD_URL  = $isEmployee ? route('employee.messenger.upload') : route('client.messenger.upload');

  $TARGET_TYPE = $isEmployee ? 'client' : 'employee';
@endphp

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid">
  <div class="row" x-data="Messenger()" x-init="window.MessengerInstance = $data">

    {{-- Left: contacts --}}
    <div class="col-12 col-md-4 col-lg-3 border-end" style="height: calc(100vh - 140px); overflow:auto;">
      <div class="p-3">
        <input class="form-control" placeholder="Search..." x-model="q">
      </div>
      <ul class="list-group list-group-flush">
        <template x-for="c in filteredContacts()" :key="c.id">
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

    {{-- Center: chat --}}
    <div class="col-12 col-md-8 col-lg-6 d-flex flex-column" style="height: calc(100vh - 140px);">
      <div class="bg-dark text-white text-center py-2" x-show="!ready">Please add pusher settings for using messenger.</div>

      <div class="flex-grow-1 p-3" style="overflow:auto; background:#f7f9fc;" id="chatScroll">
        <template x-if="!conversationId">
          <div class="text-center text-muted mt-5">Please select a chat to start messaging</div>
        </template>

        <?php
        /*
        <template x-for="m in messages" :key="m.id">
          <div class="mb-2 d-flex" :class="{'justify-content-end': isMine(m)}">
            <div class="p-2 rounded-3" :class="isMine(m) ? 'bg-primary text-white' : 'bg-white border'">
              {{-- TEXT --}}
              <template x-if="(m.kind || 'text') === 'text'">
                <div class="small" x-text="m.body"></div>
              </template>
              {{-- IMAGE --}}
              <template x-if="m.kind === 'image' && m.attachment?.url">
                <a :href="m.attachment.url" target="_blank" rel="noopener">
                  <img :src="m.attachment.url" style="max-width:240px; max-height:180px; border-radius:8px;">
                </a>
              </template>
              {{-- FILE --}}
              <template x-if="m.kind === 'file' && m.attachment?.url">
                <a :href="m.attachment.url" target="_blank" rel="noopener" class="small">📎 <span x-text="m.attachment.name"></span></a>
              </template>
              {{-- AUDIO --}}
              <template x-if="m.kind === 'audio' && m.attachment?.url">
                <audio :src="m.attachment.url" controls preload="metadata" style="width: 240px;"></audio>
              </template>

              <div class="d-flex gap-2 align-items-center justify-content-end small opacity-75 mt-1">
                <span x-text="formatTime(m.created_at)"></span>
                <template x-if="isMine(m)">
                  <span :class="tickClass(m)" x-text="tickText(m)"></span>
                </template>
              </div>
            </div>
          </div>
        </template>
        */
        ?>
        
        <template x-for="m in messages" :key="m.id">
          <div class="mb-2 d-flex" :class="{'justify-content-end': isMine(m)}">
            <div class="p-2 rounded-3" :class="isMine(m) ? 'bg-primary text-white' : 'bg-white border'">
        
              <!-- text body (optional when file exists) -->
              <template x-if="m.body && (!m.attachment)">
                <div class="small" x-text="m.body"></div>
              </template>
        
              <!-- attachment renderer -->
              <template x-if="m.attachment">
                <div class="mt-1">
                  <!-- image -->
                  <template x-if="m.attachment.mime && m.attachment.mime.startsWith('image/')">
                    <img :src="m.attachment.url" class="img-fluid rounded" style="max-width:260px; max-height:200px;"/>
                  </template>
        
                  <!-- audio -->
                  <template x-if="m.attachment.mime && m.attachment.mime.startsWith('audio/')">
                    <audio controls :src="m.attachment.url" style="width:260px;"></audio>
                  </template>
        
                  <!-- video -->
                  <template x-if="m.attachment.mime && m.attachment.mime.startsWith('video/')">
                    <video controls :src="m.attachment.url" style="max-width:260px; max-height:200px;"></video>
                  </template>
        
                  <!-- other files -->
                  <template x-if="m.attachment.mime && !m.attachment.mime.startsWith('image/') && !m.attachment.mime.startsWith('audio/') && !m.attachment.mime.startsWith('video/')">
                    <a :href="m.attachment.url" class="text-decoration-underline" target="_blank" rel="noopener">
                      <span x-text="m.attachment.name || 'Download file'"></span>
                    </a>
                  </template>
                </div>
              </template>
        
              <div class="d-flex gap-2 align-items-center justify-content-end small opacity-75 mt-1">
                <span x-text="formatTime(m.created_at)"></span>
                <template x-if="isMine(m)">
                  <span :class="tickClass(m)" x-text="tickText(m)"></span>
                </template>
              </div>
            </div>
          </div>
        </template>

      </div>

      {{-- Composer --}}
      <form class="p-3 border-top" @submit.prevent="send()">
        <div class="input-group gap-2 align-items-center flex-wrap">
          {{-- hidden inputs --}}
          <input class="d-none" type="file" accept="image/*" @change="pickImage($event)" x-ref="imgPicker">
          <input class="d-none" type="file" @change="pickFile($event)" x-ref="filePicker">
          
          <?php
          /*
          <button type="button" class="btn btn-outline-secondary" @click="$refs.imgPicker.click()" title="Send image">📷</button>
          <button type="button" class="btn btn-outline-secondary" @click="$refs.filePicker.click()" title="Send file">📎</button>

          <button type="button" class="btn btn-outline-secondary" @click="toggleRecord()"
                  x-text="isRecording ? '⏹ Stop' : '🎤 Record'"></button>
            */
            ?>
            
            <div class="d-flex gap-2 px-3 pb-2">
  <button type="button" class="btn btn-light border" @click="$refs.fileInput.click()">
    <i class="bi bi-paperclip"></i> File
  </button>
  <button type="button" class="btn btn-light border" @click="startRecording()" x-show="!recorder.isRecording">🎙 Record</button>
  <button type="button" class="btn btn-danger border" @click="stopRecording()" x-show="recorder.isRecording">⏹ Stop</button>
</div>

<input type="file" x-ref="fileInput" class="d-none" @change="uploadFile($event)">


          <input type="text" class="form-control" placeholder="Type a message..."
                 x-model="draft" :disabled="!conversationId">
          <button class="btn btn-primary" :disabled="!conversationId || (!draft && isRecording)">Send</button>
        </div>
      </form>
    </div>

    {{-- Right: info --}}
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

    <audio id="msgSound" preload="auto">
      <source src="{{ asset('public/assets/audio/business_sms_tone.mp3') }}" type="audio/mpeg">
    </audio>
  </div>
</div>

<style>
  .tick{font-weight:700}.tick.gray{color:#b0b8c4}.tick.green{color:#22c55e}
</style>

{{-- libs --}}
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
  axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
  axios.interceptors.request.use((cfg)=>{
    const t = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (t) cfg.headers['X-CSRF-TOKEN'] = t;
    return cfg;
  });
</script>

<script>
const OPEN_URL    = @json($OPEN_URL);
const SEND_URL    = @json($SEND_URL);
const UPLOAD_URL  = @json($UPLOAD_URL);
const TARGET_TYPE = @json($TARGET_TYPE);
const ACK_URL  = @json($isEmployee ? route('employee.messenger.ack')  : route('client.messenger.ack'));
const READ_URL = @json($isEmployee ? route('employee.messenger.read') : route('client.messenger.read'));

const _ = { debounce(fn,wait){let t;return function(...a){clearTimeout(t);t=setTimeout(()=>fn.apply(this,a),wait)}} };

function Messenger(){
  return {
    q:'', contacts:@json($contacts),
    selected:null, conversationId:null, messages:[], draft:'',
    currentChannel:null, ready: {{ env('PUSHER_APP_KEY') ? 'true' : 'false' }},
    isRecording:false, mediaRecorder:null, chunks:[],

    filteredContacts(){ const q=this.q.toLowerCase();
      return this.contacts.filter(c=>!q || c.name.toLowerCase().includes(q) || (c.email||'').toLowerCase().includes(q));
    },
    tickText(m){ if(m?.read_at) return '✓✓'; if(m?.delivered_at) return '✓✓'; return '✓'; },
    tickClass(m){ if(m?.read_at) return 'tick green'; return 'tick gray'; },
    findContactById(id){ return this.contacts.find(x=>Number(x.id)===Number(id)); },
    bumpUnreadFor(id){ const c=this.findContactById(id); if(c) c.unread_count=(Number(c.unread_count)||0)+1; },
    zeroUnreadFor(id){ const c=this.findContactById(id); if(c) c.unread_count=0; },

    markThreadReadNow: _.debounce(async function(){
      if(!this.conversationId) return;
      try{
        await axios.post(READ_URL,{conversation_id:this.conversationId});
        if(this.selected) this.zeroUnreadFor(this.selected.id);
        this.messages=this.messages.map(m=>{ if(!this.isMine(m)) m.read_at = m.read_at || new Date().toISOString(); return m; });
      }catch(_){}
    },400),

    async openChat(c){
      this.selected=c;
      if(this.currentChannel){
        try{
          const n=this.currentChannel.name||('private-conversations.'+this.conversationId);
          this.currentChannel.stopListening('.MessageSent'); window.Echo.leave(n);
        }catch(_){}
        this.currentChannel=null;
      }
      this.conversationId=null; this.messages=[]; window.CurrentConversationId=null;

      const res=await axios.post(OPEN_URL,{target_type:TARGET_TYPE, target_id:c.id});
      this.conversationId=res.data.conversation_id;
      this.messages=Array.isArray(res.data.messages)?res.data.messages:[];
      window.CurrentConversationId=String(this.conversationId);

      this.scrollDown(); this.listenChannel();
      this.zeroUnreadFor(c.id); this.markThreadReadNow();
    },

    async send(){
      if(!this.conversationId || !this.draft) return;
      const body=this.draft; this.draft='';
      try{
        const {data}=await axios.post(SEND_URL,{conversation_id:this.conversationId, body});
        const m=data?.message||{};
        this.pushUnique({...m, delivered_at:m.delivered_at??null, read_at:m.read_at??null});
        this.scrollDown();
      }catch(e){ this.draft=body; console.error(e); }
    },

    async uploadAttachment(file,type,extra={}){
      if(!this.conversationId) return;
      const fd=new FormData();
      fd.append('conversation_id', this.conversationId);
      fd.append('type', type);
      fd.append('file', file);
      if(extra.duration_ms) fd.append('duration_ms', extra.duration_ms);

      const {data}=await axios.post(UPLOAD_URL, fd, {headers:{'Content-Type':'multipart/form-data'}});
      if(data?.message) this.pushUnique(data.message);
      this.scrollDown();
    },
    
    recorder: { isRecording:false, media:null, chunks:[] },

async uploadFile(e){
  if (!this.conversationId) return;
  const file = e.target.files[0]; if (!file) return;
  const fd = new FormData();
  fd.append('conversation_id', this.conversationId);
  fd.append('file', file);
  try{
    const {data} = await axios.post(SEND_URL, fd, { headers:{'Content-Type':'multipart/form-data'} });
    this.pushUnique(data.message);
    this.scrollDown();
  }finally{
    e.target.value = '';
  }
},
async startRecording(){
  if (!navigator.mediaDevices) { alert('Mic not available'); return; }
  this.recorder.isRecording = true;
  this.recorder.media = await navigator.mediaDevices.getUserMedia({audio:true});
  const mr = new MediaRecorder(this.recorder.media, { mimeType:'audio/webm' });
  this.recorder.chunks = [];
  mr.ondataavailable = e => e.data.size && this.recorder.chunks.push(e.data);
  mr.onstop = async () => {
    const blob = new Blob(this.recorder.chunks, { type:'audio/webm' });
    const file = new File([blob], `voice_${Date.now()}.webm`, { type:'audio/webm' });
    const fd = new FormData();
    fd.append('conversation_id', this.conversationId);
    fd.append('file', file);
    const {data} = await axios.post(SEND_URL, fd, { headers:{'Content-Type':'multipart/form-data'} });
    this.pushUnique(data.message);
    this.scrollDown();
    this.recorder.media.getTracks().forEach(t=>t.stop());
    this.recorder.media = null;
  };
  this._mr = mr;
  mr.start(250);
},
stopRecording(){
  if (this._mr && this.recorder.isRecording) {
    this.recorder.isRecording = false;
    this._mr.stop();
  }
},

    async pickImage(e){ const f=e.target.files?.[0]; if(f) await this.uploadAttachment(f,'image'); e.target.value=''; },
    async pickFile(e){ const f=e.target.files?.[0]; if(f) await this.uploadAttachment(f,'file');  e.target.value=''; },

    async toggleRecord(){
      if(this.isRecording){ this.mediaRecorder.stop(); this.isRecording=false; return; }
      if(!navigator.mediaDevices?.getUserMedia){ alert('Mic not supported'); return; }
      const stream=await navigator.mediaDevices.getUserMedia({audio:true});
      this.chunks=[]; this.mediaRecorder=new MediaRecorder(stream,{mimeType:'audio/webm'});
      this.mediaRecorder.ondataavailable=(ev)=>{ if(ev.data.size) this.chunks.push(ev.data); };
      this.mediaRecorder.onstop=async ()=>{
        const blob=new Blob(this.chunks,{type:'audio/webm'});
        const file=new File([blob],`voice_${Date.now()}.webm`,{type:'audio/webm'});
        await this.uploadAttachment(file,'audio',{duration_ms:null});
      };
      this.mediaRecorder.start(); this.isRecording=true;
    },

    listenChannel(){
      if(!window.Echo || !this.conversationId) return;
      const channelName='conversations.'+this.conversationId;

      this.currentChannel=window.Echo.private(channelName)
        .stopListening('.MessageSent')
        .listen('.MessageSent', async (e)=>{
          const msg={
            id:e?.id, body:e?.body??'', kind:e?.kind??'text',
            created_at:e?.created_at??new Date().toISOString(),
            sender:e?.sender??null, delivered_at:null, read_at:null,
            attachment:e?.attachment||null
          };
          this.pushUnique(msg); this.scrollDown();

          const myName="{{ addslashes($actor->name) }}";
          const fromMe=(msg.sender && msg.sender.name===myName);

          if(!fromMe){
            try{ await axios.post(ACK_URL,{conversation_id:this.conversationId, message_id:msg.id}); }catch(_){}
            if(document.visibilityState==='hidden'){ this.bumpUnreadFor(msg.sender?.id); } else { this.markThreadReadNow(); }
            Notifier.notify({ title:(msg.sender?.name||'New message'), body:(msg.body||'New message'), icon:"{{ asset('public/assets/images/logo.webp') }}" });
          }
        });
    },

    pushUnique(m){ if(!m||!m.id) return; if(!this.messages.find(x=>x.id===m.id)) this.messages.push(m); },
    isMine(m){ return m?.sender?.name === `{{ addslashes($actor->name) }}`; },
    formatTime(ts){ try{ return new Date(ts).toLocaleString(); }catch{ return ts; } },
    scrollDown(){ setTimeout(()=>{ const el=document.getElementById('chatScroll'); if(el) el.scrollTop=el.scrollHeight; },50); },
  }
}
</script>

{{-- Echo / Pusher --}}
<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
<script>
  window.Pusher = Pusher;
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  window.Echo = new Echo({
    broadcaster:'pusher',
    key:'{{ env('PUSHER_APP_KEY') }}',
    cluster:'{{ env('PUSHER_APP_CLUSTER','ap2') }}',
    forceTLS:true,
    authEndpoint:'{{ url('/broadcasting/auth') }}',
    withCredentials:true,
    auth:{ headers:{ 'X-CSRF-TOKEN':csrf, 'X-Requested-With':'XMLHttpRequest' } }
  });
</script>

{{-- Notifications helper --}}
<script>
const Notifier = (() => {
  const ping=document.getElementById('msgSound');
  function play(){ try{ ping && ping.play().catch(()=>{});}catch(_){} }
  function can(){ return 'Notification' in window; }
  async function ensure(){ if(!can()) return 'unsupported'; if(Notification.permission!=='default') return Notification.permission; try{ return await Notification.requestPermission(); }catch{ return 'denied'; } }
  async function notify({title,body,icon,force=false}){
    if(!force && document.visibilityState==='visible') return;
    const perm=await ensure();
    if(perm==='granted'){ try{ const n=new Notification(title||'New message',{body:body||'',icon:icon||undefined}); n.onclick=()=>{ window.focus(); n.close(); }; play(); return; }catch(_){} }
    play();
  }
  setTimeout(async ()=>{ if(can() && Notification.permission==='default'){ try{ await Notification.requestPermission(); }catch(_){}} },2000);
  return { notify };
})();
</script>

{{-- Per-user ping/receipts --}}
<script>
const ACTOR_GUARD = {{ $isEmployee ? "'employee'" : "'client'" }};
const ACTOR_ID    = {{ (int)$actor->id }};

(function(){
  if(!window.Echo) return;
  const ch=`users.${ACTOR_GUARD}.${ACTOR_ID}`;
  window.Echo.private(ch)
    .stopListening('.NewMessagePing')
    .listen('.NewMessagePing',(e)=>{
      const current = (window.CurrentConversationId!=null) ? String(window.CurrentConversationId) : null;
      const pingFor = (e && e.conversation_id!=null) ? String(e.conversation_id) : null;
      const isDifferent = !current || !pingFor || current!==pingFor;
      if(isDifferent || document.visibilityState==='hidden'){
        if(e?.sender?.id && window.MessengerInstance){ const c = MessengerInstance.findContactById(e.sender.id); if(c) c.unread_count=(Number(c.unread_count)||0)+1; }
      }
      Notifier.notify({ title:(e?.sender?.name||'New message'), body:(e?.body||'New message'), icon:"{{ asset('public/assets/images/logo.webp') }}", force:(document.visibilityState==='visible' && isDifferent) });
    })
    .stopListening('.MessageDelivered')
    .listen('.MessageDelivered',(e)=>{
      const isSame=String(e?.conversation_id||'')===String(window.CurrentConversationId||'');
      if(isSame && Array.isArray(window.MessengerInstance?.messages)){
        const m=MessengerInstance.messages.find(x=>Number(x.id)===Number(e.message_id));
        if(m) m.delivered_at = m.delivered_at || new Date().toISOString();
      }
    })
    .stopListening('.MessageRead')
    .listen('.MessageRead',(e)=>{
      const isSame=String(e?.conversation_id||'')===String(window.CurrentConversationId||'');
      if(isSame && Array.isArray(window.MessengerInstance?.messages)){
        const ids = Array.isArray(e?.message_ids)&&e.message_ids.length? e.message_ids : null;
        const upto = e?.read_up_to ? Number(e.read_up_to) : null;
        MessengerInstance.messages = MessengerInstance.messages.map(m=>{
          const mine = MessengerInstance.isMine(m);
          if(!mine) return m;
          const hit = ids ? ids.includes(m.id) : (upto ? Number(m.id)<=upto : false);
          if(hit) m.read_at = m.read_at || new Date().toISOString();
          return m;
        });
      }
    });

  document.addEventListener('visibilitychange',()=>{
    if(document.visibilityState==='visible' && window.MessengerInstance?.conversationId){
      window.MessengerInstance.markThreadReadNow();
    }
  });
})();
</script>
