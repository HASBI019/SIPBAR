@if (session('toast'))
    @php $t = session('toast'); @endphp
    <div id="toast" class="toast">
        <div class="toast-ikon {{ $t['type'] === 'success' ? 'ok' : 'info' }}">
            {{ $t['type'] === 'success' ? '✓' : 'i' }}
        </div>
        <div class="toast-isi">
            <strong>{{ $t['title'] }}</strong>
            <span>{{ $t['message'] }}</span>
        </div>
        <button type="button" class="toast-tutup" onclick="this.parentElement.remove()">✕</button>
    </div>
    <style>
        .toast{position:fixed;top:16px;right:16px;z-index:9999;display:flex;gap:12px;align-items:flex-start;width:360px;max-width:calc(100vw - 32px);background:#fff;padding:16px;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 8px 24px rgba(15,23,42,.12);animation:toastMasuk .3s ease}
        .toast-ikon{flex:none;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700}
        .toast-ikon.ok{border:2px solid #059669;color:#059669}
        .toast-ikon.info{border:2px solid #102a4c;color:#102a4c}
        .toast-isi{flex:1;display:flex;flex-direction:column;gap:2px}
        .toast-isi strong{color:#0f172a;font-size:15px}
        .toast-isi span{color:#64748b;font-size:13px;line-height:1.5}
        .toast-tutup{border:0;background:none;color:#94a3b8;cursor:pointer;font-size:14px}
        @keyframes toastMasuk{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
    </style>
    <script>setTimeout(()=>{const e=document.getElementById('toast');if(e)e.remove()},5000)</script>
@endif