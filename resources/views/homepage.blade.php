{{-- resources/views/homepage.blade.php --}}
@extends('layouts.masterlayout')
@inject('carbon', 'Carbon\Carbon')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.10/css/dataTables.bootstrap4.min.css">
<style>
  .actions-wrap {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
  }
  .actions-wrap .btn-action {
    display: inline-flex;
    align-items: center;
    font-weight: 700;
    padding: .75rem 1.25rem;
    border-radius: .75rem;
    box-shadow: 0 6px 16px rgba(51,94,234,.15);
  }
  .actions-wrap .btn-action i { margin-right: .5rem; line-height: 0; }
  .actions-wrap .btn-action + .btn-action { margin-left: .5rem; }
</style>
@endpush

@section('content')

@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;

    $tableExists = Schema::hasTable('applications');

    $totalApplicants = 0;
    $ofwApplicants   = 0;
    $seniorApplicants= 0;

    if ($tableExists) {
        $totalApplicants = DB::table('applications')->count();

        if (Schema::hasColumn('applications', 'is_ofw')) {
            $ofwApplicants = DB::table('applications')->where('is_ofw', 1)->count();
        } elseif (Schema::hasColumn('applications', 'category')) {
            $ofwApplicants = DB::table('applications')->where('category', 'OFW')->count();
        }

        if (Schema::hasColumn('applications', 'date_of_birth')) {
            $cutoff = \Carbon\Carbon::today()->subYears(60)->toDateString();
            $seniorApplicants = DB::table('applications')
                ->whereNotNull('date_of_birth')
                ->whereDate('date_of_birth', '<=', $cutoff)
                ->count();
        } elseif (Schema::hasColumn('applications', 'age')) {
            $seniorApplicants = DB::table('applications')->where('age', '>=', 60)->count();
        }
    }
@endphp

@if (session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
@endif

<div class="container mt-5">
  <div class="row mb-4">
    <div class="col-12 d-flex align-items-center justify-content-between">
      <h1 class="h2 font-weight-bold mb-0">PESO DASHBOARD</h1>

      <div class="actions-wrap">
        <a
          href="{{ Route::has('applications.create') ? route('applications.create') : url('/apply') }}"
          class="btn btn-primary btn-lg btn-action"
          title="Add a new applicant">
          <i class="ni ni-send"></i>
          <span>Add Applicant</span>
        </a>

        <a
          href="{{ Route::has('applications.index') ? route('applications.index') : url('/applications') }}"
          class="btn btn-success btn-lg btn-action"
          title="See database (list of applicants)">
          <i class="ni ni-collection"></i>
          <span>See Database</span>
        </a>


      </div>
    </div>
  </div>

  <form id="deleteForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
  </form>

  <div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card shadow border-0">
        <div class="card-body d-flex align-items-center">
          <div class="icon icon-shape bg-primary text-white rounded-circle mr-3">
            <i class="ni ni-world"></i>
          </div>
          <div>
            <h6 class="text-muted mb-1">OFW Applicants</h6>
            <h3 class="mb-0">{{ number_format($ofwApplicants) }}</h3>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card shadow border-0">
        <div class="card-body d-flex align-items-center">
          <div class="icon icon-shape bg-success text-white rounded-circle mr-3">
            <i class="ni ni-favourite-28"></i>
          </div>
          <div>
            <h6 class="text-muted mb-1">Senior Citizens (60+)</h6>
            <h3 class="mb-0">{{ number_format($seniorApplicants) }}</h3>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card shadow border-0">
        <div class="card-body d-flex align-items-center">
          <div class="icon icon-shape bg-info text-white rounded-circle mr-3">
            <i class="ni ni-collection"></i>
          </div>
          <div>
            <h6 class="text-muted mb-1">Total Applicants</h6>
            <h3 class="mb-0">{{ number_format($totalApplicants) }}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Chart --}}
  <div class="row">
    <div class="col-12 mb-4">
      <div class="card shadow border-0">
        <div class="card-header">
          <h5 class="mb-0">Applicants Overview</h5>
        </div>
        <div class="card-body">
          <canvas id="applicantsBarChart"
                  data-ofw="{{ $ofwApplicants }}"
                  data-senior="{{ $seniorApplicants }}"
                  data-total="{{ $totalApplicants }}"
                  height="110"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  const canvas = document.getElementById('applicantsBarChart');
  if (canvas) {
    const ofw    = parseInt(canvas.dataset.ofw || '0', 10);
    const senior = parseInt(canvas.dataset.senior || '0', 10);
    const total  = parseInt(canvas.dataset.total || '0', 10);
    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['OFW', 'Senior Citizens', 'Total Applicants'],
        datasets: [{ label: 'Applicants', data: [ofw, senior, total], borderWidth: 1 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { mode: 'index', intersect: false } },
        scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  }

  const editBtn = document.getElementById('editBtn');
  const deleteBtn = document.getElementById('deleteBtn');
  const deleteForm = document.getElementById('deleteForm');
  const base = "{{ url('/applications') }}";

  if (editBtn) {
    editBtn.addEventListener('click', function () {
      const id = prompt('Enter Applicant ID to edit:');
      if (!id) return;
      if (!/^[0-9]+$/.test(id)) { alert('Please enter a valid numeric ID.'); return; }
      window.location.href = `${base}/${id}/edit`;
    });
  }

  if (deleteBtn && deleteForm) {
    deleteBtn.addEventListener('click', function () {
      const id = prompt('Enter Applicant ID to delete:');
      if (!id) return;
      if (!/^[0-9]+$/.test(id)) { alert('Please enter a valid numeric ID.'); return; }
      if (!confirm('Are you sure you want to delete this applicant? This action cannot be undone.')) return;
      deleteForm.action = `${base}/${id}`;
      deleteForm.submit();
    });
  }
})();
</script>
@endpush
