@extends('layouts.jemaat')
@section('title','Tulis Kesaksian')
@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="card shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Tulis Kesaksian</h5>
        <a href="{{ route('kesaksian.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
      </div>
      <div class="card-body">
        <div id="alert"></div>

        <!-- Progress -->
        <div class="progress mb-3" style="height: 6px;">
          <div id="wizardProgress" class="progress-bar bg-primary" style="width: 33%;"></div>
        </div>

        <form id="formKesaksian">
          @csrf
          <!-- STEP 1: Dasar -->
          <div class="wizard-step" data-step="1">
            <div class="mb-3">
              <label class="form-label">Judul Kesaksian</label>
              <input type="text" name="judul" class="form-control" required maxlength="200" placeholder="Judul...">
            </div>
            <div class="mb-3">
              <label class="form-label">Kategori</label>
              <select name="id_kategori_kesaksian" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoriList as $kat)
                  <option value="{{ $kat->id_kategori_kesaksian }}">{{ $kat->nama_kategori }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-check form-switch mb-3">
              <input class="form-check-input" type="checkbox" id="is_anonim" name="is_anonim" value="1">
              <label class="form-check-label" for="is_anonim">Publikasikan sebagai anonim</label>
            </div>
            <!-- Syarat & ketentuan dihapus sesuai permintaan -->
          </div>

          <!-- STEP 2: Mode & Konten -->
          <div class="wizard-step d-none" data-step="2">
            <div class="mb-3">
              <label class="form-label">Mode Kesaksian</label>
              <div class="d-flex gap-3">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="mode" id="mode_bebas" value="bebas" checked>
                  <label class="form-check-label" for="mode_bebas">Bebas</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="mode" id="mode_panduan" value="panduan">
                  <label class="form-check-label" for="mode_panduan">Panduan</label>
                </div>
              </div>
            </div>
            <!-- Bebas -->
            <div id="sectionBebas" class="mode-section">
              <div class="mb-1 d-flex justify-content-between align-items-center">
                <label class="form-label mb-0">Isi Kesaksian</label>
                <small class="text-muted"><span data-count-for="isi_kesaksian">0</span>/500</small>
              </div>
              <textarea name="isi_kesaksian" rows="7" class="form-control" placeholder="Tuliskan kesaksianmu..." maxlength="500"></textarea>
            </div>
            <!-- Panduan -->
            <div id="sectionPanduan" class="mode-section d-none">
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1"><label class="form-label mb-0">Kondisi Sebelum</label><small class="text-muted"><span data-count-for="kondisi_sebelum">0</span>/500</small></div>
                <textarea name="kondisi_sebelum" rows="6" class="form-control" placeholder="Ceritakan keadaan hidupmu sebelum..." maxlength="500"></textarea>
              </div>
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1"><label class="form-label mb-0">Perjumpaan</label><small class="text-muted"><span data-count-for="perjumpaan">0</span>/500</small></div>
                <textarea name="perjumpaan" rows="6" class="form-control" placeholder="Bagaimana perjumpaanmu dengan Tuhan?..." maxlength="500"></textarea>
              </div>
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1"><label class="form-label mb-0">Kehidupan Sesudah</label><small class="text-muted"><span data-count-for="kehidupan_sesudah">0</span>/500</small></div>
                <textarea name="kehidupan_sesudah" rows="6" class="form-control" placeholder="Apa yang berubah sesudahnya?..." maxlength="500"></textarea>
              </div>
              <small class="text-muted d-block">Maksimal 500 karakter per bagian.</small>
            </div>
          </div>

          <!-- STEP 3: Review -->
          <div class="wizard-step d-none" data-step="3">
            <div class="mb-3">
              <h6 class="mb-2">Preview</h6>
              <div class="border rounded p-3" id="previewBox" style="white-space:pre-line"></div>
            </div>
            <button type="submit" class="btn btn-primary">Posting</button>
            <button type="button" id="btnSaveDraft" class="btn btn-outline-secondary">Simpan Draf (Browser)</button>
          </div>

          <div class="d-flex justify-content-between mt-3">
            <button type="button" id="btnPrev" class="btn btn-outline-secondary" disabled>Kembali</button>
            <div class="d-flex gap-2">
              <button type="button" id="btnRestoreDraft" class="btn btn-outline-info d-none">Pulihkan Draf</button>
              <button type="button" id="btnNext" class="btn btn-primary">Lanjut</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@push('scripts')
<script>
  // Wizard logic
  let step = 1;
  const totalSteps = 3;
  const steps = [...document.querySelectorAll('.wizard-step')];
  const btnPrev = document.getElementById('btnPrev');
  const btnNext = document.getElementById('btnNext');
  const progress = document.getElementById('wizardProgress');
  const form = document.getElementById('formKesaksian');
  const modeRadios = document.querySelectorAll('input[name=mode]');
  const sectionBebas = document.getElementById('sectionBebas');
  const sectionPanduan = document.getElementById('sectionPanduan');
  const previewBox = document.getElementById('previewBox');
  const btnSaveDraft = document.getElementById('btnSaveDraft');
  const btnRestoreDraft = document.getElementById('btnRestoreDraft');

  function setStep(n){
    step = Math.max(1, Math.min(totalSteps, n));
    steps.forEach(s => s.classList.toggle('d-none', parseInt(s.dataset.step) !== step));
    btnPrev.disabled = step === 1;
    btnNext.textContent = step === totalSteps ? 'Selesai' : 'Lanjut';
    progress.style.width = (step*100/totalSteps) + '%';
    adjustRequiredForStep();
    if(step === 3){
      renderPreview();
    }
  }

  function toggleMode(){
    if(document.getElementById('mode_panduan').checked){
      sectionPanduan.classList.remove('d-none');
      sectionBebas.classList.add('d-none');
      [...sectionPanduan.querySelectorAll('textarea')].forEach(t => t.required = true);
      const bebasTa = sectionBebas.querySelector('textarea');
      if(bebasTa) bebasTa.required = false;
    } else {
      sectionPanduan.classList.add('d-none');
      sectionBebas.classList.remove('d-none');
      [...sectionPanduan.querySelectorAll('textarea')].forEach(t => t.required = false);
      const bebasTa = sectionBebas.querySelector('textarea');
      if(bebasTa) bebasTa.required = true;
    }
  }

  modeRadios.forEach(r => r.addEventListener('change', toggleMode));
  toggleMode();

  // Counters
  document.querySelectorAll('textarea[maxlength]')
    .forEach(t => {
      const counter = document.querySelector(`[data-count-for="${t.name}"]`);
      const update = ()=>{ if(counter) counter.textContent = t.value.length; };
      t.addEventListener('input', update); update();
    });

  // Autosave draft (localStorage)
  const DRAFT_KEY = 'ukkp_kesaksian_draft_v1';
  function saveDraft(){
    const data = Object.fromEntries(new FormData(form).entries());
    localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
  }
  function loadDraft(){
    const raw = localStorage.getItem(DRAFT_KEY);
    if(!raw) return false;
    const data = JSON.parse(raw);
    for(const [k,v] of Object.entries(data)){
      const el = form.querySelector(`[name="${k}"]`);
      if(!el) continue;
      if(el.type === 'checkbox' || el.type === 'radio'){
        if(el.value == v) el.checked = true;
        if(k==='is_anonim') el.checked = (v==='1' || v===1 || v===true);
      } else {
        el.value = v;
      }
    }
    toggleMode();
    return true;
  }
  form.addEventListener('input', ()=>{ saveDraft(); });
  btnSaveDraft?.addEventListener('click', ()=>{ saveDraft(); alert('Draf disimpan di browser.'); });
  if(localStorage.getItem(DRAFT_KEY)){
    btnRestoreDraft.classList.remove('d-none');
    btnRestoreDraft.addEventListener('click', ()=>{ if(loadDraft()) alert('Draf dipulihkan.'); });
  }

  function validateStep(){
    if(step === 1){
      const judul = form.querySelector('[name="judul"]');
      const kategori = form.querySelector('[name="id_kategori_kesaksian"]');
  // terms checkbox dihapus
      if(!judul.value.trim()){ judul.focus(); return false; }
      if(!kategori.value){ kategori.focus(); return false; }
  // tidak perlu cek terms lagi
      return true;
    }
    if(step === 2){
      // ensure content present and within 500
      if(document.getElementById('mode_panduan').checked){
        const fields = ['kondisi_sebelum','perjumpaan','kehidupan_sesudah'];
        for(const f of fields){
          const el = form.querySelector(`[name="${f}"]`);
          if(!el || el.value.trim().length === 0){ el.focus(); return false; }
          if(el.value.length > 500){ el.focus(); return false; }
        }
        return true;
      } else {
        const el = form.querySelector('[name="isi_kesaksian"]');
        if(!el || el.value.trim().length === 0){ el.focus(); return false; }
        if(el.value.length > 500){ el.focus(); return false; }
        return true;
      }
    }
    return true;
  }

  function renderPreview(){
    const fd = new FormData(form);
    const mode = fd.get('mode');
    const judul = fd.get('judul');
    const isAnonim = form.querySelector('#is_anonim').checked;
    const username = '{{ auth()->user()->username ?? auth()->user()->nama ?? "user" }}';
    let maskedName = username;
    if(isAnonim){
      const len = username.length;
      if(len <= 2) maskedName = '*'.repeat(len) + '****';
      else if(len <= 4) maskedName = username[0] + '***' + username[len-1] + '****';
      else maskedName = username.substring(0,2) + '***' + username.substring(len-2) + '****';
    }
    let html = `Judul: ${judul}\nPenulis: ${maskedName}`;
    if(mode==='panduan'){
      html += `\n\n${fd.get('kondisi_sebelum')}`;
      html += `\n\n${fd.get('perjumpaan')}`;
      html += `\n\n${fd.get('kehidupan_sesudah')}`;
    } else {
      html += `\n\n${fd.get('isi_kesaksian')}`;
    }
    previewBox.textContent = html;
  }

  btnPrev.addEventListener('click', ()=> setStep(step-1));
  btnNext.addEventListener('click', ()=>{
    if(!validateStep()) return;
    if(step < totalSteps) setStep(step+1); else renderPreview();
  });

  function adjustRequiredForStep(){
    const bebasTa = sectionBebas.querySelector('textarea');
    const panduanTAs = [...sectionPanduan.querySelectorAll('textarea')];
    if(step === 1){
      if(bebasTa) bebasTa.required = false;
      panduanTAs.forEach(t => t.required = false);
    } else if(step === 2){
      toggleMode();
    } else {
      // Step 3: do not change requirements; rely on earlier validation
    }
  }

  // initialize
  setStep(1);

  async function post(url, data){
    const res = await fetch(url, {method:'POST', headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json','Content-Type':'application/json'}, body:JSON.stringify(data)});
    return res.json();
  }

  form.addEventListener('submit', async e => {
    e.preventDefault();
    const fd = new FormData(form);
    const mode = fd.get('mode');
    const payload = Object.fromEntries(fd.entries());
    // transform for panduan
    if(mode==='panduan'){
      payload.tipe = 'panduan';
    } else {
      payload.tipe = 'bebas';
    }
    payload.is_anonim = document.getElementById('is_anonim').checked ? 1 : 0;
    const alertBox = document.getElementById('alert');
    alertBox.innerHTML='';
    
    // Disable submit button
    const submitBtn = form.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Menyimpan...';
    
    const json = await post("{{ route('kesaksian.store') }}", payload);
    if(json.status!=='success'){
      alertBox.innerHTML = `<div class='alert alert-danger'>${json.message || 'Gagal menyimpan'}${json.errors?'<br>'+Object.values(json.errors).flat().join('<br>'):''}</div>`;
      submitBtn.disabled = false;
      submitBtn.textContent = 'Posting';
      window.scrollTo({top: 0, behavior: 'smooth'});
      return;
    }
    alertBox.innerHTML = `<div class='alert alert-success'>Kesaksian berhasil diposting!</div>`;
    form.reset();
    localStorage.removeItem(DRAFT_KEY);
    
    // Redirect after 2 seconds
    setTimeout(() => {
      window.location.href = "{{ route('kesaksian.index') }}";
    }, 2000);
  });
</script>
@endpush
@endsection