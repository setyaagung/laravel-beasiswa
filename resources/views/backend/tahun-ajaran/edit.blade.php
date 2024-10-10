<x-app title="Edit Tahun Ajaran">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Edit Tahun Ajaran</h5>
                    <form action="{{ route('tahun-ajaran.update',$tahun_ajaran->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Tahun Ajaran</label>
                            <input name="tahun_ajaran" type="text"
                                class="form-control @error('tahun_ajaran') is-invalid @enderror"
                                value="{{ $tahun_ajaran->tahun_ajaran }}" autofocus>
                            @error('tahun_ajaran')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="float-end">
                            <a href="{{ route('tahun-ajaran.index') }}" class="btn btn-sm btn-secondary">Back</a>
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app>