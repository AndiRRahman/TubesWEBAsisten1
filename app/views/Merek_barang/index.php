<?php
if (!isset($_SESSION['login']) || ($_SESSION['id_role'] == '1')) {
    header("Location:" . BASEURL . "Login");
    exit;
}
?>

<div class="modal fade" id="konfirmasiKeluar" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-radius">
            <div class="modal-body modal-body-center">

                <lottie-player src="https://lottie.host/48c004f8-57cd-4acb-a04a-de46793ba7dc/jUGVFL9qIO.json"
                    background="##FFFFFF" speed="1" class="lottie-size" loop autoplay direction="1"
                    mode="normal"></lottie-player>

                <p class="text-confirm">Apakah anda yakin ingin keluar?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-w100" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-w100" onclick="location.href='<?= BASEURL; ?>Logout'">Keluar</button>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="content-beranda">
        <h3 id="title">Merek Barang</h3>

        <div class="flash flash-wrapper">
            <?php Flasher::flash(); ?>
        </div>

        <div class="btn-fitur toolbar-fitur">
            <button data-toggle="modal" class="btn-tambah-merek shadow-box" data-target="#modalTambah">
                <i class="fa-solid fa-plus icon-white"></i> Tambah
            </button>

            <div class="search search-wrapper">
                <form action="<?= BASEURL; ?>MerekBarang/cari" method="post">
                    <div class="input-group mb-3 shadow-box">
                        <div class="input-group-prepend">
                            <button class="btn btn-outline-secondary btn-search" type="submit" id="btn-cari">
                                <i class="fa-solid fa-magnifying-glass icon-white"></i>
                            </button>
                        </div>
                        <input type="text" class="form-control input-h45" placeholder="Cari..." name="keyword" id="keyword" autocomplete="off">
                    </div>
                </form>
            </div>
        </div>

        <div class="table-wrapper shadow-box">
            <table class="table table-hover" id="dataTable">
                <thead class="table-info">
                    <tr>
                        <th scope="col" class="p-2">No.</th>
                        <th scope="col" class="p-2">Merek barang</th>
                        <th scope="col" class="p-2">Kode merek</th>
                        <th scope="col" class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($data['dataTampilMerekBarang'] as $row): ?>
                        <tr class="table-row-sm">
                            <td scope="row" class="p-2"><?= $i++; ?></td>
                            <td class="p-2 text-cap"><?= $row['nama_merek_barang']; ?></td>
                            <td class="p-2"><?= $row['kode_merek_barang']; ?></td>
                            <td class="p-2 action-cell">
                                <a class="btn d-flex align-items-center justify-content-center" data-toggle="modal"
                                    data-target="#konfirmasiHapus<?= $row['id_merek_barang'] ?>">
                                    <i class="fa-solid fa-trash-can fa-lg icon-red"></i>
                                </a>
                                <a href="<?= BASEURL; ?>/MerekBarang/ubah/<?= $row['id_merek_barang']; ?>"
                                    class="btn d-flex align-items-center justify-content-center tampilMerekBarangUbah"
                                    data-toggle="modal" data-target="#modalTambah"
                                    data-id="<?= $row['id_merek_barang']; ?>">
                                    <i class="fa-solid fa-pen-to-square fa-lg icon-green"></i>
                                </a>

                                <div class="modal fade" id="konfirmasiHapus<?= $row['id_merek_barang'] ?>" tabindex="-1"
                                    role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content modal-radius">
                                            <div class="modal-body modal-body-center">
                                                <lottie-player
                                                    src="https://lottie.host/482b772b-9f0c-4065-b54d-dcc81da3b212/Dmb3I1o98u.json"
                                                    background="##FFFFFF" speed="1" class="lottie-size"
                                                    loop autoplay direction="1" mode="normal"></lottie-player>
                                                <p class="text-confirm">Apakah anda yakin ingin menghapus item ini?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light btn-w100" data-dismiss="modal">Batal</button>
                                                <button type="button" class="btn btn-danger btn-w100"
                                                    onclick="location.href='<?= BASEURL; ?>MerekBarang/hapus/<?= $row['id_merek_barang']; ?>'">Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content modal-radius">
                    <div class="modal-header">
                        <h5 class="modal-title title-merek">Tambah Merek Barang</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body body-merek">
                        <form action="<?= BASEURL ?>MerekBarang/tambahMerekBarang" method="post">
                            <input type="hidden" name="id_merek_barang" id="id_merek_barang">
                            <div class="nama_merek_barang">
                                <label for="nama_merek_barang">Merek barang</label>
                                <br>
                                <input type="text" name="nama_merek_barang" id="nama_merek_barang"
                                    class="input-merek" required>
                            </div>
                            <br>
                            <div class="kode_merek_barang">
                                <label for="kode_merek_barang">Kode merek</label>
                                <br>
                                <input type="text" name="kode_merek_barang" id="kode_merek_barang" minlength="3"
                                    maxlength="3" required oninput="validasiInput(this)" placeholder="cth: 00x">
                            </div>
                            <br>
                            <br>
                            <div class="modal-footer footer-spacer">
                            </div>
                            <br>
                            <div class="submit-wrapper">
                                <button type="submit" id="kirim">Kirim</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>