<x-app title="Edit Sub Kriteria">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Edit Sub Kriteria</h5>

                    <form action="{{ route('subkriteria.update',$subkriteria->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Kriteria</label>
                            <select name="kriteria_id" class="form-select @error('kriteria_id') is-invalid @enderror"
                                autofocus>
                                <option value="">-- Pilih --</option>
                                @foreach ($kriterias as $kriteria)
                                <option value="{{ $kriteria->id }}" {{ $subkriteria->kriteria_id==$kriteria->id
                                    ?'selected':''
                                    }}>{{ $kriteria->kode }} - {{ $kriteria->nama }}
                                </option>
                                @endforeach
                            </select>
                            @error('kode')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sub Kriteria</label>
                            <input name="nama" type="text" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ $subkriteria->nama }}">
                            @error('nama')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nilai</label>
                            <input name="nilai" type="number" class="form-control @error('nilai') is-invalid @enderror"
                                value="{{ $subkriteria->nilai }}">
                            @error('nilai')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="float-end">
                            <a href="{{ route('subkriteria.index') }}" class="btn btn-sm btn-secondary">Back</a>
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app>