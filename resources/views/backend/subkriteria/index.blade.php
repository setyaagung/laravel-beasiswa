<x-app title="Sub Kriteria">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4 align-items-center justify-content-between">
                        <div class="col-auto">
                            <h5 class="card-title fw-semibold">Sub Kriteria</h5>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('subkriteria.create') }}" class="btn btn-primary btn-sm">
                                <i class="bx bx-plus"></i> Tambah
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="example" class="table" style="width: 100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kriteria</th>
                                    <th>Sub Kriteria</th>
                                    <th>Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subkriterias as $subkriteria)
                                <tr>
                                    <td>
                                        {{ $loop->iteration}}
                                    </td>
                                    <td>{{ $subkriteria?->kriteria->kode }} - {{ $subkriteria?->kriteria->nama }}</td>
                                    <td>{{ $subkriteria->nama }}</td>
                                    <td>{{ $subkriteria->nilai }}</td>
                                    <td>
                                        <a href="{{ route('subkriteria.edit',$subkriteria->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="bx bx-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('subkriteria.destroy', $subkriteria->id) }}"
                                            class="d-inline" method="POST">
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
