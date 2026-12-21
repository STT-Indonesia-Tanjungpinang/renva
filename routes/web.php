<?php

use App\Http\Controllers\ArahKebijakanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IkuController;
use App\Http\Controllers\InstitutionSettingController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PohonKinerjaController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RealisasiKinerjaController;
use App\Http\Controllers\RelasiController;
use App\Http\Controllers\RenstraController;
use App\Http\Controllers\RincianController;
use App\Http\Controllers\RipController;
use App\Http\Controllers\RipMasterController;
use App\Http\Controllers\RipProyeksiController;
use App\Http\Controllers\SasaranController;
use App\Http\Controllers\StrategiController;
use App\Http\Controllers\SubKegiatanController;
use App\Http\Controllers\SumberDanaController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UrusanController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('pohon-kinerja', PohonKinerjaController::class)->name('pohon.index');

    Route::get('pengaturan/institusi', [InstitutionSettingController::class, 'edit'])->name('institution.edit');
    Route::post('pengaturan/institusi', [InstitutionSettingController::class, 'update'])->name('institution.update');

    Route::get('master/units', [UnitController::class, 'index'])->name('units.index');
    Route::post('master/units', [UnitController::class, 'store'])->name('units.store');
    Route::put('master/units/{unit}', [UnitController::class, 'update'])->name('units.update');
    Route::delete('master/units/{unit}', [UnitController::class, 'destroy'])->name('units.destroy');

    Route::get('master/ikus', [IkuController::class, 'index'])->name('iku.index');
    Route::post('master/ikus', [IkuController::class, 'store'])->name('iku.store');
    Route::put('master/ikus/{iku}', [IkuController::class, 'update'])->name('iku.update');
    Route::delete('master/ikus/{iku}', [IkuController::class, 'destroy'])->name('iku.destroy');

    Route::get('master/urusans', [UrusanController::class, 'index'])->name('urusan.index');
    Route::post('master/urusans', [UrusanController::class, 'store'])->name('urusan.store');
    Route::put('master/urusans/{urusan}', [UrusanController::class, 'update'])->name('urusan.update');
    Route::delete('master/urusans/{urusan}', [UrusanController::class, 'destroy'])->name('urusan.destroy');
    Route::post('master/urusans/{urusan}/bidang', [UrusanController::class, 'storeBidang'])->name('urusan.bidang.store');
    Route::put('master/bidang-urusans/{bidangUrusan}', [UrusanController::class, 'updateBidang'])->name('urusan.bidang.update');
    Route::delete('master/bidang-urusans/{bidangUrusan}', [UrusanController::class, 'destroyBidang'])->name('urusan.bidang.destroy');

    Route::get('master/visi', [RipMasterController::class, 'visi'])->name('visi.index');
    Route::get('master/misi', [RipMasterController::class, 'misi'])->name('misi.index');
    Route::get('master/tujuan', [RipMasterController::class, 'tujuan'])->name('tujuan.index');
    Route::get('master/sasaran', [RipMasterController::class, 'sasaran'])->name('sasaran.index');
    Route::get('master/strategi', [RipMasterController::class, 'strategi'])->name('strategi.index');
    Route::get('master/arah-kebijakan', [RipMasterController::class, 'arahKebijakan'])->name('arah-kebijakan.index');

    Route::get('relasi/program-kebijakan', [RelasiController::class, 'programKebijakan'])->name('relasi.program-kebijakan');
    Route::get('relasi/indikator-tujuan', [RelasiController::class, 'indikatorTujuan'])->name('relasi.indikator-tujuan');
    Route::get('relasi/indikator-sasaran', [RelasiController::class, 'indikatorSasaran'])->name('relasi.indikator-sasaran');
    Route::get('relasi/indikator-program', [RelasiController::class, 'indikatorProgram'])->name('relasi.indikator-program');
    Route::put('relasi/program/{program}/indikator', [RelasiController::class, 'syncProgramIku'])->name('relasi.program-iku');
    Route::get('relasi/pagu-program', [RelasiController::class, 'paguProgram'])->name('relasi.pagu-program');

    Route::get('realisasi/indikator-tujuan', [RealisasiKinerjaController::class, 'indikatorTujuan'])->name('realisasi.indikator-tujuan');
    Route::get('realisasi/indikator-sasaran', [RealisasiKinerjaController::class, 'indikatorSasaran'])->name('realisasi.indikator-sasaran');
    Route::post('realisasi/indikator/{sasaranIndikator}', [RealisasiKinerjaController::class, 'storeIndikator'])->name('realisasi.indikator.store');
    Route::get('realisasi/urusan/indikator-program', [RealisasiKinerjaController::class, 'indikatorProgramUrusan'])->name('realisasi.urusan.indikator-program');
    Route::get('realisasi/urusan/pagu-program', [RealisasiKinerjaController::class, 'paguProgramUrusan'])->name('realisasi.urusan.pagu-program');
    Route::get('realisasi/unit/indikator-program', [RealisasiKinerjaController::class, 'indikatorProgramUnit'])->name('realisasi.unit.indikator-program');
    Route::get('realisasi/unit/pagu-program', [RealisasiKinerjaController::class, 'paguProgramUnit'])->name('realisasi.unit.pagu-program');
    Route::get('laporan/tahunan', [RealisasiKinerjaController::class, 'laporanTahunan'])->name('laporan.tahunan');

    Route::get('master/rip', [RipController::class, 'index'])->name('rip.index');
    Route::post('master/rip', [RipController::class, 'store'])->name('rip.store');
    Route::get('master/rip/{rip}', [RipController::class, 'show'])->name('rip.show');
    Route::put('master/rip/{rip}', [RipController::class, 'update'])->name('rip.update');
    Route::delete('master/rip/{rip}', [RipController::class, 'destroy'])->name('rip.destroy');
    Route::post('master/rip/{rip}/tahapan', [RipController::class, 'storeTahapan'])->name('rip.tahapan.store');
    Route::put('master/rip-tahapan/{tahapan}', [RipController::class, 'updateTahapan'])->name('rip.tahapan.update');
    Route::delete('master/rip-tahapan/{tahapan}', [RipController::class, 'destroyTahapan'])->name('rip.tahapan.destroy');
    Route::post('master/rip/{rip}/misi', [RipController::class, 'storeMisi'])->name('rip.misi.store');
    Route::put('master/misi/{misi}', [RipController::class, 'updateMisi'])->name('misi.update');
    Route::delete('master/misi/{misi}', [RipController::class, 'destroyMisi'])->name('misi.destroy');
    Route::post('master/misi/{misi}/tujuan', [RipController::class, 'storeTujuan'])->name('misi.tujuan.store');
    Route::put('master/tujuan/{tujuan}', [RipController::class, 'updateTujuan'])->name('tujuan.update');
    Route::delete('master/tujuan/{tujuan}', [RipController::class, 'destroyTujuan'])->name('tujuan.destroy');
    Route::post('master/rip-tahapan/{tahapan}/milestone', [RipController::class, 'storeMilestone'])->name('rip.milestone.store');
    Route::delete('master/rip-milestone/{milestone}', [RipController::class, 'destroyMilestone'])->name('rip.milestone.destroy');

    Route::post('master/tujuan/{tujuan}/sasaran', [SasaranController::class, 'store'])->name('sasaran.store');
    Route::put('master/sasaran/{sasaran}', [SasaranController::class, 'update'])->name('sasaran.update');
    Route::delete('master/sasaran/{sasaran}', [SasaranController::class, 'destroy'])->name('sasaran.destroy');
    Route::post('master/sasaran/{sasaran}/indikator', [SasaranController::class, 'attachIku'])->name('sasaran.iku.attach');
    Route::delete('master/sasaran-indikator/{sasaranIndikator}', [SasaranController::class, 'detachIku'])->name('sasaran.iku.detach');
    Route::post('master/sasaran-indikator/{sasaranIndikator}/target', [SasaranController::class, 'storeTarget'])->name('sasaran.iku.target');

    Route::post('master/misi/{misi}/strategi', [StrategiController::class, 'store'])->name('strategi.store');
    Route::put('master/strategi/{strategi}', [StrategiController::class, 'update'])->name('strategi.update');
    Route::delete('master/strategi/{strategi}', [StrategiController::class, 'destroy'])->name('strategi.destroy');

    Route::post('master/rip/{rip}/arah-kebijakan', [ArahKebijakanController::class, 'store'])->name('arah-kebijakan.store');
    Route::put('master/arah-kebijakan/{arahKebijakan}', [ArahKebijakanController::class, 'update'])->name('arah-kebijakan.update');
    Route::delete('master/arah-kebijakan/{arahKebijakan}', [ArahKebijakanController::class, 'destroy'])->name('arah-kebijakan.destroy');
    Route::put('master/arah-kebijakan/{arahKebijakan}/programs', [ArahKebijakanController::class, 'syncPrograms'])->name('arah-kebijakan.programs');

    Route::post('master/rip/{rip}/proyeksi-pendapatan', [RipProyeksiController::class, 'storePendapatan'])->name('rip.proyeksi.pendapatan.store');
    Route::delete('master/rip-proyeksi-pendapatan/{proyeksi}', [RipProyeksiController::class, 'destroyPendapatan'])->name('rip.proyeksi.pendapatan.destroy');
    Route::post('master/rip/{rip}/proyeksi-sumber-dana', [RipProyeksiController::class, 'storeSumberDana'])->name('rip.proyeksi.sumber.store');
    Route::delete('master/rip-proyeksi-sumber-dana/{proyeksi}', [RipProyeksiController::class, 'destroySumberDana'])->name('rip.proyeksi.sumber.destroy');
    Route::post('master/rip/{rip}/alokasi-anggaran', [RipProyeksiController::class, 'storeAlokasi'])->name('rip.alokasi.store');
    Route::delete('master/rip-alokasi-anggaran/{alokasi}', [RipProyeksiController::class, 'destroyAlokasi'])->name('rip.alokasi.destroy');

    Route::get('master/renstra', [RenstraController::class, 'index'])->name('renstra.index');
    Route::post('master/renstra', [RenstraController::class, 'store'])->name('renstra.store');
    Route::delete('master/renstra/{renstra}', [RenstraController::class, 'destroy'])->name('renstra.destroy');

    Route::get('master/programs', [ProgramController::class, 'index'])->name('programs.index');
    Route::post('master/programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::delete('master/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');
    Route::post('master/programs/{program}/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::put('master/kegiatan/{kegiatan}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('master/kegiatan/{kegiatan}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');
    Route::post('master/sub-kegiatan/{subKegiatan}/rincian', [RincianController::class, 'store'])->name('rincian.store');
    Route::put('master/rincian/{rincian}', [RincianController::class, 'update'])->name('rincian.update');
    Route::delete('master/rincian/{rincian}', [RincianController::class, 'destroy'])->name('rincian.destroy');
    Route::post('master/rincian/{rincian}/sub-rincian', [RincianController::class, 'storeSub'])->name('sub-rincian.store');
    Route::put('master/sub-rincian/{subRincian}', [RincianController::class, 'updateSub'])->name('sub-rincian.update');
    Route::delete('master/sub-rincian/{subRincian}', [RincianController::class, 'destroySub'])->name('sub-rincian.destroy');

    Route::get('master/periode', [PeriodeController::class, 'index'])->name('periode.index');
    Route::post('master/periode', [PeriodeController::class, 'store'])->name('periode.store');
    Route::delete('master/periode/{periode}', [PeriodeController::class, 'destroy'])->name('periode.destroy');

    Route::get('master/sumber-dana', [SumberDanaController::class, 'index'])->name('sumber-dana.index');
    Route::post('master/sumber-dana', [SumberDanaController::class, 'store'])->name('sumber-dana.store');
    Route::delete('master/sumber-dana/{sumberDana}', [SumberDanaController::class, 'destroy'])->name('sumber-dana.destroy');

    Route::get('users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('users', [UserManagementController::class, 'store'])->name('users.store');
    Route::delete('users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    Route::get('rkat', [SubKegiatanController::class, 'index'])->name('rkat.index');
    Route::post('rkat', [SubKegiatanController::class, 'store'])->name('rkat.store');
    Route::delete('rkat/{subKegiatan}', [SubKegiatanController::class, 'destroy'])->name('rkat.destroy');

    Route::get('monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
    Route::post('monitoring', [MonitoringController::class, 'store'])->name('monitoring.store');
});

require __DIR__.'/settings.php';
