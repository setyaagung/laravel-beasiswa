<x-app title="Edit Kriteria">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Edit Kriteria</h5>
                    <form action="{{ route('kriteria.update',$kriteria->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Kode</label>
                                    <input name="kode" type="text"
                                        class="form-control @error('kode') is-invalid @enderror"
                                        value="{{ $kriteria->kode}}" autofocus>
                                    @error('kode')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kriteria</label>
                                    <input name="nama" type="text"
                                        class="form-control @error('nama') is-invalid @enderror"
                                        value="{{ $kriteria->nama }}">
                                    @error('nama')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nilai</label>
                                    <input name="nilai" type="number"
                                        class="form-control @error('nilai') is-invalid @enderror"
                                        value="{{ $kriteria->nilai }}" min="1" max="9">
                                    @error('nilai')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea name="keterangan"
                                        class="form-control @error('keterangan') is-invalid @enderror"
                                        rows="3">{{ $kriteria->keterangan }}</textarea>
                                    @error('keterangan')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="float-end">
                            <a href="{{ route('kriteria.index') }}" class="btn btn-sm btn-secondary">Back</a>
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app>
