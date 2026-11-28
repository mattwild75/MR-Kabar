#!/bin/bash
# Pasang seluruh hasil video kecurangan v3 ke public/ SEKALIGUS, menggantikan
# v2 dengan nama berkas yang sama (pemutar menempelkan filemtime sebagai ?v=
# sehingga peramban tidak memutar salinan lama).
#
# Kedua MP4 dikemas LENGKAP oleh scripts/video/kemas_mp4.py: suara menyatu,
# subtitle tertanam (pada 720p subtitle terbakar), daftar bab, metadata,
# sampul. Video, stem, subtitle, transkrip, dan daftar bab diganti bersamaan.
set -e
cd "$(dirname "$0")"
export PATH="$PATH:/c/Users/Nurhikmat Muhammad/AppData/Local/Microsoft/WinGet/Packages/Gyan.FFmpeg_Microsoft.Winget.Source_8wekyb3d8bbwe/ffmpeg-8.1.2-full_build/bin"
PUB="../../../public/video"
KEMAS=../../../scripts/video/kemas_mp4.py
JUDUL="MR Kabar — Bunyikan Lonceng (Video Edukasi Lapor Dugaan Kecurangan)"
KET="Video edukasi lapor dugaan kecurangan Pemerintah Kabupaten Aceh Barat dalam animasi paper cut: apa itu kecurangan dan bedanya dengan kejadian risiko, segitiga kecurangan, tujuh bentuk korupsi, tanda-tandanya, mengapa orang diam, cara melapor yang benar lewat kode QR MR Kabar, seberapa aman pelapor, dan apa yang terjadi setelah laporan terkirim."
SAMPUL=59

for f in video_noaudio.mp4 audio_final.mp3 stem-narration.mp3 stem-music.mp3 stem-sfx.mp3 \
         subtitle.srt subtitle.vtt transkrip.txt chapters.json; do
  [ -f "$f" ] || { echo "BELUM ADA: $f — batal."; exit 1; }
done

echo "[1/4] 1080p (frame render berasal dari JPEG rentang penuh -> rentang TV)..."
ffmpeg -y -v error -stats -i video_noaudio.mp4 -i audio_final.mp3 -map 0:v -map 1:a \
  -vf "scale=in_range=pc:out_range=tv,format=yuv420p" -color_range tv \
  -c:v libx264 -crf 27 -preset slow -g 60 -movflags +faststart \
  -c:a aac -b:a 160k -ac 2 -shortest _dasar-1080.mp4

echo "[2/4] 720p dengan subtitle terbakar..."
# libass gagal membuka path Windows berspasi lewat argumen filter -> nama pendek relatif.
cp subtitle.srt sub.srt
ffmpeg -y -v error -stats -i _dasar-1080.mp4 \
  -vf "scale=1280:720,subtitles=sub.srt:force_style='FontName=Arial,FontSize=10,PrimaryColour=&HFFFFFF&,OutlineColour=&H000000&,BorderStyle=1,Outline=1.2,Shadow=0,MarginV=16'" \
  -c:v libx264 -pix_fmt yuv420p -crf 28 -preset slow -g 60 -movflags +faststart \
  -c:a aac -b:a 128k _dasar-720.mp4
rm -f sub.srt

echo "[3/4] kemas MP4 lengkap..."
python "$KEMAS" --video _dasar-1080.mp4 --srt subtitle.srt --bab chapters.json --sampul $SAMPUL \
  --judul "$JUDUL" --keterangan "$KET" --keluar Video_Edukasi_Kecurangan.mp4
python "$KEMAS" --video _dasar-720.mp4 --bab chapters.json --sampul $SAMPUL \
  --judul "$JUDUL" --keterangan "$KET (Versi 720p, subtitle menempel.)" --keluar Video_Edukasi_Kecurangan_720p.mp4
rm -f _dasar-1080.mp4 _dasar-720.mp4

echo "[4/4] salin ke public/video + daftar bab pemutar..."
cp Video_Edukasi_Kecurangan.mp4      "$PUB/video-edukasi-kecurangan.mp4"
cp Video_Edukasi_Kecurangan_720p.mp4 "$PUB/video-edukasi-kecurangan-720p.mp4"
cp subtitle.vtt                      "$PUB/kecurangan-subtitle.vtt"
cp transkrip.txt                     "$PUB/kecurangan-transkrip.txt"
cp stem-narration.mp3                "$PUB/kecurangan-narration.mp3"
cp stem-music.mp3                    "$PUB/kecurangan-music.mp3"
cp stem-sfx.mp3                      "$PUB/kecurangan-sfx.mp3"
cp chapters.json                     "../../../resources/js/data/kecurangan-video-chapters.json"
ls -la "$PUB"/video-edukasi-kecurangan* "$PUB"/kecurangan-*
