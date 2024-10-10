<x-app title="Edit Mahasiswa">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Edit Mahasiswa</h5>
                    <form action="{{ route('mahasiswa.update',$mahasiswa->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">NIK</label>
                            </div>
                            <div class="col-lg-9">
                                <input name="nik" tyme="text" class="form-control @error('nik') is-invalid @enderror"
                                    autofocus value="{{ $mahasiswa->nik }}">
                                @error('nik')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Nama</label>
                            </div>
                            <div class="col-lg-9">
                                <input name="nama" type="text" class="form-control @error('nama') is-invalid @enderror"
                                    value="{{ $mahasiswa->nama }}">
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
                                    <option value="{{ $tahun_ajaran->id }}" {{ $mahasiswa->
                                        tahun_ajaran_id==$tahun_ajaran->id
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
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Tempat Lahir</label>
                            </div>
                            <div class="col-lg-9">
                                <input name="tempat_lahir" type="text"
                                    class="form-control @error('tempat_lahir') is-invalid @enderror"
                                    value="{{ $mahasiswa->tempat_lahir }}">
                                @error('tempat_lahir')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Tanggal Lahir</label>
                            </div>
                            <div class="col-lg-9">
                                <input name="tanggal_lahir" type="date"
                                    class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                    value="{{ \Carbon\Carbon::parse($mahasiswa->tanggal_lahir)->format('Y-m-d') }}">
                                @error('tanggal_lahir')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Jenis Kelamin</label>
                            </div>
                            <div class="col-lg-9">
                                <select name="jenis_kelamin"
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                    <option value="">--Pilih--</option>
                                    <option value="Laki-Laki" {{ $mahasiswa->jenis_kelamin=='Laki-Laki' ? 'selected' :''
                                        }}>
                                        Laki-Laki</option>
                                    <option value="Perempuan" {{ $mahasiswa->jenis_kelamin=='Perempuan' ? 'selected' :''
                                        }}>
                                        Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Program Studi</label>
                            </div>
                            <div class="col-lg-9">
                                <select name="program_studi"
                                    class="form-select @error('program_studi') is-invalid @enderror">
                                    <option value="">--Pilih--</option>
                                    <option value="Akuntansi" {{ $mahasiswa->program_studi=='Akuntansi' ? 'selected' :''
                                        }}>
                                        Akuntansi</option>
                                    <option value="Manajemen" {{ $mahasiswa->program_studi=='Manajemen' ? 'selected' :''
                                        }}>
                                        Manajemen</option>
                                </select>
                                @error('program_studi')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Sekolah Asal</label>
                            </div>
                            <div class="col-lg-9">
                                <input name="sekolah_asal" type="text"
                                    class="form-control @error('sekolah_asal') is-invalid @enderror"
                                    value="{{ $mahasiswa->sekolah_asal }}">
                                @error('sekolah_asal')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Alamat</label>
                            </div>
                            <div class="col-lg-9">
                                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                    rows="2">{{ $mahasiswa->alamat }}</textarea>
                                @error('alamat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">Nomor Telepon</label>
                            </div>
                            <div class="col-lg-9">
                                <input name="nomor_telepon" type="text"
                                    class="form-control @error('nomor_telepon') is-invalid @enderror"
                                    value="{{ $mahasiswa->nomor_telepon}}">
                                @error('nomor_telepon')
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
                        $selectedSubkriteria = $kriteria_mahasiswas->where('kriteria_id', $kriteria->id)->first();

                        @endphp
                        <div class="row mb-4">
                            <div class="col-lg-3">
                                <label class="form-label">{{ $kriteria->nama }}</label>
                                <input type="hidden" name="kriteria_id" value="{{ $kriteria->id }}">
                            </div>
                            <div class="col-lg-9">
                                <select name="subkriteria_id[]"
                                    class="form-select @error('subkriteria_id') is-invalid @enderror">
                                    <option value="">--Pilih--</option>
                                    @foreach ($subkriterias as $subkriteria)
                                    <option value="{{ $subkriteria->id }}" @if ($selectedSubkriteria) {{
                                        $selectedSubkriteria->
                                        subkriteria_id==$subkriteria->id ?
                                        'selected':'' }}@endif>{{ $subkriteria->nama }}</option>
                                    @endforeach
                                </select>
                                @error('subkriteria_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        @endforeach
                        <div class="float-end">
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-secondary">Back</a>
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app>