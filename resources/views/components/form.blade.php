<form action="{{ route('students.store') }}" method="POST" class="p-4 shadow rounded bg-white mt-4" style="max-width: 600px; margin:auto;">
  @csrf
  <h3 class="mb-4 text-center">Form Data Mahasiswa</h3>

<div class="mb-3">
  <label for="contohnama" class="form-label">Name</label>
  <input type="text" name="nama" class="form-control" id="contohnama" placeholder="Masukkan nama">
</div>
<div class="mb-3">
  <label for="contohnim" class="form-label">NIM</label>
  <input type="number" name="nim" class="form-control" id="contohnim" placeholder="Masukkan NIM">
</div>
<div class="mb-3">
  <label for="contohttl" class="form-label">Tempat, Tanggal Lahir</label>
  <input type="date" class="form-control" id="contohttl" placeholder="City, dd/mm/yy">
</div>
<div class="mb-3">
  <label for="contohemail" class="form-label">Email address</label>
  <input type="email" name="email" class="form-control" id="contohemail" placeholder="name@example.com">
</div>
<div class="mb-3">
  <label for="contohpassword" class="form-label">Password</label>
  <input type="password" name="password" class="form-control" id="contohpassword" placeholder="******">
</div>
<div class="mb-3">
      <div class="form-check">
        <input type="checkbox" class="form-check-input" id="dropdownCheck">
        <label class="form-check-label" for="dropdownCheck">
          Remember me
        </label>
      </div>
</div>
<button type="submit" class="btn btn-primary"
        style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
  Submit Form
</button>