<x-app title="Tambah Beasiswa">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Tambah Beasiswa</h5>
                    <form action="{{ route('beasiswa.store') }}" method="POST">
                        @csrf
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Nama</label>
                            </div>
                            <div class="col-lg-9">
                                <input name="nama" type="text" class="form-control @error('nama') is-invalid @enderror"
                                    value="{{ old('nama') }}" autofocus>
                                @error('nama')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Tahun Ajaran</label>
                            </div>
                            <div class="col-lg-9">
                                <select name="tahun_ajaran_id"
                                    class="form-select @error('tahun_ajaran_id') is-invalid @enderror">
                                    <option value="">--Pilih--</option>
                                    @foreach ($tahun_ajarans as $tahun_ajaran)
                                    <option value="{{ $tahun_ajaran->id }}" {{ old('tahun_ajaran_id')==$tahun_ajaran->id
                                        ? 'selected' :'' }}>
                                        {{ $tahun_ajaran->tahun_ajaran }}</option>
                                    @endforeach
                                </select>
                                @error('tahun_ajaran_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        @foreach ($kriterias as $kriteria)
                        @php
                        $subkriterias =
                        \App\Models\Subkriteria::where('kriteria_id',$kriteria->id)->orderBy('nilai','DESC')->get();
                        @endphp
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">{{ $kriteria->nama }}</label>
                            </div>
                            <div class="col-lg-9">
                                <select name="subkriteria_id[]"
                                    class="form-select @error('subkriteria_id') is-invalid @enderror">
                                    <option value="">--Pilih--</option>
                                    @foreach ($subkriterias as $subkriteria)
                                    <option value="{{ $subkriteria->id }}" {{ old('subkriteria_id')==$subkriteria->id ?
                                        'selected':'' }}>{{ $subkriteria->nama }}</option>
                                    @endforeach
                                </select>
                                <span class="text-primary" style="font-size: 12px;">*{{ $kriteria->keterangan }}</span>
                                @error('subkriteria_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        @endforeach
                        <div class="float-end">
                            <a href="{{ route('beasiswa.index') }}" class="btn btn-sm btn-secondary">Back</a>
                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app>