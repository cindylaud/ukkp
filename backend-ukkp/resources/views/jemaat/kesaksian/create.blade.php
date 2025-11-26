@extends('layouts.jemaat')
@section('title','Tulis Kesaksian')
@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="card shadow-sm border-0">
      <div class="card-header border-0 ukkp-soft-secondary d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-pencil-square" style="color: #FF6B9D;" viewBox="0 0 16 16">
            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
          </svg>
          <h5 class="mb-0 fw-bold" style="color: #2D3436;">✍️ Tulis Kesaksian</h5>
        </div>
        <a href="{{ route('kesaksian.index') }}" class="btn btn-sm btn-outline-ukkp">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
          </svg>
          Kembali
        </a>
      </div>
      <div class="card-body">
        <div id="alert"></div>

        <!-- Progress - Colorful -->
        <div class="progress mb-4 shadow-sm" style="height: 8px; border-radius: 10px; background-color: #F8F9FA;">
          <div id="wizardProgress" class="progress-bar" style="width: 33%; background: linear-gradient(90deg, #FFD93D 0%, #FF6B9D 100%); border-radius: 10px;"></div>
        </div>

        <form id="formKesaksian">
          @csrf
          <!-- STEP 1: Dasar -->
          <div class="wizard-step" data-step="1">
            <div class="mb-4">
              <label class="form-label fw-semibold" style="color: #2D3436;">📝 Judul Kesaksian</label>
              <input type="text" name="judul" class="form-control border-2" required maxlength="200" placeholder="Masukkan judul yang menarik..." style="border-color: #4ECDC4;">
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold d-block mb-3" style="color: #2D3436;">🏷️ Kategori <span class="text-muted small">(Pilih 1 atau lebih)</span></label>
              <div class="d-flex flex-wrap gap-2">
                @foreach($kategoriList as $kat)
                  <label class="kategori-pill" for="kat_{{ $kat->id_kategori_kesaksian }}">
                    <input type="checkbox" name="kategori[]" value="{{ $kat->id_kategori_kesaksian }}" id="kat_{{ $kat->id_kategori_kesaksian }}" class="kategori-checkbox">
                    <span class="kategori-label">{{ $kat->nama_kategori }}</span>
                  </label>
                @endforeach
              </div>
              <small class="text-danger d-none mt-2 d-block" id="kategoriError">⚠️ Pilih minimal 1 kategori</small>
            </div>

            <div class="mb-4">
              <label class="anonim-toggle-box" for="is_anonim">
                <input type="checkbox" id="is_anonim" name="is_anonim" value="1" class="anonim-checkbox">
                <div class="anonim-switch"></div>
                <div class="anonim-content">
                  <div class="anonim-title">🔒 Publikasikan sebagai anonim</div>
                  <div class="anonim-desc">Namamu akan disembunyikan dari pembaca lain</div>
                </div>
              </label>
            </div>
            <!-- Syarat & ketentuan dihapus sesuai permintaan -->
          </div>

          <!-- STEP 2: Mode & Konten -->
          <div class="wizard-step d-none" data-step="2">
            <div class="mb-4">
              <label class="form-label fw-semibold" style="color: #2D3436;">✨ Mode Kesaksian</label>
              <div class="d-flex gap-3">
                <div class="form-check p-3 rounded border-2 flex-fill" style="border: 2px solid #FFD93D; background-color: rgba(255, 217, 61, 0.1);">
                  <input class="form-check-input" type="radio" name="mode" id="mode_bebas" value="bebas" checked style="cursor: pointer;">
                  <label class="form-check-label fw-semibold" for="mode_bebas" style="cursor: pointer; color: #2D3436;">
                    📝 Bebas
                    <small class="d-block text-muted">Tulis dengan gayamu sendiri</small>
                  </label>
                </div>
                <div class="form-check p-3 rounded border-2 flex-fill" style="border: 2px solid #FF6B9D; background-color: rgba(255, 107, 157, 0.1);">
                  <input class="form-check-input" type="radio" name="mode" id="mode_panduan" value="panduan" style="cursor: pointer;">
                  <label class="form-check-label fw-semibold" for="mode_panduan" style="cursor: pointer; color: #2D3436;">
                    📋 Panduan
                    <small class="d-block text-muted">Ikuti struktur terorganisir</small>
                  </label>
                </div>
              </div>
            </div>
            <!-- Bebas -->
            <div id="sectionBebas" class="mode-section">
              <div class="mb-2 d-flex justify-content-between align-items-center">
                <label class="form-label mb-0 fw-semibold" style="color: #2D3436;">💭 Isi Kesaksian</label>
                <small class="text-muted fw-semibold"><span data-count-for="isi_kesaksian">0</span>/500</small>
              </div>
              <textarea name="isi_kesaksian" rows="8" class="form-control border-2" placeholder="Tuliskan kesaksianmu di sini..." maxlength="500" style="border-color: #FFD93D;"></textarea>
            </div>
            <!-- Panduan -->
            <div id="sectionPanduan" class="mode-section d-none">
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="form-label mb-0 fw-semibold" style="color: #2D3436;">📍 Kondisi Sebelum</label>
                  <small class="text-muted fw-semibold"><span data-count-for="kondisi_sebelum">0</span>/500</small>
                </div>
                <textarea name="kondisi_sebelum" rows="6" class="form-control border-2" placeholder="Ceritakan keadaan hidupmu sebelum bertemu Tuhan..." maxlength="500" style="border-color: #FF6B9D;"></textarea>
              </div>
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="form-label mb-0 fw-semibold" style="color: #2D3436;">✝️ Perjumpaan</label>
                  <small class="text-muted fw-semibold"><span data-count-for="perjumpaan">0</span>/500</small>
                </div>
                <textarea name="perjumpaan" rows="6" class="form-control border-2" placeholder="Bagaimana perjumpaanmu dengan Tuhan?..." maxlength="500" style="border-color: #4ECDC4;"></textarea>
              </div>
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="form-label mb-0 fw-semibold" style="color: #2D3436;">🌟 Kehidupan Sesudah</label>
                  <small class="text-muted fw-semibold"><span data-count-for="kehidupan_sesudah">0</span>/500</small>
                </div>
                <textarea name="kehidupan_sesudah" rows="6" class="form-control border-2" placeholder="Apa yang berubah dalam hidupmu sesudahnya?..." maxlength="500" style="border-color: #FFD93D;"></textarea>
              </div>
              <div class="alert alert-info border-0 ukkp-soft-accent">
                <small class="fw-semibold" style="color: #2D3436;">💡 Tips: Maksimal 500 karakter per bagian untuk memudahkan pembaca</small>
              </div>
            </div>
          </div>

          <!-- STEP 3: Review -->
          <div class="wizard-step d-none" data-step="3">
            <div class="mb-4">
              <div class="d-flex align-items-center gap-2 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-eye-fill" style="color: #FF6B9D;" viewBox="0 0 16 16">
                  <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
                  <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
                </svg>
                <h6 class="mb-0 fw-bold" style="color: #2D3436;">👀 Preview Kesaksian</h6>
              </div>
              <div class="border-0 rounded-3 p-4 shadow-sm position-relative overflow-hidden" id="previewBox" style="background: linear-gradient(135deg, #FFF9E6 0%, #FFE8F0 50%, #E0F7F6 100%);">
                <!-- Decorative elements -->
                <div class="position-absolute" style="top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255, 215, 61, 0.1); border-radius: 50%; z-index: 0;"></div>
                <div class="position-absolute" style="bottom: -30px; left: -30px; width: 120px; height: 120px; background: rgba(255, 107, 157, 0.1); border-radius: 50%; z-index: 0;"></div>
                
                <!-- Content -->
                <div class="position-relative" style="z-index: 1;">
                  <div class="mb-3 pb-3 border-bottom" style="border-color: rgba(255, 215, 61, 0.3) !important;">
                    <h5 class="fw-bold mb-2" style="color: #FF6B9D; font-size: 1.25rem;" id="previewJudul"></h5>
                    <p class="mb-0" style="font-size: 0.9rem; color: #6c757d;">
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-person-circle me-1" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                      </svg>
                      Penulis: <span class="fw-semibold" id="previewPenulis"></span>
                    </p>
                  </div>
                  <div id="previewIsi" style="white-space: pre-line; line-height: 1.8; font-size: 1rem; color: #2D3436;"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between mt-4 pt-3 border-top">
            <button type="button" id="btnPrev" class="btn btn-outline-ukkp" disabled>
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
              </svg>
              Kembali
            </button>
            <div class="d-flex gap-2">
              <button type="button" id="btnNext" class="btn btn-ukkp">
                <span id="btnNextText">Lanjut</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                </svg>
              </button>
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

  function setStep(n){
    step = Math.max(1, Math.min(totalSteps, n));
    steps.forEach(s => s.classList.toggle('d-none', parseInt(s.dataset.step) !== step));
    btnPrev.disabled = step === 1;
    
    // Update button text and icon
    const btnNextText = document.getElementById('btnNextText');
    const btnNextIcon = btnNext.querySelector('.bi-arrow-right');
    
    if(step === totalSteps){
      btnNextText.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send-fill me-1" viewBox="0 0 16 16"><path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471z"/></svg> Posting Sekarang';
      btnNextIcon.classList.add('d-none');
      btnNext.classList.remove('btn-ukkp');
      btnNext.classList.add('btn-ukkp-secondary');
    } else {
      btnNextText.textContent = 'Lanjut';
      btnNextIcon.classList.remove('d-none');
      btnNext.classList.remove('btn-ukkp-secondary');
      btnNext.classList.add('btn-ukkp');
    }
    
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



  function validateStep(){
    if(step === 1){
      const judul = form.querySelector('[name="judul"]');
      const kategoriChecked = form.querySelectorAll('[name="kategori[]"]:checked');
      const kategoriError = document.getElementById('kategoriError');
      
      if(!judul.value.trim()){ 
        judul.focus(); 
        return false; 
      }
      
      if(kategoriChecked.length === 0){ 
        kategoriError.classList.remove('d-none');
        form.querySelector('[name="kategori[]"]').focus();
        return false; 
      }
      kategoriError.classList.add('d-none');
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
      if(len <= 2) {
        maskedName = '*'.repeat(len);
      } else {
        // Format: 2 huruf pertama + bintang(dinamis) + 1 huruf terakhir
        // Contoh: lucas → lu**s, cindycantik → ci********k
        const stars = '*'.repeat(len - 2);
        maskedName = username.substring(0, 2) + stars + username[len - 1];
      }
    }
    
    // Update preview with separate elements
    document.getElementById('previewJudul').textContent = judul;
    document.getElementById('previewPenulis').textContent = maskedName;
    
    let isiText = '';
    if(mode==='panduan'){
      isiText = `${fd.get('kondisi_sebelum')}\n\n${fd.get('perjumpaan')}\n\n${fd.get('kehidupan_sesudah')}`;
    } else {
      isiText = fd.get('isi_kesaksian');
    }
    document.getElementById('previewIsi').textContent = isiText;
  }

  btnPrev.addEventListener('click', ()=> setStep(step-1));
  btnNext.addEventListener('click', ()=>{
    if(!validateStep()) return;
    if(step < totalSteps){
      setStep(step+1);
    } else {
      // Step 3: Submit form
      form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    }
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
    
    // Handle multiple categories
    const kategoriChecked = [...form.querySelectorAll('[name="kategori[]"]:checked')].map(cb => cb.value);
    payload.kategori = kategoriChecked;
    
    // transform for panduan
    if(mode==='panduan'){
      payload.tipe = 'panduan';
    } else {
      payload.tipe = 'bebas';
    }
    payload.is_anonim = document.getElementById('is_anonim').checked ? 1 : 0;
    const alertBox = document.getElementById('alert');
    alertBox.innerHTML='';
    
    // Disable button
    btnNext.disabled = true;
    const originalBtnContent = document.getElementById('btnNextText').innerHTML;
    document.getElementById('btnNextText').textContent = 'Menyimpan...';
    
    const json = await post("{{ route('kesaksian.store') }}", payload);
    if(json.status!=='success'){
      alertBox.innerHTML = `<div class='alert alert-danger'>${json.message || 'Gagal menyimpan'}${json.errors?'<br>'+Object.values(json.errors).flat().join('<br>'):''}</div>`;
      btnNext.disabled = false;
      document.getElementById('btnNextText').innerHTML = originalBtnContent;
      window.scrollTo({top: 0, behavior: 'smooth'});
      return;
    }
    alertBox.innerHTML = `<div class='alert alert-success'>Kesaksian berhasil diposting!</div>`;
    form.reset();
    
    // Redirect after 2 seconds
    setTimeout(() => {
      window.location.href = "{{ route('kesaksian.index') }}";
    }, 2000);
  });
</script>
@endpush
@endsection