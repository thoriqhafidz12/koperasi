@extends('layouts.app')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h3 class="m-0">{{ $titlePage }}</h3>
        <div class="d-flex mt-2 mt-md-0" role="group" aria-label="Ekspor laporan aktif">
            <button type="button" id="btnPdf" class="btn btn-outline-danger mr-2">
                <i class="fas fa-file-pdf mr-1" aria-hidden="true"></i>PDF
            </button>
            <button type="button" id="btnExcel" class="btn btn-outline-success">
                <i class="fas fa-file-excel mr-1" aria-hidden="true"></i>Excel
            </button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calendar-alt mr-2" aria-hidden="true"></i>Periode Laporan
            </h6>
        </div>
        <div class="card-body">
            <form id="formFilter" novalidate>
                <div class="row align-items-end">
                    <div class="col-12 col-md-4 col-lg-3 mb-3">
                        <label for="quickPeriod">Pilihan periode</label>
                        <select id="quickPeriod" class="form-control">
                            <option value="this-month" selected>Bulan ini</option>
                            <option value="last-month">Bulan lalu</option>
                            <option value="this-year">Tahun berjalan</option>
                            <option value="custom">Rentang tanggal</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 col-lg-2 mb-3">
                        <label for="jTglAwal">Tanggal awal</label>
                        <input type="date" id="jTglAwal" name="jTglAwal" class="form-control"
                            value="{{ $tglAwal }}" required>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 col-lg-2 mb-3">
                        <label for="jTglAkhir">Tanggal akhir</label>
                        <input type="date" id="jTglAkhir" name="jTglAkhir" class="form-control"
                            value="{{ $tglAkhir }}" required>
                    </div>
                    <div class="col-12 col-md-2 mb-3">
                        <button type="submit" id="btnTampilkan" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1" aria-hidden="true"></i>Tampilkan
                        </button>
                    </div>
                    <div class="col-12">
                        <div id="filterError" class="text-danger small" role="alert" style="display:none"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4" role="group" aria-label="Ringkasan keuangan">
        <div class="col-12 col-md-4 mb-3 mb-md-0">
            <div class="card shadow-sm dashboard-metric h-100">
                <div class="card-body">
                    <div class="small text-muted text-uppercase font-weight-bold">Pendapatan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="summaryPendapatan" aria-live="polite">Memuat...</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-3 mb-md-0">
            <div class="card shadow-sm dashboard-metric h-100">
                <div class="card-body">
                    <div class="small text-muted text-uppercase font-weight-bold">Biaya</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="summaryBiaya" aria-live="polite">Memuat...</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card shadow-sm dashboard-metric h-100">
                <div class="card-body">
                    <div class="small text-muted text-uppercase font-weight-bold">Laba Bersih</div>
                    <div class="h5 mb-0 font-weight-bold" id="summaryLaba" aria-live="polite">Memuat...</div>
                    <div class="small mt-1" id="summaryStatus" aria-live="polite"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Laporan periode <span id="appliedPeriod" aria-live="polite"></span></h6>
        </div>
        <div class="card-body">
            <div class="report-tabs-scroll mb-3">
                <ul class="nav nav-tabs flex-nowrap" id="reportTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-labarugi" data-toggle="tab" data-target="#pane-labarugi"
                            type="button" role="tab" aria-controls="pane-labarugi" aria-selected="true">Laba Rugi</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-rincian" data-toggle="tab" data-target="#pane-rincian"
                            type="button" role="tab" aria-controls="pane-rincian" aria-selected="false">Rincian Laba Rugi</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-neraca" data-toggle="tab" data-target="#pane-neraca"
                            type="button" role="tab" aria-controls="pane-neraca" aria-selected="false">Neraca</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-jurnal" data-toggle="tab" data-target="#pane-jurnal"
                            type="button" role="tab" aria-controls="pane-jurnal" aria-selected="false">Jurnal</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-bukubesar" data-toggle="tab" data-target="#pane-bukubesar"
                            type="button" role="tab" aria-controls="pane-bukubesar" aria-selected="false">Buku Besar</button>
                    </li>
                </ul>
            </div>

            <div class="book-filter-panel mb-3" id="bookFilterPanel" style="display:none">
                <div class="rounded border bg-light p-3">
                    <div class="font-weight-bold mb-2">Filter Buku Besar</div>
                    @include('akuntansi.components.filter-fields', ['form' => $objectFilter])
                    <small class="form-text text-muted">Pilih objek untuk membatasi akun yang tampil di sisi debet maupun kredit.</small>
                </div>
            </div>

            <div class="tab-content" id="reportTabContent">
                <section class="tab-pane fade show active" id="pane-labarugi" role="tabpanel" aria-labelledby="tab-labarugi" tabindex="0">
                    <div class="mb-3">
                        <h5 class="font-weight-bold">Ringkasan Laba Rugi</h5>
                        <p class="text-muted mb-0">Ringkasan mengikuti hasil laporan Laba Rugi untuk periode yang diterapkan.</p>
                    </div>
                    <div class="row" id="profitSummaryContent" style="display:none">
                        <div class="col-12 col-md-4 mb-3">
                            <div class="border rounded p-3 h-100">
                                <div class="small text-muted">Total Pendapatan</div>
                                <div class="h5 mb-0 font-weight-bold" id="periodPendapatan"></div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <div class="border rounded p-3 h-100">
                                <div class="small text-muted">Total Biaya</div>
                                <div class="h5 mb-0 font-weight-bold" id="periodBiaya"></div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <div class="border rounded p-3 h-100">
                                <div class="small text-muted">Laba Bersih</div>
                                <div class="h5 mb-0 font-weight-bold" id="periodLaba"></div>
                                <div class="small" id="periodLabaStatus"></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-outline-primary" id="goToDetail">
                                Lihat Rincian Laba Rugi <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="report-state" id="state-labarugi" aria-live="polite">
                        <div data-state="loading" class="text-center text-muted py-4" style="display:none">
                            <i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Memuat ringkasan laba rugi...
                        </div>
                        <div data-state="empty" class="text-center text-muted py-4" style="display:none"></div>
                        <div data-state="error" class="alert alert-danger mb-0" style="display:none">
                            <span class="error-copy">Gagal memuat ringkasan laba rugi.</span>
                            <button type="button" class="btn btn-sm btn-outline-danger ml-2" data-retry="labarugi">Coba lagi</button>
                        </div>
                    </div>
                </section>

                <section class="tab-pane fade" id="pane-rincian" role="tabpanel" aria-labelledby="tab-rincian" tabindex="0">
                    <div class="report-state" id="state-rincian" aria-live="polite">
                        <div data-state="loading" class="text-center text-muted py-4" style="display:none">
                            <i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Memuat rincian laba rugi...
                        </div>
                        <div data-state="empty" class="text-center text-muted py-4" style="display:none"></div>
                        <div data-state="error" class="alert alert-danger mb-0" style="display:none">
                            <span class="error-copy">Gagal memuat rincian laba rugi.</span>
                            <button type="button" class="btn btn-sm btn-outline-danger ml-2" data-retry="labarugi">Coba lagi</button>
                        </div>
                    </div>
                    <div class="table-responsive" id="detailTableWrapper" style="display:none">
                        <table class="table table-bordered table-hover table-sm mb-0">
                            <thead class="bg-light"><tr><th>Keterangan</th><th class="text-right">Jumlah</th></tr></thead>
                            <tbody id="detailTableBody"></tbody>
                        </table>
                    </div>
                </section>

                <section class="tab-pane fade" id="pane-neraca" role="tabpanel" aria-labelledby="tab-neraca" tabindex="0">
                    <div class="alert alert-info py-2">
                        Neraca menampilkan mutasi jurnal di dalam rentang tanggal terpilih, mengikuti perhitungan laporan saat ini.
                    </div>
                    <div class="report-state" id="state-neraca" aria-live="polite">
                        <div data-state="loading" class="text-center text-muted py-4" style="display:none">
                            <i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Memuat neraca...
                        </div>
                        <div data-state="empty" class="text-center text-muted py-4" style="display:none"></div>
                        <div data-state="error" class="alert alert-danger mb-0" style="display:none">
                            <span class="error-copy">Gagal memuat neraca.</span>
                            <button type="button" class="btn btn-sm btn-outline-danger ml-2" data-retry="neraca">Coba lagi</button>
                        </div>
                    </div>
                    <div id="neracaContent" style="display:none">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm mb-0">
                                <thead class="bg-light"><tr><th>Keterangan</th><th class="text-right">Jumlah</th></tr></thead>
                                <tbody id="neracaTableBody"></tbody>
                            </table>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12 col-md-4 mb-2"><div class="border rounded p-3"><div class="small text-muted">Total Aktiva</div><strong id="neracaAktiva"></strong></div></div>
                            <div class="col-12 col-md-4 mb-2"><div class="border rounded p-3"><div class="small text-muted">Total Pasiva</div><strong id="neracaPasiva"></strong></div></div>
                            <div class="col-12 col-md-4 mb-2"><div class="border rounded p-3"><div class="small text-muted">Selisih</div><strong id="neracaSelisih"></strong><div id="neracaStatus" class="mt-1"></div></div></div>
                        </div>
                    </div>
                </section>

                <section class="tab-pane fade" id="pane-jurnal" role="tabpanel" aria-labelledby="tab-jurnal" tabindex="0">
                    <div class="report-state" id="state-jurnal" aria-live="polite">
                        <div data-state="loading" class="text-center text-muted py-4" style="display:none">
                            <i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Memuat jurnal...
                        </div>
                        <div data-state="empty" class="text-center text-muted py-4" style="display:none"></div>
                        <div data-state="error" class="alert alert-danger mb-0" style="display:none">
                            <span class="error-copy">Gagal memuat jurnal.</span>
                            <button type="button" class="btn btn-sm btn-outline-danger ml-2" data-retry="jurnal">Coba lagi</button>
                        </div>
                    </div>
                    <div class="table-responsive" id="jurnalContent" style="display:none">
                        <table class="table table-bordered table-hover table-sm mb-0">
                            <thead class="bg-light"><tr>
                                <th>Asal Data</th><th>Tanggal</th><th>Keterangan</th><th>No Jurnal</th>
                                <th>Kode Debet</th><th>Nama Debet</th><th>Kode Kredit</th><th>Nama Kredit</th>
                                <th class="text-right">Nilai Debet</th><th class="text-right">Nilai Kredit</th>
                            </tr></thead>
                            <tbody id="jurnalTableBody"></tbody>
                            <tfoot class="bg-light font-weight-bold"><tr>
                                <td colspan="8" class="text-right">Total</td>
                                <td class="text-right" id="jurnalDebet"></td><td class="text-right" id="jurnalKredit"></td>
                            </tr><tr><td colspan="8" class="text-right">Saldo Akhir</td><td colspan="2" class="text-right" id="jurnalSaldo"></td></tr></tfoot>
                        </table>
                    </div>
                </section>

                <section class="tab-pane fade" id="pane-bukubesar" role="tabpanel" aria-labelledby="tab-bukubesar" tabindex="0">
                    <div class="report-state" id="state-bukubesar" aria-live="polite">
                        <div data-state="loading" class="text-center text-muted py-4" style="display:none">
                            <i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Memuat buku besar...
                        </div>
                        <div data-state="empty" class="text-center text-muted py-4" style="display:none"></div>
                        <div data-state="error" class="alert alert-danger mb-0" style="display:none">
                            <span class="error-copy">Gagal memuat buku besar.</span>
                            <button type="button" class="btn btn-sm btn-outline-danger ml-2" data-retry="bukubesar">Coba lagi</button>
                        </div>
                    </div>
                    <div class="table-responsive" id="bukubesarContent" style="display:none">
                        <table class="table table-bordered table-hover table-sm mb-0">
                            <thead class="bg-light"><tr>
                                <th>Tanggal</th><th>No Jurnal</th><th>Uraian</th><th>Referensi</th>
                                <th class="text-right">Debet</th><th class="text-right">Kredit</th><th class="text-right">Saldo Akhir</th>
                            </tr></thead>
                            <tbody id="bukubesarTableBody"></tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .dashboard-metric { border-left: .25rem solid #4e73df; }
        .report-tabs-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .report-tabs-scroll .nav-tabs { min-width: max-content; }
        .report-tabs-scroll .nav-link { white-space: nowrap; }
        .report-tabs-scroll .nav-link:focus-visible,
        #formFilter button:focus-visible,
        #btnPdf:focus-visible,
        #btnExcel:focus-visible { outline: 3px solid #f6c23e; outline-offset: 2px; }
        .report-state [data-state="error"] .error-copy { display: inline-block; }
        @media (max-width: 575.98px) {
            .report-tabs-scroll .nav-tabs { border-bottom: 0; }
            #jurnalContent table, #bukubesarContent table { min-width: 1100px; }
        }
    </style>
@endpush

@push('scripts')
    <script>
        window.dashboardLaporanKeuangan = {
            urls: @json($reportUrls),
            today: @json($today),
            initialStart: @json($tglAwal),
            initialEnd: @json($tglAkhir)
        };

        $(function() {
            const config = window.dashboardLaporanKeuangan;
            const urls = config.urls;
            const paneContents = {
                labarugi: '#profitSummaryContent',
                rincian: '#detailTableWrapper',
                neraca: '#neracaContent',
                jurnal: '#jurnalContent',
                bukubesar: '#bukubesarContent'
            };
            const reportSource = {
                labarugi: 'labarugi',
                rincian: 'labarugi',
                neraca: 'neraca',
                jurnal: 'jurnal',
                bukubesar: 'bukubesar'
            };
            let appliedStart = config.initialStart;
            let appliedEnd = config.initialEnd;
            let appliedObject = $('#jAkun').val() || '';
            let activeReport = 'labarugi';
            let responseCache = Object.create(null);
            let pendingRequests = Object.create(null);

            function todayParts() {
                return config.today.split('-').map(Number);
            }

            function isoDate(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return year + '-' + month + '-' + day;
            }

            function formatDate(value) {
                if (!value) return '';
                const parts = value.split('-').map(Number);
                if (parts.length !== 3 || parts.some(Number.isNaN)) return value;
                return new Date(parts[0], parts[1] - 1, parts[2]).toLocaleDateString('id-ID', {
                    day: '2-digit', month: 'long', year: 'numeric'
                });
            }

            function periodLabel() {
                return formatDate(appliedStart) + ' – ' + formatDate(appliedEnd);
            }

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function cacheKey(report) {
                const source = reportSource[report];
                const object = source === 'bukubesar' ? appliedObject : '';
                return [source, appliedStart, appliedEnd, object].join('|');
            }

            function reportParams(report) {
                const params = { jTglAwal: appliedStart, jTglAkhir: appliedEnd };
                if (reportSource[report] === 'bukubesar' && appliedObject) {
                    params.jAkun = appliedObject;
                }
                return params;
            }

            function setReportState(report, state, message) {
                const $state = $('#state-' + report);
                $state.attr('aria-busy', state === 'loading' ? 'true' : 'false');
                $state.children('[data-state]').hide();
                $(paneContents[report]).hide();
                if (!state) return;

                const $activeState = $state.children('[data-state="' + state + '"]');
                if (state === 'empty' && message) {
                    $activeState.text(message);
                } else if (state === 'error' && message) {
                    $activeState.find('.error-copy').text(message);
                }
                $activeState.show();
            }

            function setSummaryLoading() {
                $('#summaryPendapatan, #summaryBiaya, #summaryLaba').text('Memuat...');
                $('#summaryStatus').text('').removeClass('text-success text-danger');
                $('#periodPendapatan, #periodBiaya, #periodLaba').text('Memuat...');
                $('#periodLabaStatus').text('').removeClass('text-success text-danger');
            }

            function setSummaryError() {
                $('#summaryPendapatan, #summaryBiaya, #summaryLaba').text('Tidak tersedia');
                $('#summaryStatus').text('Gagal memuat data').addClass('text-danger').removeClass('text-success');
                $('#periodPendapatan, #periodBiaya, #periodLaba').text('Tidak tersedia');
                $('#periodLabaStatus').text('Gagal memuat data').addClass('text-danger').removeClass('text-success');
            }

            function renderSummary(response) {
                const pendapatan = response.tPendapatan || '0,00';
                const biaya = response.tBiaya || '0,00';
                const labaBersih = response.labaBersih || '0,00';
                const isProfit = response.laba === true || response.laba === 1;
                const statusClass = isProfit ? 'text-success' : 'text-danger';
                const statusText = isProfit ? 'Laba' : 'Rugi';

                $('#summaryPendapatan').text('Rp ' + pendapatan);
                $('#summaryBiaya').text('Rp ' + biaya);
                $('#summaryLaba').text('Rp ' + labaBersih).removeClass('text-success text-danger').addClass(statusClass);
                $('#summaryStatus').text(statusText).removeClass('text-success text-danger').addClass(statusClass);
                $('#periodPendapatan').text('Rp ' + pendapatan);
                $('#periodBiaya').text('Rp ' + biaya);
                $('#periodLaba').text('Rp ' + labaBersih).removeClass('text-success text-danger').addClass(statusClass);
                $('#periodLabaStatus').text(statusText).removeClass('text-success text-danger').addClass(statusClass);
            }

            function validDate(value) {
                if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;
                const parts = value.split('-').map(Number);
                const date = new Date(parts[0], parts[1] - 1, parts[2]);
                return date.getFullYear() === parts[0] && date.getMonth() === parts[1] - 1 && date.getDate() === parts[2];
            }

            function validatePeriod() {
                const start = $('#jTglAwal').val();
                const end = $('#jTglAkhir').val();
                let message = '';

                if (!start || !end) {
                    message = 'Isi tanggal awal dan tanggal akhir.';
                } else if (!validDate(start) || !validDate(end)) {
                    message = 'Tanggal tidak valid. Gunakan tanggal dengan format yang benar.';
                } else if (start > end) {
                    message = 'Tanggal awal tidak boleh melebihi tanggal akhir.';
                }

                $('#filterError').text(message).toggle(Boolean(message));
                return !message;
            }

            function clearReportStates() {
                Object.keys(paneContents).forEach(function(report) {
                    setReportState(report, null);
                });
            }

            function loadingPromise(report) {
                const key = cacheKey(report);
                if (responseCache[key]) {
                    renderReport(report, responseCache[key]);
                    return Promise.resolve(responseCache[key]);
                }

                setReportState(report, 'loading');
                if (!pendingRequests[key]) {
                    const source = reportSource[report];
                    const params = reportParams(report);
                    let requestPromise;
                    const xhr = $.ajax({ url: urls[source].load, type: 'GET', data: params, dataType: 'json' });
                    requestPromise = new Promise(function(resolve, reject) {
                        xhr.done(function(response) {
                            if (key === cacheKey(report)) responseCache[key] = response;
                            resolve(response);
                        });
                        xhr.fail(function(failedRequest) {
                            reject(failedRequest.responseJSON?.message || 'Gagal memuat data laporan.');
                        });
                        xhr.always(function() {
                            if (pendingRequests[key] === requestPromise) delete pendingRequests[key];
                        });
                    });
                    pendingRequests[key] = requestPromise;
                }

                return pendingRequests[key].then(function(response) {
                    if (key === cacheKey(report)) renderReport(report, response);
                    return response;
                }).catch(function(message) {
                    if (key === cacheKey(report)) {
                        if (reportSource[report] === 'labarugi') setSummaryError();
                        setReportState(report, 'error', message);
                    }
                    throw message;
                });
            }

            function loadReport(report) {
                return loadingPromise(report).catch(function() {});
            }

            function dateCell(value) {
                return escapeHtml(formatDate(String(value || '').slice(0, 10)) || '-');
            }

            function rowLabel(row) {
                const code = row.kodeTampil ? row.kodeTampil + ' ' : '';
                return code + (row.nama || '');
            }

            function renderLabaRugiDetail(response) {
                if (!Array.isArray(response.data) || response.data.length === 0) {
                    setReportState('rincian', 'empty', 'Konfigurasi item laporan laba rugi belum tersedia untuk periode ' + periodLabel() + '.');
                    return;
                }

                setReportState('rincian', null);
                const html = (response.data || []).map(function(row) {
                    const label = escapeHtml(rowLabel(row));
                    const amount = escapeHtml(row.saldo || '-');

                    if (row.type === 'header') {
                        return '<tr class="table-secondary font-weight-bold"><td colspan="2">' + label + '</td></tr>';
                    }
                    if (row.type === 'total') {
                        return '<tr class="font-weight-bold bg-light border-top"><td class="text-right">' + label +
                            '</td><td class="text-right">' + amount + '</td></tr>';
                    }

                    const indent = Math.max(0, Math.min(4, Number(row.indent) || 0));
                    const isObject = row.type === 'objek';
                    const padding = 1 + (indent * 1.25);
                    const style = 'padding-left:' + padding + 'rem';
                    const cellLabel = isObject ? '<small>' + label + '</small>' : label;
                    const cellAmount = isObject ? '<small>' + amount + '</small>' : amount;
                    return '<tr' + (isObject ? ' class="text-muted"' : '') + '><td style="' + style + '">' + cellLabel +
                        '</td><td class="text-right">' + cellAmount + '</td></tr>';
                }).join('');

                const isProfit = response.laba === true || response.laba === 1;
                const statusClass = isProfit ? 'text-success' : 'text-danger';
                const label = isProfit ? 'LABA BERSIH' : 'RUGI BERSIH';
                $('#detailTableBody').html(html + '<tr class="font-weight-bold ' + statusClass + '"><td class="text-right">' +
                    label + '</td><td class="text-right">' + escapeHtml(response.labaBersih || '-') + '</td></tr>');
                $('#detailTableWrapper').show();
            }

            function renderNeraca(response) {
                if (!Array.isArray(response.data) || response.data.length === 0) {
                    setReportState('neraca', 'empty', 'Konfigurasi item neraca belum tersedia untuk periode ' + periodLabel() + '.');
                    return;
                }

                const html = response.data.map(function(row) {
                    const label = escapeHtml(rowLabel(row));
                    const amount = escapeHtml(row.saldo || '-');
                    if (row.type === 'header') {
                        return '<tr class="table-secondary font-weight-bold"><td colspan="2">' + label + '</td></tr>';
                    }
                    if (row.type === 'total') {
                        return '<tr class="font-weight-bold bg-light border-top"><td class="text-right">' + label +
                            '</td><td class="text-right">' + amount + '</td></tr>';
                    }
                    const indent = Math.max(0, Math.min(4, Number(row.indent) || 0));
                    const padding = 1 + (indent * 1.25);
                    const isObject = row.type === 'objek';
                    return '<tr' + (isObject ? ' class="text-muted"' : '') + '><td style="padding-left:' + padding + 'rem">' +
                        (isObject ? '<small>' + label + '</small>' : label) + '</td><td class="text-right">' +
                        (isObject ? '<small>' + amount + '</small>' : amount) + '</td></tr>';
                }).join('');

                setReportState('neraca', null);
                $('#neracaTableBody').html(html);
                $('#neracaAktiva').text(response.tAktiva || '-');
                $('#neracaPasiva').text(response.tPasiva || '-');
                $('#neracaSelisih').text(response.selisih || '-');
                const balanced = response.seimbang === true || response.seimbang === 1;
                $('#neracaStatus').html(balanced
                    ? '<span class="badge badge-success">Seimbang</span>'
                    : '<span class="badge badge-danger">Tidak seimbang</span>');
                $('#neracaContent').show();
            }

            function renderJurnal(response) {
                if (!Array.isArray(response.data) || response.data.length === 0) {
                    setReportState('jurnal', 'empty', 'Tidak ada transaksi jurnal untuk periode ' + periodLabel() + '.');
                    return;
                }

                const fields = [
                    'jImportInfo', 'jTgl', 'jKeterangan', 'jNo', 'jRekDebetKode', 'jDebetNama',
                    'jRekKreditKode', 'jKreditNama', 'jDebetNilai', 'jKreditNilai'
                ];
                const html = response.data.map(function(row) {
                    return '<tr>' + fields.map(function(field, index) {
                        const value = field === 'jTgl' ? dateCell(row[field]) : escapeHtml(row[field] || '-');
                        return '<td' + (index >= 8 ? ' class="text-right"' : '') + '>' + value + '</td>';
                    }).join('') + '</tr>';
                }).join('');

                setReportState('jurnal', null);
                $('#jurnalTableBody').html(html);
                $('#jurnalDebet').text(response.tDebet || '-');
                $('#jurnalKredit').text(response.tKredit || '-');
                $('#jurnalSaldo').text(response.saldoAkhir || '-');
                $('#jurnalContent').show();
            }

            function renderBukuBesar(response) {
                if (!Array.isArray(response.data) || response.data.length === 0) {
                    const suffix = appliedObject ? ' untuk objek ' + appliedObject : '';
                    setReportState('bukubesar', 'empty', 'Tidak ada transaksi buku besar' + suffix + ' pada periode ' + periodLabel() + '.');
                    return;
                }

                const html = response.data.map(function(section) {
                    const entries = Array.isArray(section.rows) ? section.rows : [];
                    const rows = entries.map(function(row) {
                        return '<tr>' +
                            '<td>' + dateCell(row.jTgl) + '</td>' +
                            '<td>' + escapeHtml(row.jNo || '-') + '</td>' +
                            '<td>' + escapeHtml(row.uraian || '-') + '</td>' +
                            '<td>' + escapeHtml(row.ref || '-') + '</td>' +
                            '<td class="text-right">' + escapeHtml(row.debet || '-') + '</td>' +
                            '<td class="text-right">' + escapeHtml(row.kredit || '-') + '</td>' +
                            '<td class="text-right">' + escapeHtml(row.saldo || '-') + '</td>' +
                            '</tr>';
                    }).join('');

                    return '<tr class="table-secondary font-weight-bold"><td colspan="7">' +
                        escapeHtml(section.kode || '') + ' — ' + escapeHtml(section.nama || '') + '</td></tr>' +
                        '<tr class="font-weight-bold"><td colspan="4" class="text-right">Saldo Awal</td>' +
                        '<td class="text-right">' + escapeHtml(section.saldoAwalD || '-') + '</td>' +
                        '<td class="text-right">' + escapeHtml(section.saldoAwalK || '-') + '</td>' +
                        '<td class="text-right">' + escapeHtml(section.saldoAwal || '-') + '</td></tr>' + rows +
                        '<tr class="font-weight-bold bg-light"><td colspan="4" class="text-right">Jumlah</td>' +
                        '<td class="text-right">' + escapeHtml(section.tDebet || '-') + '</td>' +
                        '<td class="text-right">' + escapeHtml(section.tKredit || '-') + '</td>' +
                        '<td class="text-right">' + escapeHtml(section.saldoAkhir || '-') + '</td></tr>';
                }).join('');

                const total = '<tr class="font-weight-bold table-primary"><td colspan="4" class="text-right">Total Keseluruhan</td>' +
                    '<td class="text-right">' + escapeHtml(response.tDebet || '-') + '</td>' +
                    '<td class="text-right">' + escapeHtml(response.tKredit || '-') + '</td>' +
                    '<td class="text-right">' + escapeHtml(response.saldoAkhir || '-') + '</td></tr>';

                setReportState('bukubesar', null);
                $('#bukubesarTableBody').html(html + total);
                $('#bukubesarContent').show();
            }

            function renderReport(report, response) {
                if (reportSource[report] === 'labarugi') renderSummary(response);

                if (report === 'labarugi') {
                    if (!Array.isArray(response.data) || response.data.length === 0) {
                        setReportState('labarugi', 'empty', 'Konfigurasi item laporan laba rugi belum tersedia untuk periode ' + periodLabel() + '.');
                        return;
                    }
                    setReportState('labarugi', null);
                    $('#profitSummaryContent').show();
                } else if (report === 'rincian') {
                    renderLabaRugiDetail(response);
                } else if (report === 'neraca') {
                    renderNeraca(response);
                } else if (report === 'jurnal') {
                    renderJurnal(response);
                } else if (report === 'bukubesar') {
                    renderBukuBesar(response);
                }
            }

            function applyQuickPeriod(value) {
                const parts = todayParts();
                const today = new Date(parts[0], parts[1] - 1, parts[2]);
                let start = $('#jTglAwal').val();
                let end = $('#jTglAkhir').val();

                if (value === 'this-month') {
                    start = isoDate(new Date(parts[0], parts[1] - 1, 1));
                    end = isoDate(new Date(parts[0], parts[1], 0));
                } else if (value === 'last-month') {
                    start = isoDate(new Date(parts[0], parts[1] - 2, 1));
                    end = isoDate(new Date(parts[0], parts[1] - 1, 0));
                } else if (value === 'this-year') {
                    start = isoDate(new Date(parts[0], 0, 1));
                    end = isoDate(today);
                }

                if (value !== 'custom') {
                    $('#jTglAwal').val(start);
                    $('#jTglAkhir').val(end);
                }
            }

            function applyPeriod() {
                if (!validatePeriod()) return;
                appliedStart = $('#jTglAwal').val();
                appliedEnd = $('#jTglAkhir').val();
                responseCache = Object.create(null);
                clearReportStates();
                setSummaryLoading();
                $('#appliedPeriod').text(periodLabel());

                const $button = $('#btnTampilkan').prop('disabled', true);
                const reports = activeReport === 'labarugi' ? ['labarugi'] : ['labarugi', activeReport];
                Promise.all(reports.map(loadReport)).finally(function() {
                    $button.prop('disabled', false);
                });
            }

            function openExport(format) {
                const source = reportSource[activeReport];
                const params = reportParams(activeReport);
                const query = $.param(params);
                window.open(urls[source][format] + '?' + query, '_blank', 'noopener');
            }

            $('#formFilter').on('submit', function(event) {
                event.preventDefault();
                applyPeriod();
            });

            $('#quickPeriod').on('change', function() {
                applyQuickPeriod(this.value);
                $('#filterError').hide();
            });

            $('#jTglAwal, #jTglAkhir').on('change', function() {
                $('#quickPeriod').val('custom');
                $('#filterError').hide();
            });

            $('#btnPdf').on('click', function() { openExport('pdf'); });
            $('#btnExcel').on('click', function() { openExport('excel'); });

            $('#reportTabs').on('shown.bs.tab', '[data-toggle="tab"]', function(event) {
                activeReport = $(event.target).attr('aria-controls').replace('pane-', '');
                $('#bookFilterPanel').toggle(activeReport === 'bukubesar');
                loadReport(activeReport);
            });

            $('#goToDetail').on('click', function() {
                $('#tab-rincian').tab('show');
            });

            $('[data-retry]').on('click', function() {
                loadReport($(this).data('retry'));
            });

            $('#jAkun').on('change', function() {
                appliedObject = $(this).val() || '';
                if (activeReport === 'bukubesar') loadReport('bukubesar');
            });

            $('#appliedPeriod').text(periodLabel());
            $('#bookFilterPanel').hide();
            loadReport('labarugi');
        });
    </script>
@endpush
