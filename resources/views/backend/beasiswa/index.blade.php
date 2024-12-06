<x-app title="Beasiswa">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4 align-items-center justify-content-between">
                        <div class="col-auto">
                            <h5 class="card-title fw-semibold">Beasiswa</h5>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('beasiswa.create') }}" class="btn btn-primary btn-sm">
                                <i class="bx bx-plus"></i> Tambah
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="example" class="table" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Beasiswa</th>
                                    <th>Kuota</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($beasiswas as $beasiswa)
                                <tr>
                                    <td>
                                        {{ $loop->iteration}}
                                    </td>
                                    <td>
                                        {{ $beasiswa->nama }}
                                    </td>
                                    <td>
                                        {{ $beasiswa->kuota }} Mahasiswa
                                    </td>
                                    <td>{{ $beasiswa->tahun_ajaran->tahun_ajaran }}</td>
                                    <td>
                                        <a href="{{ route('beasiswa.edit',$beasiswa->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="bx bx-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('beasiswa.destroy', $beasiswa->id) }}" class="d-inline"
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