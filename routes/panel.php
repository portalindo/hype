<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Panel\AuthController;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\DataWebsiteController;
use App\Http\Controllers\Panel\ParamKontrakController;
use App\Http\Controllers\Panel\SlidersController;
use App\Http\Controllers\Panel\ArticlesController;
use App\Http\Controllers\Panel\VideosController;
use App\Http\Controllers\Panel\ContactsController;
use App\Http\Controllers\Panel\MyProfileController;
use App\Http\Controllers\Panel\EditProfileController;
use App\Http\Controllers\Panel\UsersController;
use App\Http\Controllers\Panel\UsersManagementController;
use App\Http\Controllers\Panel\DocumentContractController;
use App\Http\Controllers\Panel\AssetController;
use App\Http\Controllers\Panel\PendapatanController;
use App\Http\Controllers\Panel\StatusPendapatanController;
use App\Http\Controllers\Panel\SettingsPendapatanController;
use App\Http\Controllers\Panel\SettingsCodeController;
use App\Http\Controllers\Panel\UploadCSVController;
use App\Http\Controllers\Panel\WithDrawController;
use App\Http\Controllers\Panel\NotifController;
use App\Http\Controllers\Panel\SettingsEmailController;
use App\Http\Controllers\Panel\Report\ReportWithDrawController;
use App\Http\Controllers\Panel\Report\ReportPajakController;
use App\Http\Controllers\Panel\Report\ReportKeuntunganController;
use App\Http\Controllers\Panel\Report\ReportRegisterController;
use App\Http\Controllers\Panel\Report\ReportAssetController;
use App\Http\Controllers\Panel\ThemeController;

Route::group(['prefix' => 'panel'], function () {
    Route::get('/register/', [AuthController::class, 'register'])->name('panel.register');
    Route::post('/register/proses/', [AuthController::class, 'prosesRegister'])->name('panel.register.proses');
    Route::post('/update-isverif/', [AuthController::class, 'updateIsverif'])->name('panel.updateIsverif');
    Route::post('/resend-aktivasi/', [AuthController::class, 'resendAktivasi'])->name('panel.resendAktivasi');
    Route::post('/send-forgot-password/', [AuthController::class, 'sendForgotPassword'])->name('panel.sendForgotPassword');
    Route::get('/confirm-forgot-password/', [AuthController::class, 'confirmForgotPassword'])->name('panel.confirmForgotPassword');
    Route::post('/change-password/', [AuthController::class, 'changePassword'])->name('panel.changePassword');
    Route::get('/login/', [AuthController::class, 'login'])->name('panel.login');
    Route::post('/login/proses/', [AuthController::class, 'prosesLogin'])->name('panel.proses');
});

