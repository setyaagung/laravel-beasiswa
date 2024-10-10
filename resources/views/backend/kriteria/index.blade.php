<x-app title="Kriteria">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4 align-items-center justify-content-between">
                        <div class="col-auto">
                            <h5 class="card-title fw-semibold">Kriteria</h5>
                        </div>
                        <div class="col-auto">
                            <form action="{{ route('kriteria.calculateBWM') }}" class="d-inline" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bx bx-calculator"></i> Hitung
                                </button>
                            </form>
                            <a href="{{ route('kriteria.create') }}" type="button" class="btn btn-primary btn-sm">
                                <i class="bx bx-plus"></i> Tambah
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Kriteria</th>
                                    <th>Nilai</th>
                                    <th>Bobot</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kriterias as $kriteria)
                                <tr>
                                    <td>
                                        {{ $loop->iteration}}
                                    </td>
                                    <td>{{ $kriteria->kode }}</td>
                                    <td>{{ $kriteria->nama }}</td>
                                    <td>{{ $kriteria->nilai }}</td>
                                    <td>{{ number_format($kriteria->bobot,3) }}</td>
                                    <td>{{ $kriteria->keterangan }}</td>
                                    <td>
                                        <a href="{{ route('kriteria.edit',$kriteria->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="bx bx-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('kriteria.destroy', $kriteria->id) }}" class="d-inline"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus data ini ?')">
                                                <i class="bx bx-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app>
