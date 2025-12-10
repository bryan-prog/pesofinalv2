{{-- resources/views/applications/create.blade.php --}}
@extends('layouts.masterlayout')

@section('content')
<style>

  @media print {
    #id-photo-wrap, #id-photo-frame { width: 2in !important; height: 2in !important; }
    #camera-fab, #resetPhotoBtn { display: none !important; }
  }
</style>

<div class="container mt-5">
  <div class="row">
    <div class="col-lg-10 mx-auto">
      <div class="card shadow border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="mb-0">PESO Application Form</h4>
          <a href="{{ url('/') }}" class="btn btn-sm btn-secondary">Back to Dashboard</a>
        </div>

        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form id="applicationForm" method="POST" action="{{ route('applications.store') }}" enctype="multipart/form-data">
            @csrf


            <div class="row">

              <div class="col-md-4">
                <label class="form-control-label d-block">Upload ID Picture</label>


                <div id="id-photo-wrap" style="position:relative;width:192px;">

                  <div id="id-photo-frame"
                       style="width:192px;height:192px;border:1px solid #dee2e6;background:#f8f9fa;display:flex;align-items:center;justify-content:center;overflow:hidden;cursor:pointer;position:relative;">

                    <img id="idPhotoPreview"
                         class="d-none"
                         alt="2×2 ID preview"
                         style="width:100%;height:100%;object-fit:cover;object-position:center;display:block;">

                    <div id="idDefaultAvatar"
                         style="width:85%;height:85%;border-radius:50%;background:#2f7d32;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:2.2rem;user-select:none;">
                      <span id="idDefaultInitial">
                        {{ strtoupper(mb_substr(trim(old('first_name','')),0,1)) ?: 'A' }}
                      </span>
                    </div>
                  </div>


                  <button type="button" id="camera-fab"
                          aria-label="Upload photo"
                          style="position:absolute;right:6px;bottom:6px;width:42px;height:42px;border:0;border-radius:50%;background:#fff;color:#343a40;display:grid;place-items:center;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,.25);">
                    <svg viewBox="0 0 24 24" width="21" height="21" fill="currentColor" aria-hidden="true">
                      <path d="M20 5h-2.6l-1.2-1.8A2 2 0 0 0 14.6 2H9.4a2 2 0 0 0-1.6.8L6.6 5H4a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2Zm-8 13a5 5 0 1 1 0-10 5 5 0 0 1 0 10Zm0-2.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                    </svg>
                  </button>


                  <input id="photoInput" type="file" name="photo" class="d-none" accept=".jpg,.jpeg,.png">
                </div>

                <a href="javascript:void(0)" id="resetPhotoBtn" class="d-inline-block mt-2">Reset to Default</a>

                <div id="ratioMsg" class="small mt-1"></div>
              </div>


              <div class="col-md-8">
                <div class="form-group">
                  <label class="form-control-label">Last Name</label>
                  <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control" required>
                </div>
                <div class="form-group">
                  <label class="form-control-label">First Name</label>
                  <input id="firstNameInput" type="text" name="first_name" value="{{ old('first_name') }}" class="form-control" required>
                </div>
                <div class="form-group">
                  <label class="form-control-label">Middle Initial (Optional)</label>

                  <input type="text" name="middle_name" value="{{ old('middle_name') }}"
                         class="form-control" maxlength="1" style="text-transform:uppercase;">
                </div>
              </div>
            </div>


            <div class="d-flex align-items-center my-4">
              <div class="flex-grow-1 border-top"></div>
              {{-- <span class="px-2 text-muted small text-uppercase">Age &amp; Sex</span> --}}
              <div class="flex-grow-1 border-top"></div>
            </div>


            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label class="form-control-label">Age</label>
                  <input type="number" name="age" value="{{ old('age') }}" class="form-control" min="1" max="120" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label class="form-control-label d-block">Sex</label>
                  <select name="sex" class="form-control" required>
                    <option value="" disabled {{ old('sex') ? '' : 'selected' }}>Select</option>
                    <option value="male" {{ old('sex') === 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('sex') === 'female' ? 'selected' : '' }}>Female</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="mt-3">
              <button type="submit" class="btn btn-primary">
                <i class="ni ni-send"></i> Submit Application
              </button>

            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  const input = document.getElementById('photoInput');
  const frame = document.getElementById('id-photo-frame');
  const fab = document.getElementById('camera-fab');
  const preview = document.getElementById('idPhotoPreview');
  const defaultAvatar = document.getElementById('idDefaultAvatar');
  const defaultInitial = document.getElementById('idDefaultInitial');
  const resetBtn = document.getElementById('resetPhotoBtn');
  const ratioMsg = document.getElementById('ratioMsg');
  const firstName = document.getElementById('firstNameInput');
  const form = document.getElementById('applicationForm');

  function showDefault() {
    preview.classList.add('d-none');
    preview.removeAttribute('src');
    defaultAvatar.style.display = 'flex';
    input.value = '';
    input.setCustomValidity('');
    ratioMsg.textContent = '';
    ratioMsg.className = 'small mt-1';
  }

  if (firstName) {
    firstName.addEventListener('input', function () {
      const t = (this.value || '').trim();
      defaultInitial.textContent = t ? t[0].toUpperCase() : 'A';
    });
  }

  frame.addEventListener('click', (e) => {
    if (e.target === fab || fab.contains(e.target)) return;
    input.click();
  });
  fab.addEventListener('click', () => input.click());
  resetBtn.addEventListener('click', showDefault);

  input.addEventListener('change', function () {
    const file = this.files && this.files[0] ? this.files[0] : null;
    if (!file) { showDefault(); return; }

    if (!/^image\/(jpe?g|png)$/i.test(file.type)) {
      alert('Please upload a JPG or PNG image.');
      showDefault();
      return;
    }

    const url = URL.createObjectURL(file);
    const img = new Image();
    img.onload = function () {
      const w = img.naturalWidth, h = img.naturalHeight, ratio = w / h;

      preview.src = url;
      preview.classList.remove('d-none');
      defaultAvatar.style.display = 'none';

      const isSquare = ratio > 0.98 && ratio < 1.02;
      if (!isSquare) {
        input.setCustomValidity('Please upload a square (1:1) image.');
        ratioMsg.textContent = `Detected ${w}×${h}. Please upload a square (1:1) image.`;
        ratioMsg.className = 'small mt-1 text-danger';
      } else if (w < 600 || h < 600) {
        input.setCustomValidity('Minimum size is 600×600 pixels.');
        ratioMsg.textContent = `Detected ${w}×${h}. Minimum is 600×600.`;
        ratioMsg.className = 'small mt-1 text-danger';
      } else {
        input.setCustomValidity('');
        ratioMsg.textContent = `Looks good: ${w}×${h} (square).`;
        ratioMsg.className = 'small mt-1 text-success';
      }
      URL.revokeObjectURL(url);
    };
    img.onerror = function () {
      alert('Could not read the image file.');
      showDefault();
    };
    img.src = url;
  });

  form.addEventListener('submit', function (e) {
    if (!form.checkValidity()) {
      e.preventDefault();
      form.reportValidity();
    }
  });
})();
</script>
@endsection