Route::group(['prefix' => 'panel', 'middleware' => 'AuthPanel'], function () {


    Route::post('/login/to-composer/{id}/', [AuthController::class, 'loginToComposer'])->name('panel.proses.loginToComposer');
    Route::post('/login/to-admin/', [AuthController::class, 'loginToAdmin'])->name('panel.proses.loginToAdmin');

    Route::get('/dashboard/', [DashboardController::class, 'index'])->name('panel.dashboard');
    Route::get('/dashboard/chart-bar/', [DashboardController::class, 'chartBar'])->name('panel.dashboard.chartBar');

    Route::get('/data-website/', [DataWebsiteController::class, 'index'])->name('panel.datawebsite');
    Route::post('/data-website/update/', [DataWebsiteController::class, 'update'])->name('panel.datawebsite.update');

    Route::get('/data-param-kontrak/', [ParamKontrakController::class, 'index'])->name('panel.paramkontrak');
    Route::post('/data-param-kontrak/update/', [ParamKontrakController::class, 'update'])->name('panel.paramkontrak.update');

    Route::get('/settings-pendapatan/percent-composer/', [SettingsPendapatanController::class, 'percentComposer'])->name('panel.settings_pendapatan.percentComposer');
    Route::put('/settings-pendapatan/percent-composer/update/{id}', [SettingsPendapatanController::class, 'updatePercentComposer'])->name('panel.settings_pendapatan.percentComposer.update');
    Route::get('/settings-pendapatan/percent-composer/data/', [SettingsPendapatanController::class, 'dataPercentComposer'])->name('panel.settings_pendapatan.percentComposer.data');

    Route::get('/settings-pendapatan/percent-default/', [SettingsPendapatanController::class, 'percentDefault'])->name('panel.settings_pendapatan.percentDefault');
    Route::post('/settings-pendapatan/percent-default/update/', [SettingsPendapatanController::class, 'updatePercentDefault'])->name('panel.settings_pendapatan.percentDefault.update');

    Route::get('/settings-pendapatan/withdraw/', [SettingsPendapatanController::class, 'withdraw'])->name('panel.settings_pendapatan.withdraw');
    Route::post('/settings-pendapatan/withdraw/update/', [SettingsPendapatanController::class, 'updateWithDraw'])->name('panel.settings_pendapatan.updateWithDraw.update');

    Route::get('/settings-code/', [SettingsCodeController::class, 'index'])->name('panel.settings_code');
    Route::post('/settings-code/update/', [SettingsCodeController::class, 'update'])->name('panel.settings_code.update');

    Route::get('/edit-profile/', [EditProfileController::class, 'index'])->name('panel.editprofile');
    Route::post('/edit-profile/update/', [EditProfileController::class, 'update'])->name('panel.editprofile.update');

    Route::get('/myprofile/', [MyProfileController::class, 'index'])->name('panel.myprofile');
    Route::post('/myprofile/update/', [MyProfileController::class, 'update'])->name('panel.myprofile.update');
    Route::get('/myprofile/download/', [MyProfileController::class, 'download'])->name('panel.myprofile.download');
    Route::get('/myprofile/label-status-verif/', [MyProfileController::class, 'labelStatusVerif'])->name('panel.myprofile.labelStatusVerif');
    Route::post('/myprofile/proses-bantuan/', [MyProfileController::class, 'prosesBantuan'])->name('panel.myprofile.prosesBantuan');

    Route::get('/sliders/', [SlidersController::class, 'index'])->name('panel.sliders');
    Route::get('/sliders/data/', [SlidersController::class, 'data'])->name('panel.sliders.data');
    Route::post('/sliders/post-data/', [SlidersController::class, 'postData'])->name('panel.sliders.postData');
    Route::put('/sliders/edit-data/{id}', [SlidersController::class, 'editData'])->name('panel.sliders.editData');
    Route::delete('/sliders/delete-data/{id}', [SlidersController::class, 'deleteData'])->name('panel.sliders.deleteData');

    Route::get('/articles/', [ArticlesController::class, 'index'])->name('panel.articles');
    Route::get('/articles/data/', [ArticlesController::class, 'data'])->name('panel.articles.data');
    Route::post('/articles/post-data/', [ArticlesController::class, 'postData'])->name('panel.articles.postData');
    Route::get('/articles/get-content/{id}', [ArticlesController::class, 'getContent'])->name('panel.articles.getContent');
    Route::put('/articles/edit-data/{id}', [ArticlesController::class, 'editData'])->name('panel.articles.editData');
    Route::delete('/articles/delete-data/{id}', [ArticlesController::class, 'deleteData'])->name('panel.articles.deleteData');

    Route::get('/users-management/', [UsersManagementController::class, 'index'])->name('panel.usersmanagement');
    Route::get('/users-management/data/', [UsersManagementController::class, 'data'])->name('panel.usersmanagement.data');
    Route::post('/users-management/post-data/', [UsersManagementController::class, 'postData'])->name('panel.usersmanagement.postData');
    Route::put('/users-management/edit-data/{id}', [UsersManagementController::class, 'editData'])->name('panel.usersmanagement.editData');
    Route::delete('/users-management/delete-data/{id}', [UsersManagementController::class, 'deleteData'])->name('panel.usersmanagement.deleteData');

    Route::get('/users/', [UsersController::class, 'index'])->name('panel.users');
    Route::post('/users/post-data/', [UsersController::class, 'postData'])->name('panel.users.postData');
    Route::get('/users/data/', [UsersController::class, 'data'])->name('panel.users.data');
    Route::put('/users/update-verifikasi/', [UsersController::class, 'updateVerifikasi'])->name('panel.users.updateVerifikasi');
    Route::put('/users/update-copy-contract/', [UsersController::class, 'updateCopyContract'])->name('panel.users.updateCopyContract');
    Route::post('/users/update-pragita-composer-id/{id}', [UsersController::class, 'updatePragitaComposerID'])->name('panel.users.updatePragitaComposerID');
    Route::delete('/users/delete-data/{id}', [UsersController::class, 'deleteData'])->name('panel.users.deleteData');
    Route::put('/users/update-data/{id}', [UsersController::class, 'updateData'])->name('panel.users.updateData');
    Route::post('/users/send-to-email/', [UsersController::class, 'sendToEmail'])->name('panel.users.sendToEmail');

    Route::get('/pendapatan/', [PendapatanController::class, 'index'])->name('panel.pendapatan');
    Route::get('/pendapatan/data-perbulan/', [PendapatanController::class, 'dataPerbulan'])->name('panel.pendapatan.dataPerbulan');
    Route::get('/pendapatan/data-percomposer/', [PendapatanController::class, 'dataPerComposer'])->name('panel.pendapatan.dataPerComposer');
    Route::get('/pendapatan/data-detailcomposer/', [PendapatanController::class, 'dataDetailComposer'])->name('panel.pendapatan.dataDetailComposer');
    Route::post('/pendapatan/postdata/', [PendapatanController::class, 'postData'])->name('panel.pendapatan.postData');
    Route::put('/pendapatan/update-percent/{id}', [PendapatanController::class, 'updatePercent'])->name('panel.pendapatan.updatePercent');
    Route::delete('/pendapatan/deletedata/{id}', [PendapatanController::class, 'deleteData'])->name('panel.pendapatan.deleteData');
    Route::put('/pendapatan/upload-dokumen-pph23/{users_id}', [PendapatanController::class, 'uploadDokumenPPH23'])->name('panel.pendapatan.uploadDokumenPPH23');
    Route::post('/pendapatan/upload-csv/', [PendapatanController::class, 'uploadCSV'])->name('panel.pendapatan.uploadCSV');

    Route::get('/data-pajak/', [PendapatanController::class, 'index'])->name('panel.datapajak');
    Route::get('/status-pendapatan/', [StatusPendapatanController::class, 'index'])->name('panel.statuspendapatan');
    Route::get('/status-pendapatan/data', [StatusPendapatanController::class, 'data'])->name('panel.statuspendapatan.data');
    Route::put('/status-pendapatan/request-wd', [StatusPendapatanController::class, 'requestWD'])->name('panel.statuspendapatan.requestWD');
    Route::put('/status-pendapatan/konfirmasi-wd/{id}', [StatusPendapatanController::class, 'konfirmasiWD'])->name('panel.statuspendapatan.konfirmasiWD');

    Route::get('/upload-csv-pendapatan-composer/', [UploadCSVController::class, 'index'])->name('panel.uploadCSVPendapatanComposer');
    Route::post('/upload-csv-pendapatan-composer/post-data/', [UploadCSVController::class, 'postData'])->name('panel.uploadCSVPendapatanComposer.postData');
    Route::get('/upload-csv-pendapatan-composer/riwayat-terakhir-upload/', [UploadCSVController::class, 'riwayatTerakhirUpload'])->name('panel.uploadCSVPendapatanComposer.riwayatTerakhirUpload');
    Route::delete('/upload-csv-pendapatan-composer/hapus-pendapatan-csv/', [UploadCSVController::class, 'hapusPendapatanCSV'])->name('panel.uploadCSVPendapatanComposer.hapusPendapatanCSV');

    Route::get('/document-contract/', [DocumentContractController::class, 'index'])->name('panel.document-contract');
    Route::get('/document-contract/data/', [DocumentContractController::class, 'data'])->name('panel.document-contract.data');
    Route::get('/document-contract/get-data-users/', [DocumentContractController::class, 'getDataUsers'])->name('panel.document-contract.getDataUsers');
    Route::post('/document-contract/post-data/', [DocumentContractController::class, 'postData'])->name('panel.document-contract.postData');
    Route::get('/document-contract/get-content/{id}', [DocumentContractController::class, 'getContent'])->name('panel.document-contract.getContent');
    Route::put('/document-contract/edit-data/{id}', [DocumentContractController::class, 'editData'])->name('panel.document-contract.editData');
    Route::delete('/document-contract/delete-data/{id}', [DocumentContractController::class, 'deleteData'])->name('panel.document-contract.deleteData');

    Route::get('/withdraw/permintaan/', [WithDrawController::class, 'permintaan'])->name('panel.withdraw.permintaan');
    Route::get('/withdraw/permintaan/data/', [WithDrawController::class, 'dataPermintaan'])->name('panel.withdraw.dataPermintaan');
    Route::get('/withdraw/permintaan/data-rekap/', [WithDrawController::class, 'dataPermintaanRekap'])->name('panel.withdraw.dataPermintaanRekap');
    Route::get('/withdraw/permintaan/data-detail-rekap/{withdraw_rekap_id}/', [WithDrawController::class, 'dataPermintaanDetailRekap'])->name('panel.withdraw.dataPermintaanDetailRekap');
    Route::post('/withdraw/permintaan/post-data/', [WithDrawController::class, 'postPermintaan'])->name('panel.withdraw.postPermintaan');

    Route::get('/withdraw/dokumen-bukti-transfer/', [WithDrawController::class, 'dokumenBuktiTransfer'])->name('panel.withdraw.dokumenBuktiTransfer');
    Route::get('/withdraw/dokumen-bukti-transfer/data/', [WithDrawController::class, 'dataDokumenBuktiTransfer'])->name('panel.withdraw.dataDokumenBuktiTransfer');
    Route::get('/withdraw/dokumen-bukti-transfer/data-rekap/', [WithDrawController::class, 'dataDokumenBuktiTransferRekap'])->name('panel.withdraw.dataDokumenBuktiTransferRekap');
    Route::put('/withdraw/dokumen-bukti-transfer/upload/{id}', [WithDrawController::class, 'uploadDokumenBuktiTransfer'])->name('panel.withdraw.uploadDokumenBuktiTransfer');

    Route::get('/withdraw/dokumen-pajak/', [WithDrawController::class, 'dokumenPajak'])->name('panel.withdraw.dokumenPajak');
    Route::get('/withdraw/dokumen-pajak/data-rekap/', [WithDrawController::class, 'dataDokumenPajakRekap'])->name('panel.withdraw.dataDokumenPajakRekap');
    Route::get('/withdraw/dokumen-pajak/data/', [WithDrawController::class, 'dataDokumenPajak'])->name('panel.withdraw.dataDokumenPajak');
    Route::put('/withdraw/dokumen-pajak/upload/{id}', [WithDrawController::class, 'uploadDokumenPajak'])->name('panel.withdraw.uploadDokumenPajak');

    Route::get('/asset/', [AssetController::class, 'index'])->name('panel.asset');
    Route::get('/asset/data/', [AssetController::class, 'data'])->name('panel.asset.data');
    Route::post('/asset/post-data/', [AssetController::class, 'postData'])->name('panel.asset.postData');
    Route::get('/asset/get-content/{id}', [AssetController::class, 'getContent'])->name('panel.asset.getContent');
    Route::put('/asset/edit-data/{id}', [AssetController::class, 'editData'])->name('panel.asset.editData');
    Route::delete('/asset/delete-data/{id}', [AssetController::class, 'deleteData'])->name('panel.asset.deleteData');
    Route::post('/users/update-pragita-asset-id/{id}', [AssetController::class, 'updatePragitaAssetID'])->name('panel.asset.updatePragitaAssetID');


    Route::get('/report/withdraw/', [ReportWithDrawController::class, 'index'])->name('panel.report.withdraw');
    Route::get('/report/withdraw/data/', [ReportWithDrawController::class, 'data'])->name('panel.report.withdraw.data');

    Route::get('/report/pajak/', [ReportPajakController::class, 'index'])->name('panel.report.pajak');
    Route::get('/report/pajak/data/', [ReportPajakController::class, 'data'])->name('panel.report.pajak.data');

    Route::get('/report/keuntungan/', [ReportKeuntunganController::class, 'index'])->name('panel.report.keuntungan');
    Route::get('/report/keuntungan/data/', [ReportKeuntunganController::class, 'data'])->name('panel.report.keuntungan.data');

    Route::get('/report/register/', [ReportRegisterController::class, 'index'])->name('panel.report.register');
    Route::get('/report/register/data/', [ReportRegisterController::class, 'data'])->name('panel.report.register.data');

    Route::get('/report/asset/', [ReportAssetController::class, 'index'])->name('panel.report.asset');
    Route::get('/report/asset/data/', [ReportAssetController::class, 'data'])->name('panel.report.asset.data');

    Route::get('/notif/data/', [NotifController::class, 'data'])->name('panel.notif.data');
    Route::put('/notif/clean-data/{id}', [NotifController::class, 'cleanData'])->name('panel.notif.cleanData');
    Route::put('/notif/clean-all/', [NotifController::class, 'cleanAll'])->name('panel.notif.cleanAll');

    // Theme settings
    Route::post('/theme/change', [ThemeController::class, 'changeTheme'])->name('panel.theme.change');

    Route::get('/settings-email/', [SettingsEmailController::class, 'index'])->name('panel.settingsemail');
    Route::post('/settings-email/prosesRegister/', [SettingsEmailController::class, 'prosesRegister'])->name('panel.settingsemail.prosesRegister');
    Route::post('/settings-email/prosesPermintaanWD/', [SettingsEmailController::class, 'prosesPermintaanWD'])->name('panel.settingsemail.prosesPermintaanWD');

    Route::get('/videos/', [VideosController::class, 'index'])->name('panel.videos');
    Route::get('/videos/data/', [VideosController::class, 'data'])->name('panel.videos.data');
    Route::post('/videos/post-data/', [VideosController::class, 'postData'])->name('panel.videos.postData');
    Route::put('/videos/edit-data/{id}', [VideosController::class, 'editData'])->name('panel.videos.editData');
    Route::delete('/videos/delete-data/{id}', [VideosController::class, 'deleteData'])->name('panel.videos.deleteData');

    Route::get('/contacts/', [ContactsController::class, 'index'])->name('panel.contacts');
    Route::get('/contacts/data/', [ContactsController::class, 'data'])->name('panel.contacts.data');
    Route::delete('/contacts/delete-data/{id}', [ContactsController::class, 'deleteData'])->name('panel.contacts.deleteData');

    Route::get('/logout/', [AuthController::class, 'logout'])->name('panel.logout');
});
