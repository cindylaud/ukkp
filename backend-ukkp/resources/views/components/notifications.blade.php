<!-- Global Notifications Component: Toast + Modal -->
<style>
  :root {
    --notif-primary: var(--jemaat-primary, #F4C430);
    --notif-primary-dark: var(--jemaat-primary-dark, #D4A500);
    --notif-success: var(--jemaat-success, #10B981);
    --notif-error: var(--jemaat-danger, #EF4444);
    --notif-warning: var(--jemaat-warning, #F59E0B);
    --notif-info: var(--jemaat-accent, #4ECDC4);
    --notif-text: var(--jemaat-text-main, #2D3436);
    --notif-muted: var(--jemaat-text-muted, #6B7280);
    --notif-surface: var(--jemaat-surface, #FFFFFF);
    --notif-bg: var(--jemaat-bg, #FDFCF6);
    --notif-border: var(--jemaat-border-light, rgba(0,0,0,.06));
    --notif-radius: var(--jemaat-radius-md, 12px);
    --notif-shadow: var(--jemaat-shadow-md, 0 8px 24px rgba(0,0,0,.08));
  }

  /* Toast Container */
  .toast-container{
    position:fixed;
    top:20px;
    right:20px;
    z-index:1050;
    max-width:380px;
  }
  @media(max-width:768px){
    .toast-container{left:12px;right:12px;top:12px;max-width:none;}
  }

  /* Toast */
  .toast{background:var(--notif-surface);border:1px solid var(--notif-border);border-left:4px solid var(--notif-info);border-radius:var(--notif-radius);box-shadow:var(--notif-shadow);padding:14px 16px;display:flex;gap:10px;align-items:flex-start;margin-bottom:10px;animation:toastIn .2s ease;}
  .toast.success{border-left-color:var(--notif-success);} 
  .toast.error{border-left-color:var(--notif-error);} 
  .toast.warning{border-left-color:var(--notif-warning);} 
  .toast.info{border-left-color:var(--notif-info);} 
  .toast .toast-icon{font-size:1.1rem;color:var(--notif-muted);margin-top:2px;}
  .toast.success .toast-icon{color:var(--notif-success);} 
  .toast.error .toast-icon{color:var(--notif-error);} 
  .toast.warning .toast-icon{color:var(--notif-warning);} 
  .toast.info .toast-icon{color:var(--notif-info);} 
  .toast .toast-content{flex:1;color:var(--notif-text);font-size:.92rem;line-height:1.5;}
  .toast .toast-close{background:none;border:none;color:var(--notif-muted);font-size:1.15rem;cursor:pointer;margin-left:auto;}
  .toast.hide{animation:toastOut .18s ease forwards;}

  @keyframes toastIn{from{transform:translateY(-8px);opacity:0}to{transform:translateY(0);opacity:1}}
  @keyframes toastOut{to{transform:translateY(-6px);opacity:0}}

  /* Modal */
  .global-modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.25);backdrop-filter:saturate(140%) blur(2px);z-index:1040;opacity:0;animation:fadeIn .18s ease forwards;}
  .global-modal{position:fixed;inset:0;display:grid;place-items:center;z-index:1060;}
  .global-modal-card{background:var(--notif-surface);border:1px solid var(--notif-border);border-radius:16px;box-shadow:var(--notif-shadow);width:min(520px,92vw);padding:18px 20px;animation:scaleIn .2s ease;}
  .global-modal-header{display:flex;align-items:center;gap:10px;margin-bottom:8px;}
  .global-modal-header .icon{font-size:1.25rem;color:var(--notif-success);} /* default success */
  .global-modal-title{font-weight:700;color:var(--notif-text);font-size:1.05rem;}
  .global-modal-body{color:var(--notif-text);margin:8px 0 14px;font-size:.95rem;}
  .global-modal-actions{display:flex;justify-content:flex-end;gap:10px;}
  .btn-primary-theme{background:var(--notif-primary);color:#262626;border:none;border-radius:12px;padding:.6rem 1rem;font-weight:600;box-shadow:0 2px 8px rgba(244,196,48,.3);}
  .btn-primary-theme:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(244,196,48,.4);} 
  .btn-outline-muted{background:var(--notif-surface);color:var(--notif-text);border:1px solid var(--notif-border);border-radius:12px;padding:.6rem 1rem;font-weight:600;}

  @keyframes scaleIn{from{transform:translateY(6px) scale(.98);opacity:0}to{transform:translateY(0) scale(1);opacity:1}}
  @keyframes fadeIn{from{opacity:0}to{opacity:1}}
</style>

<div id="toastContainer" class="toast-container"></div>
<div id="globalModalRoot" style="display:none"></div>

<script>
  window.showToast = function(type, message, duration = 3000){
    try{
      const container = document.getElementById('toastContainer') || (function(){const c=document.createElement('div');c.id='toastContainer';c.className='toast-container';document.body.appendChild(c);return c;})();
      const toast = document.createElement('div');
      toast.className = 'toast ' + (['success','error','warning','info'].includes(type)?type:'info');
      const icons = { success: '<i class="bi bi-check-circle-fill"></i>', error: '<i class="bi bi-x-circle-fill"></i>', warning: '<i class="bi bi-exclamation-triangle-fill"></i>', info: '<i class="bi bi-info-circle-fill"></i>' };
      toast.innerHTML = '<span class="toast-icon">'+(icons[type]||icons.info)+'</span>' +
                        '<div class="toast-content"></div>' +
                        '<button class="toast-close" type="button">×</button>';
      toast.querySelector('.toast-content').textContent = String(message || '').trim();
      const close = ()=>{ toast.classList.add('hide'); setTimeout(()=> toast.remove(), 180); };
      toast.querySelector('.toast-close').addEventListener('click', close);
      container.appendChild(toast);
      setTimeout(close, Math.max(1500, duration||3000));
    }catch(e){ console.warn('Toast error:', e); }
  };

  // Backwards compatibility alias used in some pages
  window.showActionToast = function(message, type){ window.showToast(type||'info', message); };

  // Simple global modal (returns a Promise)
  window.showModal = function({ title = 'Berhasil', message = '', type = 'success', confirmText = 'Tutup', cancelText = null }={}){
    return new Promise(resolve => {
      const root = document.getElementById('globalModalRoot');
      root.style.display = 'block';
      root.innerHTML = '';
      const backdrop = document.createElement('div');
      backdrop.className = 'global-modal-backdrop';
      const wrap = document.createElement('div');
      wrap.className = 'global-modal';
      const card = document.createElement('div');
      card.className = 'global-modal-card';
      const iconMap = { success: 'bi-check-circle-fill', error: 'bi-x-circle-fill', warning: 'bi-exclamation-triangle-fill', info: 'bi-info-circle-fill' };
      const iconClass = iconMap[type] || iconMap.info;
      card.innerHTML = '<div class="global-modal-header">'+
                        '<i class="bi '+iconClass+' icon"></i>'+
                        '<div class="global-modal-title"></div>'+
                       '</div>'+
                       '<div class="global-modal-body"></div>'+
                       '<div class="global-modal-actions"></div>';
      card.querySelector('.global-modal-title').textContent = title;
      card.querySelector('.global-modal-body').textContent = message;
      const actions = card.querySelector('.global-modal-actions');
      if(cancelText){
        const cancelBtn = document.createElement('button');
        cancelBtn.className = 'btn-outline-muted';
        cancelBtn.textContent = cancelText;
        cancelBtn.addEventListener('click', ()=>{ cleanup(); resolve(false); });
        actions.appendChild(cancelBtn);
      }
      const okBtn = document.createElement('button');
      okBtn.className = 'btn-primary-theme';
      okBtn.textContent = confirmText;
      okBtn.addEventListener('click', ()=>{ cleanup(); resolve(true); });
      actions.appendChild(okBtn);
      wrap.appendChild(card);
      document.body.appendChild(backdrop);
      document.body.appendChild(wrap);
      const cleanup = ()=>{ try{ wrap.remove(); backdrop.remove(); root.style.display='none'; }catch(e){} };
      backdrop.addEventListener('click', cleanup);
    });
  };

  // Render flash session messages as toast
  document.addEventListener('DOMContentLoaded', function(){
    @if(session('success')) showToast('success', @json(session('success'))); @endif
    @if(session('error')) showToast('error', @json(session('error'))); @endif
    @if(session('warning')) showToast('warning', @json(session('warning'))); @endif
    @if(session('info')) showToast('info', @json(session('info'))); @endif
    @if($errors && $errors->any()) showToast('error', @json($errors->first())); @endif
  });
</script>
