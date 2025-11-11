@props(['students' => collect([])])

<div class="container mt-4">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Daftar Mahasiswa</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered text-center">
        <thead class="table-primary">
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Email</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($students as $index => $student)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ $student->nama }}</td>
              <td>{{ $student->nim }}</td>
              <td>{{ $student->email }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4">Belum ada data</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
