#!/bin/bash
# Deploy MR Kabar dari GitHub — dipanggil tombol "Deploy dari GitHub" di
# halaman Backup (BackupController::deploy) lewat `sudo -n`, dan boleh juga
# dijalankan manual oleh root. Terpasang di /usr/local/bin/deploy-mrkabar.sh
# (milik root, 755); salinan ini ada di repo supaya terlacak.
#
# Aturan sudoers yang mengizinkannya (/etc/sudoers.d/mrkabar-deploy):
#   www-data ALL=(root) NOPASSWD: /usr/local/bin/deploy-mrkabar.sh
#   www-data ALL=(root) NOPASSWD: /usr/bin/git -C /var/www/mrkabar fetch --quiet origin main
# Baris kedua dipakai pemeriksaan sebelum deploy (PemeriksaanGitService):
# www-data membandingkan kode server dengan GitHub, dan fetch butuh menulis
# .git milik root. Argumennya persis, tidak bisa dipakai untuk perintah lain.
# Selain itu git harus mengenal repo milik root saat dijalankan www-data:
#   git config --system --add safe.directory /var/www/mrkabar
#
# Pengaman: tombol Deploy menolak berjalan bila kode di server berbeda dari
# GitHub (berkas berubah, commit lokal, riwayat bercabang) — skrip ini
# sendiri tetap berhenti pada galat pertama bila dipanggil manual.
#
# Langkah: (dari terminal: cadangan basis data) -> pull --ff-only origin main -> composer install (bila composer.lock
# berubah) -> migrate --force -> npm install (bila package-lock berubah) ->
# npm run build -> optimize -> bangun ulang Graphify -> chown -> reload
# php-fpm. Berhenti pada galat pertama (kecuali Graphify: peta pengetahuan yang
# gagal dibangun tidak boleh menggagalkan deploy); cadangan basis data dibuat
# oleh aplikasi SEBELUM skrip ini dipanggil (tombol) atau oleh skrip ini
# sendiri lewat `cadangan:sebelum-deploy` (terminal). Tidak menerima argumen apa pun.
set -Eeuo pipefail
export HOME=/root
APP=/var/www/mrkabar
LOG=/var/log/deploy-mrkabar.log
cd "$APP"

# Catatan untuk kartu Deploy di halaman Backup (App\Support\CatatanDeployTerakhir):
# ditulis di akhir setiap jalan, berhasil maupun gagal, supaya deploy dari
# terminal juga tercatat — sebelumnya hanya deploy lewat tombol yang tercatat.
catat_deploy() {
  php -r '$log = (string) @file_get_contents($argv[1]); $i = strrpos($log, "== deploy "); $blok = $i === false ? $log : substr($log, $i);
    file_put_contents($argv[2], json_encode(["waktu" => $argv[3], "sukses" => $argv[4] === "1", "log" => mb_substr(trim($blok), -4000), "oleh" => $argv[5]], JSON_UNESCAPED_UNICODE));'     "$LOG" "$APP/storage/app/deploy-terakhir.json" "$(date '+%Y-%m-%d %H:%M:%S')" "$1" "${SUDO_USER:-root}" || true
  chown www-data:www-data "$APP/storage/app/deploy-terakhir.json" 2>/dev/null || true
}
trap 'echo "GAGAL pada baris $LINENO" | tee -a "$LOG"; catat_deploy 0' ERR

echo "== deploy $(date '+%Y-%m-%d %H:%M:%S %Z') oleh ${SUDO_USER:-root} ==" | tee -a "$LOG"
# Deploy lewat tombol sudah dicadangkan aplikasi sebelum skrip ini dipanggil
# (SUDO_USER www-data). Dari terminal, cadangkan di sini; gagal = berhenti.
if [ "${SUDO_USER:-root}" != "www-data" ]; then
  sudo -u www-data php artisan cadangan:sebelum-deploy 2>&1 | tail -1 | tee -a "$LOG"
fi
SEBELUM=$(git rev-parse --short HEAD)
git fetch --tags origin main 2>&1 | tail -1 | tee -a "$LOG" || true
git pull --ff-only origin main 2>&1 | tail -2 | tee -a "$LOG"
SESUDAH=$(git rev-parse --short HEAD)
echo "kode: $SEBELUM -> $SESUDAH" | tee -a "$LOG"

if [ "$SEBELUM" != "$SESUDAH" ] && git diff --name-only "$SEBELUM" "$SESUDAH" | grep -q '^composer.lock$'; then
  echo "composer.lock berubah: composer install" | tee -a "$LOG"
  composer install --no-dev --optimize-autoloader --no-interaction 2>&1 | tail -2 | tee -a "$LOG"
fi

php artisan migrate --force 2>&1 | grep -E 'DONE|Nothing to migrate|FAIL|Error' | tee -a "$LOG" || true

if [ "$SEBELUM" != "$SESUDAH" ] && git diff --name-only "$SEBELUM" "$SESUDAH" | grep -q '^package-lock.json$'; then
  echo "package-lock.json berubah: npm install" | tee -a "$LOG"
  npm install --no-audit --no-fund 2>&1 | tail -1 | tee -a "$LOG"
  # npm di Linux menulis ulang package-lock.json (biner platform); kembalikan
  # supaya pohon kerja tetap bersih dan pull berikutnya tidak ditolak.
  git checkout -- package-lock.json 2>/dev/null || true
fi
npm run build 2>&1 | grep -E 'built in|error' | tee -a "$LOG"

php artisan optimize 2>&1 | tail -1 | tee -a "$LOG"
# Graphify harus selalu mencerminkan kode yang baru terpasang, bukan menunggu
# jadwal harian 02:15 (hanya ±1 detik).
php artisan graphify:bangun 2>&1 | tail -1 | tee -a "$LOG" || true
chown -R www-data:www-data bootstrap/cache public/build storage
systemctl reload php8.4-fpm
echo "selesai: $(git log --oneline -1)" | tee -a "$LOG"
catat_deploy 1
