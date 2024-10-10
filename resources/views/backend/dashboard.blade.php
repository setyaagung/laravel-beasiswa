<x-app title="Dashboard">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Hi {{ ucfirst($user) }}! 🎉</h5>
                            <p class="mb-4">Selamat Datang di Sistem Informasi Seleksi Penerima Beasiswa</p>

                            <a href="{{ route('beasiswa.index') }}" class="btn btn-sm btn-outline-primary">Beasiswa</a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="../assets/img/illustrations/man-with-laptop-light.png" height="140"
                                alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                data-app-light-img="illustrations/man-with-laptop-light.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-user bx-sm bx-border text-primary"></i>
                        </div>
                    </div>
                    <span class="fw-medium d-block mb-1">Mahasiswa</span>
                    <h3 class="card-title mb-2">{{ $mahasiswas }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-list-ul bx-sm bx-border text-info"></i>
                        </div>
                    </div>
                    <span class="fw-medium d-block mb-1">Kriteria</span>
                    <h3 class="card-title mb-2">{{ $kriterias }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-list-ol bx-sm bx-border text-danger"></i>
                        </div>
                    </div>
                    <span class="fw-medium d-block mb-1">Subkriteria</span>
                    <h3 class="card-title mb-2">{{ $subkriterias }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-book-content bx-sm bx-border text-success"></i>
                        </div>
                    </div>
                    <span class="fw-medium d-block mb-1">Beasiswa</span>
                    <h3 class="card-title mb-2">{{ $beasiswas }}</h3>
                </div>
            </div>
        </div>
    </div>
</x-app>